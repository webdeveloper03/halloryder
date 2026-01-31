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
use App\Models\CarType;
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
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'Booking';
        return view('website/booking',$data);
    }

    public function bookingPayment(Request $request)
    {
        $request['ride_type'] = 1;
        $ride_type_validator = Validator::make($request->all(), [
            'ride_type'=> 'required',
            'car_type' => 'required',
            'razorpay_payment_id' => 'required',
            'pickup_address' => 'required',
            'drop_address' => 'required',
            'total_amount' => 'required',
            'pickup_time' => 'required',
        ],[
            'ride_type.required' => 'Please select the ride type',
            'car_type.required' => 'Please select the vehicle type',
            'razorpay_payment_id.required' => 'Please complete the payment',
            'pickup_address.required' => 'Please enter the pickup address',
            'drop_address.required '=> 'Please enter the drop address',
            'total_amount.required' => 'Please enter the total amount',
            'pickup_time.required' => 'Please select the pickup time',
        ]);
        
        if ($ride_type_validator->fails()) {
            return response()->json([
                'error' => $ride_type_validator->errors()->all()
            ]);
        }
        try 
        {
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
                    // Mail::to($request->email)->send(new GuestAccountCreationMail($user_mail_data));
                    Auth::loginUsingId($user->id);
                }else{
                    Auth::loginUsingId($find_user->id);
                }
            }

            $radius = 10;
            $price = 0;
            $latitude = floatval($request->pickup_lat);
            $longitude = floatval($request->pickup_lan);
            $sql = "SELECT `online_status`,`name`,`email`,`id` as `driver_id`,( 6371 * acos( cos(radians($latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($longitude)) + sin(radians($latitude)) * sin(radians(latitude)) ) ) AS distance FROM `drivers` WHERE `online_status` = 1 having `distance` <= $radius order by `distance` ASC";
            $nearbyDrivers = DB::select($sql);

            $insert_booking = new Booking();
            $insert_booking->user_id = auth()->user()->id;
            $insert_booking->status = '0';
            $insert_booking->pickup_location = $request->pickup_address;
            $insert_booking->pickup_time = $request->pickup_time;
            $insert_booking->pickup_lat = $request->pickup_lat;
            $insert_booking->pickup_lan = $request->pickup_lan;
            $insert_booking->drop_location = $request->drop_address;
            $insert_booking->drop_lat = $request->drop_lat;
            $insert_booking->drop_lan = $request->drop_lan;
            $insert_booking->ride_type = $request->ride_type;
            $insert_booking->car_type_id = $request->car_type;
            $insert_booking->distance_km = $request->distance_km;
            $insert_booking->distance_meter = $request->distance_meter;
            $insert_booking->distance_seconds = $request->distance_seconds;
            $insert_booking->distance_minutes = $request->distance_minutes;
            $insert_booking->date = date('Y-m-d');
            $insert_booking->booked_seats = 1; 
            $insert_booking->save();

            $booking_id = $insert_booking->id;
            
            $start_otp= rand(100000, 999999);
            $end_otp= rand(100000, 999999);

            $ride = new Ride();
            $ride->booking_id = $booking_id;
            $ride->price_id = $request->price_id;
            $ride->date = date('Y-m-d');
            $ride->ride_uid = Ride::geRideUuId();
            $ride->ride_type = $request->ride_type;
            $ride->booked_seats = 1;
            $ride->remaining_seats = 1;
            $ride->total_seats = 1;
            $ride->status = 1;
            $ride->ride_start_otp = $start_otp;
            $ride->ride_end_otp = $end_otp;
            $ride->total_amount = $request->total_amount;
            $ride->amount = $request->total_amount;
            $ride->save();

            $ride_id = $ride->id;

            $insert_ride_details = new RideDetail();
            $insert_ride_details->ride_id = $ride_id;
            $insert_ride_details->user_id = auth()->user()->id;
            $insert_ride_details->booking_id = $booking_id;
            $insert_ride_details->booked_seats= 1;
            $insert_ride_details->car_type_id = $request->car_type;
            $insert_ride_details->amount = $request->total_amount;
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

                foreach($nearbyDrivers as $driver){
                    $ins_driver_req['user_id'] = auth()->user()->id;
                    $ins_driver_req['ride_id'] = $ride_id;
                    $ins_driver_req['driver_id'] = $driver->driver_id;
                    $ins_driver_req['status'] = 2;
                    $ins_driver_req['date'] = date('Y-m-d');
                    RideRequest::create($ins_driver_req);
                    $driver_mail_data['name'] = $driver->name;
                    $driver_mail_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                    $driver_mail_data['ride_link'] = @route('driver.ride-requests-index-page');
                    // Mail::to($driver->email)->send(new DriverBookingMail($driver_mail_data));
                }
            }
            else
            {
                $ride_payment->payment_status = 4;
            }
            $ride_payment->save();

            $order_data['name'] = Auth::user()->name;
            $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
            $order_data['subject'] = 'Booking Placed';
            $order_data['order_title'] = 'Booking Placed, Driver Assigned Successfully';
            // Mail::to(Auth::user()->email)->send(new BookingMail($order_data));
            return response()->json(['status'=>"success",'success' => 'Ride booked successfully, driver will assign shortly']);
        } catch (Exception $e) {
            return response()->json(['status'=>"error",'error' => 'Server Error']);
        }
    }

    public function checkPriceExists(Request $request)
    {
        $ride_type_validator = Validator::make($request->all(), [
            'pickup_time' => 'required',
            'car_type_id' => 'required',
            'drop_location' => 'required',
            'drop_lat' => 'required',
            'drop_lan' => 'required',
            'pickup_location' => 'required',
            'pickup_lan' => 'required',
            'pickup_lat' => 'required',
        ],[
            'pickup_time.required' => 'Please select the pickup time',
            'car_type_id.required' => 'Please select the vehicle type',
            'drop_location.required' => 'Please enter the drop address',
            'drop_lan.required' => 'Please enter the drop address',
            'drop_lat.required' => 'Please enter the drop address',
            'pickup_location.required' => 'Please enter the pickup address',
            'drop_lan.required' => 'Please enter the pickup address',
            'drop_lat.required' => 'Please enter the pickup address',
        ]);
        
        if ($ride_type_validator->fails()) {
            return response()->json([
                'error' => $ride_type_validator->errors()->all()
            ]);
        }

        $success_resp = array();
        $time_slot = NULL;
        $price_id = NULL;
        $carbonTime = Carbon::parse($request->pickup_time); // Parses the time to a Carbon instance
        $hour = $carbonTime->hour;
        if ($hour >= 5 && $hour < 12) {
            $time_slot = 1;
        } elseif ($hour >= 12 && $hour < 17) {
            $time_slot = 2;
        } elseif ($hour >= 17 && $hour < 21) {
            $time_slot = 3;
        } else {
            $time_slot = 4;
        }
        $radius = 10;
        $price = 0;
        $latitude = floatval($request->pickup_lat);
        $longitude = floatval($request->pickup_lan);
        $sql = "SELECT `online_status`,`id` as `driver_id`,( 6371 * acos( cos(radians($latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($longitude)) + sin(radians($latitude)) * sin(radians(latitude)) ) ) AS distance FROM `drivers` WHERE `online_status` = 1 having `distance` <= $radius order by `distance` ASC";
        $nearbyDrivers = DB::select($sql);
        $whr_price['car_type_id'] = $request->car_type_id;
        $whr_price['time_slot'] = $time_slot;
        $sale_price = RidePrice::where($whr_price)->first();
        if(isset($sale_price->sale_price) && !is_null($sale_price->sale_price)){
            $getDistanceAndTime = Helper::getDistanceAndTime($request->pickup_location,$request->drop_location);
            if(isset($getDistanceAndTime['distance_km']) && !is_null($getDistanceAndTime['distance_km'])){
                $price = number_format(($sale_price->sale_price * $getDistanceAndTime['distance_km']),2);
                $price_id = $sale_price->id;
                $success_resp['distance_km'] = $getDistanceAndTime['distance_km'];
            }
            if(isset($getDistanceAndTime['duration_minutes']) && !is_null($getDistanceAndTime['duration_minutes'])){
                $success_resp['duration_minutes'] = $getDistanceAndTime['duration_minutes'];
            }
            if(isset($getDistanceAndTime['duration_meters']) && !is_null($getDistanceAndTime['duration_meters'])){
                $success_resp['duration_meters'] = $getDistanceAndTime['duration_meters'];
            }
            if(isset($getDistanceAndTime['duration_seconds']) && !is_null($getDistanceAndTime['duration_seconds'])){
                $success_resp['duration_seconds'] = $getDistanceAndTime['duration_seconds'];
            }
        }
        $success_resp['price'] = $price;
        $success_resp['price_id'] = $price_id;
        if(count($nearbyDrivers) > 0){
            $success_resp['is_driver_found'] = true;
        }else{
            $success_resp['is_driver_found'] = false;
        }
        return response()->json($success_resp);
    }
}
