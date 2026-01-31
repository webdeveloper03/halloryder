<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\Trip;
use App\Models\User;
use App\Models\RideDetail;
use Auth;
use DataTables;
use Illuminate\Validation\Rule;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Mail;
use App\Mail\DriverAccountCreationMail;
use Helper;

class DriversController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Drivers List';
        return view('franchise/drivers/index', $data);
    }

    public function get_drivers(Request $request)
    {
        if ($request->ajax()) {
            $data = Driver::where('franchise_id',auth()->guard('franchise')->user()->id)->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('franchise_approval', function($row){ 
                    if($row->franchise_approval == 1){
                        $status = '<label class="badge badge-success text-white">Approved</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                 ->editColumn('profile_picture', function($row){
                    $image = 'N/A';
                    if(!is_null($row->profile_picture)){
                        $image = '<img src="'.asset($row->profile_picture).'" style="height:5rem" />';
                    }
                    return $image;
                })
                ->editColumn('name', function($row){
                    $return = 'NA';
                    if(isset($row->name) && !is_null($row->name)){
                        $return = $row->name;
                    }
                    return $return;
                })
                ->editColumn('address', function($row){
                    $return = 'NA';
                    if(isset($row->address) && !is_null($row->address)){
                        $return = $row->address;
                    }
                    return $return;
                })
                ->editColumn('phone_number', function($row){
                    $return = 'NA';
                    if(isset($row->phone_number) && !is_null($row->phone_number)){
                        $return = $row->phone_number;
                    }
                    return $return;
                })
                ->editColumn('email', function($row){
                    $return = 'NA';
                    if(isset($row->email) && !is_null($row->email)){
                        $return = $row->email;
                    }
                    return $return;
                })
                ->addColumn('action', function($row){
                    if($row->franchise_approval == 1){
                        $status = 0;
                        $class = 'btn-danger';
                        $icon = 'fa fa-times';
                        $title = 'Click to disable';
                        $text = 'Disable';
                    }else{
                        $status = 1;
                        $class = 'btn-success';
                        $icon = 'fa fa-check';
                        $title = 'Click to enable';
                        $text = 'Enable';
                    }
                    $view_url = '<a href="'.@route('franchise.view-drivers-page',['id' => $row->id]).'"  class="dropdown-item">View</a>';
                    $status_url = '<a href="'.@route('franchise.drivers-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$view_url.'
                                    '.$status_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','franchise_approval','profile_picture'])
                ->make(true);
        }
    }

    public function view(Request $request, $id)
    {
        $whr['id'] = $id;
        $whr['franchise_id'] = auth()->guard('franchise')->user()->id;
        $data['user'] = Driver::where($whr)->first();
        if(is_null($data['user'])){
            return redirect()->route('franchise.drivers-index-page')->with('error','Driver not found');
        }
        $data['title'] = 'View Driver';
        return view('franchise/drivers/view',$data);
    }
    
    public function get_driver_rides(Request $request,$id)
    {
        if ($request->ajax()) {
            $data = Ride::whereHas('ride_details', function($query)use($id){
                $query->where('driver_id', '=', $id);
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
                ->editColumn('ride_status', function($row){ 
                    if($row->status == 1){
                        $status = '<label class="badge badge-warning text-white">Booking Not Started</label>';
                    }elseif($row->status == 2){
                        $status = '<label class="badge badge-success text-white">Booking Started</label>';
                    }elseif($row->status == 3){
                        $status = '<label class="badge badge-success text-white">Booking Completed</label>';
                    }elseif($row->status == 4){
                        $status = '<label class="badge badge-danger text-white">Booking Cancelled</label>';
                    }elseif($row->status == 6){
                        $status = '<label class="badge badge-success text-white">Booking Completed</label>';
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
                    $view_url = '<a href="'.@route('franchise.view-bookings-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Ride</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type','ride_status', 'booking_mode'])
                ->make(true);
        }
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        Driver::where($whr)->update(['franchise_approval' => $status]);
        return redirect()->route('franchise.drivers-index-page')->with('success', 'Status updated successfully');
    }
}
