<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Exception;
use Helper;
use Carbon\Carbon;
use App\Models\Ride;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\RideDetail;
use App\Models\RideRequest;
use DataTables;

class RideRequestController extends Controller
{
    public function index(Request $request)
    {
        $where['date'] = date('Y-m-d');
        $where['driver_id'] = auth()->guard('driver')->user()->id;
        $data['rides'] = RideRequest::where($where)->get();
        $data['title'] = 'Ride Requests';
        return view('driver/rideRequests',$data);
    }

    public function acceptRide(Request $request, $ride_id)
    {
        $whr_ride_req['ride_id'] = $ride_id;
        $whr_ride_req['driver_id'] = auth()->guard('driver')->user()->id;
        $get_ride_req = RideRequest::where($whr_ride_req)->first();
        if(is_null($get_ride_req)){
            return redirect()->route('driver.ride-requests-index-page')->with('error','Ride not found');
        }
        $whr_ride['ride_id'] = $ride_id;
        $get_ride = RideDetail::where($whr_ride)->first();
        if(is_null($get_ride)){
            return redirect()->route('driver.ride-requests-index-page')->with('error','Ride not found');
        }
        if(!is_null($get_ride->driver_id)){
            if($get_ride->driver_id !== auth()->guard('driver')->user()->id){
                return redirect()->route('driver.ride-requests-index-page')->with('error','Ride already assigned to another driver');
            }
        }
        $get_ride->driver_id = auth()->guard('driver')->user()->id;
        $get_ride->car_id = auth()->guard('driver')->user()->car_id;
        $get_ride->save();

        $booking = Booking::find($get_ride->booking_id);
        $booking->status = 1;
        $booking->save();
        
        return redirect()->route('driver.ride-requests-index-page')->with('success','Ride accepted');
    }
}
