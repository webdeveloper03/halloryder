<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\Trip;
use App\Models\User;
use App\Models\RideDetail;
use App\Models\Booking;
use App\Models\RidePrice;
use App\Models\WeightSlap;
use App\Models\DriverPayout;
use App\Models\FranchisePayout;
use App\Models\DriverBookingAttachment;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Mail;
use App\Mail\BookingMail;
use Exception;
use Helper;
use Carbon\Carbon;
use DataTables;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;

class RidesController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Bookings';
        return view('vendor/rides/index',$data);
    }

    public function get_active_bookings(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::where('vendor_id', '=', auth()->guard('vendor')->user()->id)->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->addColumn('driver_name', function($row){
                    $driver_name = 'NA';
                    if(isset($row->ride_details->driver_details) && !is_null($row->ride_details->driver_details)){
                        $driver_name = $row->ride_details->driver_details->name;
                    }
                    return $driver_name;
                })
                ->addColumn('ride_date', function($row){
                    $ride_date = 'NA';
                    if(isset($row->date) && !is_null($row->date)){
                        $ride_date = $row->date;
                    }
                    return $ride_date;
                })
                ->addColumn('ride_time', function($row){
                    $ride_time = 'NA';
                    if(isset($row->ride_time) && !is_null($row->ride_time)){
                        $ride_time = date('h:i A',strtotime($row->ride_time));
                    }
                    return $ride_time;
                })
                ->editColumn('ride_type', function($row){ 
                    if($row->ride_type == 1){
                        $status = '<label class="badge badge-success text-white">One Way Booking</label>';
                    }elseif($row->ride_type == 2){
                        $status = '<label class="badge badge-info text-white">Round Way Booking</label>';
                    }elseif($row->ride_type == 3){
                        $status = '<label class="badge badge-primary text-white">Shared Booking Booking</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">NA</label>';
                    }
                    return $status;
                })
                ->editColumn('ride_status', function($row){ 
                    if($row->status == 1){
                        $status = '<label class="badge badge-warning text-white">Ride Not Started</label>';
                    }elseif($row->status == 2){
                        $status = '<label class="badge badge-success text-white">Ride Started</label>';
                    }elseif($row->status == 3){
                        $status = '<label class="badge badge-success text-white">Ride Completed</label>';
                    }elseif($row->status == 4){
                        $status = '<label class="badge badge-danger text-white">Ride Cancelled User</label>';
                    }elseif($row->status == 5){
                        $status = '<label class="badge badge-danger text-white">Ride Cancelled By Driver</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">NA</label>';
                    }
                    return $status;
                })
                ->editColumn('booking_mode', function($row){ 
                    if($row->booking_mode == 1){
                        $status = '<label class="badge badge-success text-white">Standard</label>';
                    }elseif($row->booking_mode == 2){
                        $status = '<label class="badge badge-info text-white">Dedicated</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">NA</label>';
                    }
                    return $status;
                })
                ->addColumn('car_type', function($row){
                    $car_type = 'NA';
                    if(isset($row->ride_details->car_type_details->type_name) && !is_null($row->ride_details->car_type_details->type_name)){
                        $car_type = $row->ride_details->car_type_details->type_name;
                    }
                    return $car_type;
                })
                ->addColumn('car_name', function($row){
                    $car_name = 'NA';
                    if(isset($row->ride_details->car_details->car_name) && !is_null($row->ride_details->car_details->car_name)){
                        $car_name = $row->ride_details->car_details->car_name;
                    }
                    return $car_name;
                })
                ->addColumn('pickup_location', function($row){
                    $pickup_location = 'NA';
                    if(isset($row->booking->pickup_location) && !is_null($row->booking->pickup_location)){
                        $pickup_location = $row->booking->pickup_location;
                    }
                    return $pickup_location;
                })
                ->addColumn('drop_location', function($row){
                    $drop_location = 'NA';
                    if(isset($row->booking->drop_location) && !is_null($row->booking->drop_location)){
                        $drop_location = $row->booking->drop_location;
                    }
                    return $drop_location;
                })
                ->addColumn('action', function($row){
                    $view_url = '<a href="'.@route('vendor.view-bookings-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Booking</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type','ride_status','booking_mode'])
                ->make(true);
        }
    }

    public function view_bookings(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['ride'] = Ride::where('vendor_id', '=', auth()->guard('vendor')->user()->id)->where($whr)->first();
        if(is_null($data['ride'])){
            return redirect()->route('vendor.index-page')->with('error','Booking not found');
        }
        $ride_whr['ride_id'] = $id;
        $data['ride_details'] = RideDetail::where($ride_whr)->get(); 
        $data['booking_attachment'] = DriverBookingAttachment::where(['ride_id'=>$id])->get(); 
        $data['title'] = 'View Active Booking';
        return view('vendor/rides/view',$data);
    }
}
