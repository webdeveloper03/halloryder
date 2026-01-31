<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\Trip;
use App\Models\User;
use App\Models\RideDetail;
use App\Models\Booking;
use App\Models\RideRequest;
use App\Models\DriverRouteAndCar;
use App\Models\RidePrice;

class ReportsController extends Controller
{
    public function bookingReports(Request $request)
    {
        if(count($_GET) > 0)
        {
            $data['rides'] = RideDetail::when($request, function ($query, $request) {
                                if(!is_null($request->booking_date)){
                                    return $query->whereDate('date', date('Y-m-d',strtotime($request->booking_date)));
                                }
                            })
                            ->whereHas('ride_details',function($q)use($request){
                                if(!is_null($request->ride_status)){
                                    $q->where('status',$request->ride_status);
                                }
                                if(!is_null($request->ride_type)){
                                    $q->where('ride_type',$request->ride_type);
                                }
                            })
                            ->get();
        }else{
            $data['rides'] = RideDetail::all();
        }
        $data['title'] = 'Booking Reports';
        return view('admin/reports/bookingReports',$data);
    }
    
    public function driverReports(Request $request)
    {
        if(count($_GET) > 0)
        {
            $data['rides'] = RideDetail::when($request, function ($query, $request) {
                                if(!is_null($request->booking_date)){
                                    return $query->whereDate('date', date('Y-m-d',strtotime($request->booking_date)));
                                }
                            })
                            ->whereHas('ride_details',function($q)use($request){
                                if(!is_null($request->ride_status)){
                                    $q->where('status',$request->ride_status);
                                }
                                if(!is_null($request->ride_type)){
                                    $q->where('ride_type',$request->ride_type);
                                }
                            })
                            ->whereHas('trip_details',function($q)use($request){
                                if(!is_null($request->driver)){
                                    $q->where('driver_id',$request->driver);
                                }
                            })
                            ->get();
        }else{
            $data['rides'] = RideDetail::all();

        }
        $data['drivers'] = Driver::where('driver_status',1)->get();
        $data['title'] = 'Driver Reports';
        return view('admin/reports/driverReports',$data);
    }

    public function customerReports(Request $request)
    {
        if(count($_GET) > 0)
        {
            $data['rides'] = RideDetail::when($request, function ($query, $request) {
                                if(!is_null($request->booking_date)){
                                    return $query->whereDate('date', date('Y-m-d',strtotime($request->booking_date)));
                                }
                            })
                            ->whereHas('ride_details',function($q)use($request){
                                if(!is_null($request->ride_status)){
                                    $q->where('status',$request->ride_status);
                                }
                                if(!is_null($request->ride_type)){
                                    $q->where('ride_type',$request->ride_type);
                                }
                            })
                            ->whereHas('trip_details',function($q)use($request){
                                if(!is_null($request->user)){
                                    $q->where('user_id',$request->user);
                                }
                            })
                            ->get();
        }else{
            $data['rides'] = RideDetail::all();
        }
        $data['customers'] = User::where('user_status',1)->get();
        $data['title'] = 'Customer Reports';
        return view('admin/reports/customerReports',$data);
    }
}
