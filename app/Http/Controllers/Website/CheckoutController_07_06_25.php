<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;
use App\Models\RidePrice;
use App\Models\Ride;
use App\Models\RidePayment;
use App\Models\Driver;
use App\Models\RideRequest;
use App\Models\DriverRouteAndCar;
use App\Models\RoundTripPrice;
use App\Models\Trip;
use App\Models\User;
use App\Models\Booking;
use App\Models\RideDetail;
use App\Models\BookingsNotification;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;
use Exception;
use Helper;
use Mail;
use App\Mail\BookingMail;
use App\Mail\DriverNotAssignedMail;
use App\Mail\GuestAccountCreationMail;
use App\Mail\DriverBookingMail;
use DB;
use Auth;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function booking(Request $request)
    {
        $data['state_list'] = State::where('state_status',1)->get();
        $data['title'] = 'Booking';
        return view('website/booking',$data);
    }

    public function bookingPayment(Request $request)
    {
        $ride_type_validator = Validator::make($request->all(), [
            'ride_type'=> 'required',
        ],[
            'ride_type.required'=>'Please select the ride type'
        ]);
        
        if ($ride_type_validator->fails()) {
            return response()->json([
                'error' => $ride_type_validator->errors()->all()
            ]);
        }
        
        if($request->ride_type == 2){
            $validator = Validator::make($request->all(), [
                // 'razorpay_payment_id' => 'required',
                // 'ride_date' => 'required',
                // 'trip_id' => 'required',
                'pickup_state' => 'required',
                'pickup_city' => 'required',
                // 'drop_state' => 'required',
                // 'drop_city' => 'required',
                'ride_type'=> 'required',
                'total_amount'=> 'required'
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                // 'razorpay_payment_id' => 'required',
                // 'ride_date' => 'required',
                // 'trip_id' => 'required',
                'pickup_state' => 'required',
                'pickup_city' => 'required',
                'drop_state' => 'required',
                'drop_city' => 'required',
                'ride_type'=> 'required',
                'total_amount'=> 'required'
            ]);
        }
  
        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all()
            ]);
        }

        /* find the the trip */
        $trip_where['id'] = $request->trip_id;
        $trip = Trip::where($trip_where)->first();
        if(isset($trip->car_details) && !is_null($trip->car_details)){
            if($trip->car_details->count()<=0){
                return response()->json(['status'=>"error",'message'=>"Could not found the car"]);
            }
        }
        if(!Auth::check()){
            $find_user = User::where('email',$request->email)->first();
            if(is_null($find_user)){
                $user = new User();
                $user->name = $request->name;
                $user->email = $request->email;
                $user->phone_number = $request->phone_number;
                $user->password = bcrypt('123456');
                $user->save();
                $user_mail_data['name'] = $request->name;
                $user_mail_data['email'] = $request->email;
                $user_mail_data['password'] = '123456';
                Mail::to($request->email)->send(new GuestAccountCreationMail($user_mail_data));
                Auth::loginUsingId($user->id);
            }else{
                Auth::loginUsingId($find_user->id);
            }
        }
        /* Insert Booking details */
        $insert_booking = new Booking();
        $insert_booking->user_id = auth()->user()->id;
        $insert_booking->status = '0';
        $insert_booking->pickup_location= $request->pickup_address;
        $insert_booking->pickup_time= $request->pickup_time;
        $insert_booking->pickup_state= $request->pickup_state;
        $insert_booking->pickup_lat= $request->pickup_lat;
        $insert_booking->pickup_lan= $request->pickup_lan;
        $insert_booking->drop_state= $request->drop_state;
        $insert_booking->pickup_city= $request->pickup_city;
        $insert_booking->drop_city= $request->drop_city;
        $insert_booking->drop_location= $request->drop_address;
        $insert_booking->drop_lat= $request->drop_lat;
        $insert_booking->drop_lan= $request->drop_lan;
        $insert_booking->ride_type= $request->ride_type;
        $insert_booking->ride_price_id= $request->ride_price_id;
        $insert_booking->date=date('Y-m-d');
        $insert_booking->booked_seats= !is_null($request->seats_count) ? $request->seats_count : 1; 
        $insert_booking->save();

        $booking_id = $insert_booking->id;
        
        if(isset($trip->car_details) && !is_null($trip->car_details) && $trip->car_details->count()>=0)
        {
            /* Insert ride information here */
            $ride_type = $request->ride_type;
            $required_seats = $request->seats_count;

            $ride_id = $this->insertRideWithSeatCalculation($ride_type, $trip, $required_seats, $request->total_amount);

            //insert ride details
            $sharing=3;
            $booked_seats=  preg_replace("/[^0-9]/", "", $trip->car_details->car_capacity);
            if($sharing == $ride_type){
                $booked_seats = $request->seats_count;
            }
            $insert_ride_details = new RideDetail();
            $insert_ride_details->ride_id = $ride_id;
            $insert_ride_details->user_id = auth()->user()->id;
            $insert_ride_details->trip_id = $trip->id;
            $insert_ride_details->booking_id = $booking_id;
            $insert_ride_details->booked_seats= $booked_seats;
            $insert_ride_details->car_id = $trip->car_details->id;
            $insert_ride_details->car_type_id = $trip->car_type_details->id;
            $insert_ride_details->date = date('Y-m-d');
            $insert_ride_details->save();
            
            $ride_payment = new RidePayment();
            $ride_payment->user_id = auth()->user()->id;
            $ride_payment->booking_id = $booking_id;
            $ride_payment->ride_id = $ride_id;
            $ride_payment->total_amount = $request->total_amount;
            $ride_payment->paid_amount = $request->total_amount;
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $input = $request->all();
            $payment = $api->payment->fetch($input['razorpay_payment_id']);
            if(count($input)  && !empty($input['razorpay_payment_id']))
            {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>($request->total_amount * 100)));
                $ride_payment->reference_id = $input['razorpay_payment_id'];
                $ride_payment->payment_type = 2;
                $ride_payment->payment_method = 'Razorpay';
                $ride_payment->payment_status = 1;
            }
            else
            {
                $ride_payment->payment_status = 4;
            }
            $ride_payment->save();

            Booking::find($booking_id)->update([
                'status' => 2
            ]);

            if(isset($trip->driver_details) && !is_null($trip->driver_details)){
                $driver_mail_data['name'] = $trip->driver_details->name;
                $driver_mail_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                $driver_mail_data['ride_link'] = @route('driver.view-active-rides-page',['id'=>$ride_id]);
                Mail::to($trip->driver_details->email)->send(new DriverBookingMail($driver_mail_data));
            }

            $order_data['name'] = Auth::user()->name;
            $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
            $order_data['subject'] = 'Booking Placed';
            $order_data['order_title'] = 'Booking Placed, Driver Assigned Successfully';
            Mail::to(Auth::user()->email)->send(new BookingMail($order_data));
            return response()->json(['status'=>"success",'success' => 'Payment success, Ride booked successfully']);
        }
        else
        {
            BookingsNotification::create([
                'title' => 'Driver not assigned for the booking # - '.$booking_id,
                'content' => 'Driver not assigned for the booking # - '.$booking_id,
                'booking_id' => $booking_id,
                'notification_type' => 'booking',
                'notification_link' => @route('admin.view-unassigned-bookings-page',['id'=>$booking_id]),
                'notification_status' =>  0,
            ]);
            $mail_data['booking_id'] = $booking_id;
            $mail_data['booking_link'] = @route('admin.view-unassigned-bookings-page',['id'=>$booking_id]);
            Mail::to(Helper::siteEmail())->send(new DriverNotAssignedMail($mail_data));
            
            $order_data['name'] = Auth::user()->name;
            $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
            $order_data['subject'] = 'Booking Placed';
            $order_data['order_title'] = 'Booking Placed, Driver Will Assign Shortly';
            Mail::to(Auth::user()->email)->send(new BookingMail($order_data));
            return response()->json(['status'=>"success",'success' => 'Ride booked successfully, driver will assign shortly']);
        }
    }

    public function checkPriceExists(Request $request)
    {
        $ride_type_validator = Validator::make($request->all(), [
            'ride_type'=> 'required',
        ],[
            'ride_type.required'=>'Please select the ride type'
        ]);
        
        if ($ride_type_validator->fails()) {
            return response()->json([
                'error' => $ride_type_validator->errors()->all()
            ]);
        }
        
        if($request->ride_type == 2){
            $validator = Validator::make($request->all(), [
                'pickup_state' => 'required',
                'pickup_city' => 'required',
                // 'drop_state' => 'required',
                // 'drop_city' => 'required',
                'ride_type' => 'required',
                // 'ride_date'=>'required',
                // 'ride_time'=>'required',
            ]);
        }else{
            $validator = Validator::make($request->all(), [
                'pickup_state' => 'required',
                'pickup_city' => 'required',
                'drop_state' => 'required',
                'drop_city' => 'required',
                'ride_type' => 'required',
                // 'ride_date'=>'required',
                // 'ride_time'=>'required',
            ]);
        }
        $count = 0;  
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'error' => $validator->errors()->all()
            ]);
        }
        /* Find price details */
        $selected_ride_type = null;
        if($request->ride_type == 1){
            $selected_ride_type = 2;
        }elseif($request->ride_type == 2){
            $selected_ride_type = 3;
        }elseif($request->ride_type == 3){
            $selected_ride_type = 1;
        }
        // if(!$price){
        //     return response()->json(['status' => 'error', 'error'  => 'Price not available']);
        // }
        $seats_count=$request->seats_count;
        /* Find the routes */
        $trip_where['pickup_state'] = $request->pickup_state;
        $trip_where['pickup_city'] = $request->pickup_city;
        if($request->ride_type == 3 || $request->ride_typ == 1){
            $trip_where['drop_state'] = $request->drop_state;
            $trip_where['drop_city'] = $request->drop_city;
        }
        $trip_where['date'] = date('Y-m-d');
        $trip_where['status'] = 1;
        $with_arr = [
            'rides',
            'driver_details'=>function($query){
                $query->select('id','name','profile_picture');
            },
            'car_details'=>function($query){
                $query->select('id','car_name','car_reg_number','car_capacity','car_model','car_thumbnail');
            },
            'car_type_details'=>function($query){
                $query->select('id','type_name');
            },
            'pickup_state_data'=>function($query){
                $query->select('id','state_name');
            },
            'pickup_city_data'=>function($query){
                $query->select('id','city_name');
            },
            'drop_state_data'=>function($query){
                $query->select('id','state_name');
            },
            'drop_city_data'=>function($query){
                $query->select('id','city_name');
            }
        ];
        $trips = Trip::with($with_arr)->where($trip_where)->get();
        $found_driver = false;
        $i=0;
        $driver=null;
        $check_price = [];
        if($request->ride_type == 3){
            while(!$found_driver && count($trips)>$i) {
                $trip = $trips[$i];
                if(is_null($trip->rides)){
                    if($request->ride_type == 3){
                        if(intval($seats_count) >= 1 && preg_replace("/[^0-9]/", "",$trip->car_details->car_capacity) >= intval($seats_count)){
                            $found_driver=true;
                            $driver=$trips[$i];
                        }else{
                            $found_driver=false;
                            $driver=null;
                        }
                    }else{
                        $found_driver=true;
                        $driver=$trips[$i];
                    }
                }elseif(!is_null($trip->rides)){
                    if($trip->rides->ride_type == 3 && $request->ride_type == 3 ){
                        $check_price[] = $trip;
                        if(intval($seats_count) >= 1 && $trip->rides->remaining_seats >= intval($seats_count)){
                            $found_driver=true;
                            $driver=$trips[$i];
                            
                        }else{
                            $found_driver=false;
                            $driver=null;
                        }
                    }else{
                        $found_driver=false;
                        $driver=null;
                    }
                }
                $i++;
            };
            $where['ride_type'] = $selected_ride_type;
            $where['from_state_id'] = $request->pickup_state;
            $where['from_city_id'] = $request->pickup_city;
            $where['to_state_id'] = $request->drop_state;
            $where['to_city_id'] = $request->drop_city;
            if(isset($driver->car_type_id) && !is_null($driver->car_type_id)){
                $where['car_type_id'] = $driver->car_type_id;
            }else{
                $where['car_type_id'] = null;
            }
            $price = RidePrice::where($where)->whereNotNull('sale_price')->where('sale_price','!=','NA')->first();
            if(!$found_driver){           
                $not_found_resp['status'] = 'error';
                $not_found_resp['price'] = $price;
                $not_found_resp['trip'] = '<input type="hidden" id="trip_id" name="tripe_id" />';
                $not_found_resp['driver'] = $driver;
                $not_found_resp['check_price'] = $check_price;
                $not_found_resp['is_driver_found'] = false;
                $not_found_resp['error'] = 'Driver not found';
                return response()->json($not_found_resp);
            }
            $success_resp['status'] = 'success';
            $success_resp['price'] = $price;
            $success_resp['check_price'] = $check_price;
            $success_resp['trip'] = '<input type="hidden" id="trip_id" name="tripe_id" value="'.$driver->id.'" />';
            $success_resp['driver'] = $driver;
            $success_resp['is_driver_found'] = true;
            $success_resp['success'] = 'Price fetched successfully';
            return response()->json($success_resp);
        }elseif($request->ride_type == 2){
            $drivers = [];
            while(count($trips)>$i) {
                $trip = $trips[$i];
                if(is_null($trip->rides)){
                    $drivers[$i]=$trips[$i];
                }
                $i++;
            };
            if(count($drivers) > 0){
                $success_resp['status'] = 'success';
            }else{
                $success_resp['status'] = 'error';
            }
            $driver_data['drivers'] = $drivers;
            if(is_null($request->trip_id)){
                $success_resp['trip'] = view('website/ajaxCarSelection',$driver_data)->render();
            }
            if(!is_null($request->ride_price)){
                $round_trip_price = RoundTripPrice::where('id',$request->ride_price)->where('price_status',1)->first();
                $success_resp['price'] = $round_trip_price;
            }
            $success_resp['trip_where'] = $trip_where;
            if(count($drivers) > 0){
                $success_resp['is_driver_found'] = true;
                $success_resp['success'] = 'Drivers fetched successfully';
            }else{
                $success_resp['is_driver_found'] = false;
                $success_resp['success'] = 'Drivers not found';
            }
            return response()->json($success_resp);
        }elseif($request->ride_type == 1){
            $drivers = [];
            while(count($trips)>$i) {
                $trip = $trips[$i];
                if(is_null($trip->rides)){
                    $drivers[$i]=$trips[$i];
                }
                $i++;
            };
            if(count($drivers) > 0){
                $success_resp['status'] = 'success';
            }else{
                $success_resp['status'] = 'error';
            }
            $driver_data['drivers'] = $drivers;
            if(is_null($request->trip_id)){
                $success_resp['trip'] = view('website/ajaxCarSelection',$driver_data)->render();
            }
            if(count($drivers) > 0){
                $success_resp['is_driver_found'] = true;
                $success_resp['success'] = 'Drivers fetched successfully';
            }else{
                $success_resp['is_driver_found'] = false;
                $success_resp['success'] = 'Drivers not found';
            }
            $where['ride_type'] = $selected_ride_type;
            $where['from_state_id'] = $request->pickup_state;
            $where['from_city_id'] = $request->pickup_city;
            $where['to_state_id'] = $request->drop_state;
            $where['to_city_id'] = $request->drop_city;
            if(!is_null($request->trip_id)){
                $selected_trip = Trip::with($with_arr)->where('id',$request->trip_id)->first();
                if(!is_null($selected_trip)){
                    $success_resp['driver'] = $selected_trip;
                    $where['car_type_id'] = $selected_trip->car_type_id;
                }else{
                    $where['car_type_id'] = null;
                }
            }else{
                $where['car_type_id'] = null;
            }
            $price = RidePrice::where($where)->whereNotNull('sale_price')->where('sale_price','!=','NA')->first();
            $success_resp['price'] = $price;
            return response()->json($success_resp);
        }
    }

    public function bookingDriverInfo(Request $request)
    {
        $with_arr = [
            'rides',
            'driver_details'=>function($query){
                $query->select('id','name','profile_picture');
            },
            'car_details'=>function($query){
                $query->select('id','car_name','car_reg_number','car_capacity','car_model','car_thumbnail');
            },
            'car_type_details'=>function($query){
                $query->select('id','type_name');
            },
            'pickup_state_data'=>function($query){
                $query->select('id','state_name');
            },
            'pickup_city_data'=>function($query){
                $query->select('id','city_name');
            },
            'drop_state_data'=>function($query){
                $query->select('id','state_name');
            },
            'drop_city_data'=>function($query){
                $query->select('id','city_name');
            }
        ];
        $trip_where['id'] = $request->trip_id;
        $driver = Trip::with($with_arr)->where($trip_where)->first();
        $resp['driver'] = $driver;
        if($request->ride_type == 2){
            $whr['car_type_id'] = $driver->car_type_details->id;
            $whr['price_status'] = 1;
            $round_trip_prices = RoundTripPrice::where($whr)->get();
            $price_data['round_trip_prices'] = $round_trip_prices;
            $resp['trip_prices'] = view('website/ajaxRoundTrips',$price_data)->render();
        }
        return response()->json($resp);
    }

    public function bookingCity(Request $request)
    {
        $city_lists = City::where('state_id',$request->state_id)->where('city_status',1)->get();
        $options = '<option value="">Select</option>';
        if($city_lists->count() > 0){
            foreach($city_lists as $city_list){
                $options.='<option value="'.$city_list->id.'" data-city_name="'.$city_list->city_name.'">'.$city_list->city_name.'</option>';
            }
        }
        return $options;
    }

    private function insertRideWithSeatCalculation($ride_type, $trip, $required_seats, $amount=0){
        $remaining_seats = 0;
        $sharing = 3;
        $booked_seats = preg_replace("/[^0-9]/", "",$trip->car_details->car_capacity);

        if($sharing == intval($ride_type)){
            $remaining_seats = preg_replace("/[^0-9]/", "",$trip->car_details->car_capacity) -  intval($required_seats);
            $booked_seats=$required_seats;
            if(!is_null($trip->rides) && $trip->rides->count()>0 && $trip->rides->remaining_seats >= intval($required_seats)){
                $remaining_seats = $trip->rides->remaining_seats - intval($required_seats);
                $booked_seats = $trip->rides->booked_seats + intval($required_seats);
                $amount= $trip->rides->amount + intval($amount);
            }
        }
        if(!is_null($trip->rides) && $trip->rides->count()>0){
            // $start_otp= rand(100000, 999999);
            // $end_otp= rand(100000, 999999);
            $insert_ride = Ride::find($trip->rides->id);
            $insert_ride->booked_seats = $booked_seats;
            $insert_ride->remaining_seats = $remaining_seats;
            $insert_ride->total_seats = preg_replace("/[^0-9]/", "",$trip->car_details->car_capacity);
            $insert_ride->ride_type = $ride_type;
            if(isset($insert_ride->ride_start_otp)){
                $insert_ride->ride_start_otp = $insert_ride->ride_start_otp;
            }
            if(isset($insert_ride->ride_end_otp)){
                $insert_ride->ride_end_otp = $insert_ride->ride_end_otp;
            }
            $insert_ride->amount = $amount;
            $insert_ride->save();
            
        }else{
            $start_otp= rand(100000, 999999);
            $end_otp= rand(100000, 999999);
            $insert_ride = new Ride();
            $insert_ride->trip_id = $trip->id;
            $insert_ride->booked_seats = $booked_seats;
            $insert_ride->remaining_seats = $remaining_seats;
            $insert_ride->total_seats = preg_replace("/[^0-9]/", "",$trip->car_details->car_capacity);
            $insert_ride->ride_type = $ride_type;
            $insert_ride->ride_uid = Ride::geRideUuId();
            $insert_ride->ride_start_otp = $start_otp;
            $insert_ride->ride_end_otp = $end_otp;
            $insert_ride->amount = $amount;
            $insert_ride->save();
        }
        
        $ride_id=$insert_ride->id;
        return $ride_id;
    } 

    public function ridePayment(Request $request){
        $validator = Validator::make($request->all(), [
            'razorpay_payment_id' => 'required',
            'booking_id' => 'required',
            'ride_id' => 'required',
            'total_amount'=> 'required'
            // 'ride_detail_id' => 'required',
        ]);
  
        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->errors()->all()
            ]);
        }

        try{
            $booking = Booking::where('id',$request->booking_id)->first();
            if(is_null($booking)){
                return response()->json([
                    'error' => "Booking is not found"
                ]);
            }

            $ride_payment = new RidePayment();
            $ride_payment->user_id = auth()->user()->id;
            $ride_payment->booking_id = $request->booking_id;
            $ride_payment->ride_id = $request->ride_id;
            $ride_payment->total_amount = $request->total_amount;
            $ride_payment->paid_amount = $request->total_amount;
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $input = $request->all();
            $payment = $api->payment->fetch($input['razorpay_payment_id']);
            if(count($input)  && !empty($input['razorpay_payment_id']))
            {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(array('amount'=>($request->total_amount * 100)));
                $ride_payment->reference_id = $input['razorpay_payment_id'];
                $ride_payment->payment_type = 2;
                $ride_payment->payment_method = 'Razorpay';
                $ride_payment->payment_status = 1;
            }
            else
            {
                $ride_payment->payment_type = 2;
                $ride_payment->payment_method = 'Razorpay';
                $ride_payment->payment_status = 4;
            }
            $ride_payment->save();
            $booking_id = $request->booking_id;
            $order_data['name'] = Auth::user()->name;
            $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
            $order_data['subject'] = 'Payment completed';
            $order_data['order_title'] = 'Payment completed successfully';
            Mail::to(Auth::user()->email)->send(new BookingMail($order_data));
            return response()->json(['status'=>'success', 'success'=> "Payment completed successfully"]);
        }catch(Exception $e){
            return response()->json(['status'=>'error', 'error'=> $e->getMessage()]);
        }
    }
}
