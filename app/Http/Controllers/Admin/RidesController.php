<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\Trip;
use App\Models\User;
use App\Models\RideDetail;
use App\Models\Booking;
use App\Models\RideRequest;
use App\Models\DriverRouteAndCar;
use App\Models\RidePrice;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Exception;
use Helper;
use Carbon\Carbon;
use DataTables;
use Mail;
use App\Mail\BookingMail;

class RidesController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Rides List';
        return view('admin/rides/index',$data);
    }

    public function get_rides(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->addColumn('user_name', function($row){
                    $user_name = 'NA';
                    if(isset($row->user_data->name) && !is_null($row->user_data->name)){
                        $user_name = $row->user_data->name;
                    }
                    return $user_name;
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
                        $status = '<label class="badge badge-success text-white">One Way Ride</label>';
                    }elseif($row->ride_type == 2){
                        $status = '<label class="badge badge-info text-white">Round Way Ride</label>';
                    }elseif($row->ride_type == 3){
                        $status = '<label class="badge badge-primary text-white">Shared Booking Ride</label>';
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
                        $status = '<label class="badge badge-danger text-white">Ride Cancelled By Me</label>';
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
                    $view_url = '<a href="'.@route('admin.view-rides-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Ride</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type','ride_status'])
                ->make(true);
        }
    }

    public function cod_bookings(Request $request)
    {
        $data['title'] = 'COD Booking List';
        return view('admin/rides/cod_bookings',$data);
    }

    public function get_cod_bookings(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::whereHas('ride_payments', function($query){
                $query->where('payment_type', 1);
            })->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->addColumn('user_name', function($row){
                    $user_name = 'NA';
                    if(isset($row->user_data->name) && !is_null($row->user_data->name)){
                        $user_name = $row->user_data->name;
                    }
                    return $user_name;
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
                        $status = '<label class="badge badge-success text-white">One Way Ride</label>';
                    }elseif($row->ride_type == 2){
                        $status = '<label class="badge badge-info text-white">Round Way Ride</label>';
                    }elseif($row->ride_type == 3){
                        $status = '<label class="badge badge-primary text-white">Shared Booking Ride</label>';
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
                        $status = '<label class="badge badge-danger text-white">Ride Cancelled By Me</label>';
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
                    $view_url = '<a href="'.@route('admin.view-rides-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Ride</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type','ride_status'])
                ->make(true);
        }
    }

    public function view(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['ride'] = Ride::where($whr)->first();
        if(is_null($data['ride'])){
            return redirect()->route('admin.index-page')->with('error','Ride not found');
        }
        $data['ride_details'] = RideDetail::where('ride_id',$id )->get();
        $data['title'] = 'View Ride';
        return view('admin/rides/view',$data);
    }

    public function unassigned_bookings(Request $request)
    {
        $data['title'] = 'Unassigned Bookings List';
        return view('admin/unassigned_bookings/index',$data);
    }

    public function get_unassigned_bookings(Request $request)
    {
        if ($request->ajax()) {
            $data = Booking::where('status','0')->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->addColumn('user_name', function($row){
                    $user_name = 'NA';
                    if(isset($row->user_data->name) && !is_null($row->user_data->name)){
                        $user_name = $row->user_data->name;
                    }
                    return $user_name;
                })
                ->addColumn('pickup_location', function($row){
                    $pickup_location = 'NA';
                    if(isset($row->pickup_location) && !is_null($row->pickup_location)){
                        $pickup_location = $row->pickup_location;
                    }
                    return $pickup_location;
                })
                ->addColumn('drop_location', function($row){
                    $drop_location = 'NA';
                    if(isset($row->drop_location) && !is_null($row->drop_location)){
                        $drop_location = $row->drop_location;
                    }
                    return $drop_location;
                })
                ->addColumn('action', function($row){
                    $view_url = '<a href="'.@route('admin.view-unassigned-bookings-page', ["id"=>$row->id]).'"  class="btn btn-primary btn-border">View Booking</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type'])
                ->make(true);
        }
    }

    public function view_unassigned_bookings(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['booking'] = Booking::where($whr)->first();
        if(is_null($data['booking'])){
            return redirect()->route('admin.index-page')->with('error','Booking not found');
        }
        $data['drivers'] = Driver::all();
        $data['title'] = 'View Booking';
        return view('admin/unassigned_bookings/view',$data);
    }

    public function assign_driver(Request $request, $id)
    {
        $booking = Booking::where('id',$id)->first();
        if(is_null($booking)){
            return redirect()->route('admin.view-unassigned-bookings-page',['id'=>$id])->with('error','Booking not found');
        }
        $rules = ['driver_id'=> 'required'];
        $messages = ['driver_id.required'=> 'Please choose the driver' ];
        $request->validate($rules,$messages);
        try
        {
            $whr_driver['id'] = $request->driver_id;
            $whr_driver['driver_status'] = 1;
            $driver = Driver::where($whr_driver)->first();
            if(is_null($driver)){
                return redirect()->route('admin.view-unassigned-bookings-page',['id'=>$id])->with('error','Driver not found');
            }
            $get_ride = Ride::where('booking_id',$id)->first();
            if(is_null($get_ride)){
                return redirect()->route('admin.view-unassigned-bookings-page',['id'=>$id])->with('error','Ride not found');
            }
            $ride_id = $get_ride->id;
            $whr_ride_det['ride_id'] = $ride_id;
            $get_ride_det = RideDetail::where($whr_ride_det)->first();
            if(is_null($get_ride_det->driver_id)){
                $get_ride_det->driver_id = $request->driver_id;
                $get_ride_det->car_id = $driver->car_id;
                $get_ride_det->status = 1;
                $get_ride_det->save();
                $get_ride->status = 1;
                $get_ride->save();
                $booking->status = 1;
                $booking->save();
            }
            $user = User::find($booking->user_id);
            if(!is_null($user)){
                $booking_id = $id;
                $order_data['name'] = $user->name;
                $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                $order_data['subject'] = 'Driver Assigned For Ride - '.$get_ride->ride_uid;
                $order_data['order_title'] = 'Driver assigned successfully for - '.$get_ride->ride_uid;
                // Mail::to($user->email)->send(new BookingMail($order_data));
            }
            return redirect()->route('admin.rides-page')->with('success','Driver assigned successfully');
        }catch(Exception $e){
            return redirect()->route('admin.view-unassigned-bookings-page',['id'=>$id])->with('error',$e->getMessage());
        }
    }
}
