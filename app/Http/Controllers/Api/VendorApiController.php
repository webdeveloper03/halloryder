<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;
use DB;
use Exception;
use Helper;
use Illuminate\Support\Facades\Validator;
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
use App\Models\WeightSlap;
use App\Models\Vendor;
use App\Models\VendorWallet;
use Mail;
use App\Mail\BookingMail;
use App\Mail\DriverNotAssignedMail;
use App\Mail\GuestAccountCreationMail;
use App\Mail\DriverBookingMail;
use App\Mail\BookingReceiverMail;

class VendorApiController extends Controller
{
    public function check_price(Request $request)
    {
        $ride_type_validator = Validator::make($request->all(), [
            'pickup_time' => 'required',
            'vehicle_type' => 'required',
            'weight_slap' => 'required',
            'booking_type' => 'required',
            'drop_location' => 'required',
            'drop_lat' => 'required',
            'drop_lan' => 'required',
            'pickup_location' => 'required',
            'pickup_lan' => 'required',
            'pickup_lat' => 'required',
        ]);

        if ($ride_type_validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Validation Error',
                'errors' => $ride_type_validator->errors()->all()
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
        $dedicated_orders = Ride::with('ride_details')->where('booking_mode',2)->where('date',date('Y-m-d'))->get();
        $dedicated_drivers = [];
        foreach($dedicated_orders as $dedicated_order){
            if(isset($dedicated_order->ride_details->driver_id) && !is_null($dedicated_order->ride_details->driver_id)){
                $dedicated_drivers[$dedicated_order->ride_details->driver_id] = $dedicated_order->ride_details->driver_id;
            }
        }
        $placeholders = implode(',', $dedicated_drivers);
        $radius = 10;
        $price = 0;
        $latitude = floatval($request->pickup_lat);
        $longitude = floatval($request->pickup_lan);
        if(count($dedicated_drivers) > 0){
            $sql = "SELECT `online_status`,`id` as `driver_id`,( 6371 * acos( cos(radians($latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($longitude)) + sin(radians($latitude)) * sin(radians(latitude)) ) ) AS distance FROM `drivers` WHERE `online_status` = 1  AND `id` NOT IN ($placeholders) having `distance` <= $radius order by `distance` ASC";
        }else{
            $sql = "SELECT `online_status`,`id` as `driver_id`,( 6371 * acos( cos(radians($latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($longitude)) + sin(radians($latitude)) * sin(radians(latitude)) ) ) AS distance FROM `drivers` WHERE `online_status` = 1 having `distance` <= $radius order by `distance` ASC";
        }
        $nearbyDrivers = DB::select($sql);
        $whr_price['car_type_id'] = $request->vehicle_type;
        $whr_price['time_slot'] = $time_slot;
        $whr_price['price_type'] = $request->booking_type;
        $whr_price['weight_slap'] = $request->weight_slap;
        $sale_price = RidePrice::where($whr_price)->first();
        if(isset($sale_price->sale_price) && !is_null($sale_price->sale_price)){
            $getDistanceAndTime = Helper::getDistanceAndTime($request->pickup_location,$request->drop_location);
            if(isset($getDistanceAndTime['distance_km']) && !is_null($getDistanceAndTime['distance_km'])){
                $price = number_format(($sale_price->sale_price * $getDistanceAndTime['distance_km']),2);
                $price_id = $sale_price->id;
            }
        }
        if(count($nearbyDrivers) > 0 && $price > 0){
            $success_resp['delivery_cost'] = $price;
            $success_resp['price_id'] = $price_id;
            $success_resp['currency'] = 'INR';
            $success_resp['status'] = "success";
            $success_resp['driver_found'] = true;
        }else{
            $success_resp['status'] = "failed";
            $success_resp['driver_found'] = false;
            $success_resp['message'] = "No delivery boy available";
        }

        return response()->json($success_resp);
    }

    public function weight_slaps(Request $request)
    {
        $weight_slaps_array = [];
        $weight_slaps = WeightSlap::where('slap_status',1)->get();
        foreach($weight_slaps as $slap) {
            $weight_slaps_array[] = [
                'id' => $slap->id,
                'weight_range' => $slap->weight_from.' - '.$slap->weight_to.' kg',
                'created_at' => $slap->created_at,
                'updated_at' => $slap->updated_at,  
            ];
        }
        if ($weight_slaps->isEmpty()) {
            return response()->json([
                "status"=>"failed",
                "message"=>"No weight slaps available"
            ]);
        }

        return response()->json([
            "status"=>"success",
            "weight_slaps"=>$weight_slaps_array,
        ]);
    }

    public function vehicle_types(Request $request)
    {
        $vehicle_types_array = [];
        $vehicle_types = CarType::where('type_status',1)->get();
        foreach($vehicle_types as $type) {
            $vehicle_types_array[] = [
                'id' => $type->id,
                'type' => $type->type_name,
                'type_description' => $type->type_description,
                'created_at' => $type->created_at,
                'updated_at' => $type->updated_at,  
            ];
        }
        if ($vehicle_types->isEmpty()) {
            return response()->json([
                "status"=>"failed",
                "message"=>"No vehicle type available"
            ]);
        }

        return response()->json([
            "status"=>"success",
            "vehicle_types"=>$vehicle_types_array,
        ]);
    }

    public function place_order(Request $request)
    {
        $place_order_validator = Validator::make($request->all(), [
            'payment_method' => 'required',
            'vehicle_type' => 'required',
            'pickup_location' => 'required',
            'pickup_lan' => 'required',
            'pickup_lat' => 'required',
            'drop_location' => 'required',
            'drop_lat' => 'required',
            'drop_lan' => 'required',
            'delivery_cost' => 'required',
            'pickup_time' => 'required',
            'weight_slap' => 'required',
            'price_id' => 'required',
            'booking_type' => 'required',
            'receiver_name' => 'required',
            'receiver_email' => 'required',
            'receiver_phone' => 'required',
            'sender_name' => 'required',
            'sender_email' => 'required',
            'sender_phone' => 'required',
            'parcel_description' => 'required',
        ]);

        if ($place_order_validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Validation Error',
                'errors' => $place_order_validator->errors()->all()
            ]);
        }

        try 
        {
            $token = $request->bearerToken();
            $vendorId = $vendor = Vendor::where('vendor_api_key', $token)->first();
            if(is_null($vendorId)) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            $vendorId = $vendorId->id;
            $wallet = VendorWallet::where('vendor_id', $vendorId)->first();
            $wallet_balance = 0;
            if(!is_null($wallet)){
                $wallet_balance = $wallet->balance; 
            }
            if($wallet_balance < $request->delivery_cost){
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Insufficient wallet balance, Please recharge your wallet',
                ]);
            }

            $radius = 10;
            $price = 0;
            $latitude = floatval($request->pickup_lat);
            $longitude = floatval($request->pickup_lan);
            $dedicated_orders = Ride::with('ride_details')->where('booking_mode',2)->where('date',date('Y-m-d'))->get();
            $dedicated_drivers = [];
            foreach($dedicated_orders as $dedicated_order){
                if(isset($dedicated_order->ride_details->driver_id) && !is_null($dedicated_order->ride_details->driver_id)){
                    $dedicated_drivers[$dedicated_order->ride_details->driver_id] = $dedicated_order->ride_details->driver_id;
                }
            }
            $placeholders = implode(',', $dedicated_drivers);
            $radius = 10;
            $price = 0;
            $latitude = floatval($request->pickup_lat);
            $longitude = floatval($request->pickup_lan);
            if(count($dedicated_drivers) > 0){
                $sql = "SELECT `online_status`,`id` as `driver_id`,`name`,`email`,( 6371 * acos( cos(radians($latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($longitude)) + sin(radians($latitude)) * sin(radians(latitude)) ) ) AS distance FROM `drivers` WHERE `online_status` = 1  AND `id` NOT IN ($placeholders) having `distance` <= $radius order by `distance` ASC";
            }else{
                $sql = "SELECT `online_status`,`id` as `driver_id`,`name`,`email`,( 6371 * acos( cos(radians($latitude)) * cos(radians(latitude)) * cos(radians(longitude) - radians($longitude)) + sin(radians($latitude)) * sin(radians(latitude)) ) ) AS distance FROM `drivers` WHERE `online_status` = 1 having `distance` <= $radius order by `distance` ASC";
            }

            $nearbyDrivers = DB::select($sql);
            if(count($nearbyDrivers) == 0){
                return response()->json([
                    'status' => 'failed',
                    'message' => 'No delivery boy available',
                ]);
            }
            $duration_seconds = $distance_km = $duration_minutes = $duration_meters = 0;
            $getDistanceAndTime = Helper::getDistanceAndTime($request->pickup_location,$request->drop_location);
            if(isset($getDistanceAndTime['distance_km']) && !is_null($getDistanceAndTime['distance_km'])){
                $distance_km = $getDistanceAndTime['distance_km'];
            }
            if(isset($getDistanceAndTime['duration_minutes']) && !is_null($getDistanceAndTime['duration_minutes'])){
                $duration_minutes = $getDistanceAndTime['duration_minutes'];
            }
            if(isset($getDistanceAndTime['duration_meters']) && !is_null($getDistanceAndTime['duration_meters'])){
                $duration_meters = $getDistanceAndTime['duration_meters'];
            }
            if(isset($getDistanceAndTime['duration_seconds']) && !is_null($getDistanceAndTime['duration_seconds'])){
                $duration_seconds = $getDistanceAndTime['duration_seconds'];
            }

            $insert_booking = new Booking();
            $insert_booking->vendor_id = $vendorId;
            $insert_booking->status = '0';
            $insert_booking->pickup_location = $request->pickup_location;
            $insert_booking->pickup_time = $request->pickup_time;
            $insert_booking->pickup_lat = $request->pickup_lat;
            $insert_booking->pickup_lan = $request->pickup_lan;
            $insert_booking->drop_location = $request->drop_location;
            $insert_booking->drop_lat = $request->drop_lat;
            $insert_booking->drop_lan = $request->drop_lan;
            $insert_booking->ride_type = 1;
            $insert_booking->car_type_id = $request->vehicle_type;
            $insert_booking->distance_km = $distance_km;
            $insert_booking->distance_meter = $duration_meters;
            $insert_booking->distance_seconds = $duration_seconds;
            $insert_booking->distance_minutes = $duration_minutes;
            $insert_booking->date = date('Y-m-d');
            $insert_booking->booked_seats = 1; 
            $insert_booking->save();

            $booking_id = $insert_booking->id;
            
            $start_otp= rand(100000, 999999);
            $end_otp= rand(100000, 999999);

            $ride = new Ride();
            $ride->booking_id = $booking_id;
            $ride->vendor_id = $vendorId;
            $ride->price_id = $request->price_id;
            $ride->date = date('Y-m-d');
            $ride->ride_uid = Ride::geRideUuId();
            $ride->ride_type = 1;
            $ride->parcel_description = $request->parcel_description;
            $ride->weight_slap = $request->weight_slap;
            $ride->booking_mode = $request->booking_type;
            $ride->receiver_name = $request->receiver_name;
            $ride->receiver_email = $request->receiver_email;
            $ride->receiver_phone = $request->receiver_phone;
            $ride->sender_name = $request->sender_name;
            $ride->sender_email = $request->sender_email;
            $ride->sender_phone = $request->sender_phone;
            $ride->booked_seats = 1;
            $ride->remaining_seats = 1;
            $ride->total_seats = 1;
            $ride->status = 1;
            $ride->ride_start_otp = $start_otp;
            $ride->ride_end_otp = $end_otp;
            $ride->total_amount = $request->delivery_cost;
            $ride->amount = $request->delivery_cost;
            $ride->save();

            $ride_id = $ride->id;

            $insert_ride_details = new RideDetail();
            $insert_ride_details->ride_id = $ride_id;
            $insert_ride_details->vendor_id = $vendorId;
            $insert_ride_details->booking_id = $booking_id;
            $insert_ride_details->booked_seats= 1;
            $insert_ride_details->car_type_id = $request->vehicle_type;
            $insert_ride_details->amount = $request->delivery_cost;
            $insert_ride_details->date = date('Y-m-d');
            $insert_ride_details->save();

            if(count($nearbyDrivers) > 0){
                foreach($nearbyDrivers as $driver){
                    $ins_driver_req['vendor_id'] = $vendorId;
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

            $ride_payment = new RidePayment();
            $ride_payment->vendor_id = $vendorId;
            $ride_payment->booking_id = $booking_id;
            $ride_payment->ride_id = $ride_id;
            $ride_payment->total_amount = $request->delivery_cost;
            $ride_payment->paid_amount = $request->delivery_cost;
            $ride_payment->transaction_type = 1;
            if($request->payment_method == 'WALLET'){
                $ride_payment->payment_type = 3;
                $ride_payment->payment_method = 'Wallet';
                $ride_payment->payment_status = 2;
            }else{ 
                $ride_payment->payment_type = 1;
                $ride_payment->payment_method = 'Cash On Delivery';
                $ride_payment->payment_status = 2;
            }
            $ride_payment->save();

            $order_data['name'] = $vendor->name;
            $order_data['ride'] = Booking::with(['payment_details','ride_details.weight_slap_details'])->where('id',$booking_id)->first();
            $order_data['subject'] = 'Booking Placed';
            $order_data['order_title'] = 'Booking Placed, Driver Assigned Successfully';
            // Mail::to($vendor->email)->send(new BookingMail($order_data));
            
            $receiver_data['name'] = $request->receiver_name;
            $receiver_data['ride'] = Booking::with(['payment_details','ride_details','ride_details.weight_slap_details'])->where('id',$booking_id)->first();
            $receiver_data['subject'] = 'Booking Placed';
            $receiver_data['order_title'] = 'Booking Placed, Driver Assigned Successfully';
            Mail::to($request->receiver_email)->send(new BookingReceiverMail($receiver_data));
            
            return response()->json([
                "status"=>"success",
                "message"=>"Order placed successfully",
                "booking_id"=>$ride->ride_uid,
                "tracking_url"=>@route('vendor.view-bookings-page',['id'=>$ride->ride_uid]) 
            ]);
        } catch (Exception $th) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Server Error',
                'errors' => [$th->getMessage()]
            ]);
        }
    }

    public function booking_types(Request $request)
    {
        $booking_types = [
            ["id" => 1, "type" => "Standard", ],
            ["id" => 2, "type" => "Dedicated",],
        ];

        if (empty($booking_types)) {
            return response()->json([
                "status"=>"failed",
                "message"=>"No booking type available"
            ]);
        }

        return response()->json([
            "status"=>"success",
            "booking_types"=>$booking_types,
        ]);
    }
}
