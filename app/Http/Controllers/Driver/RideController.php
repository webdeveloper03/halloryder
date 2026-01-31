<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\Trip;
use App\Models\User;
use App\Models\RideDetail;
use App\Models\RideRequest;
use App\Models\Booking;
use App\Models\RidePrice;
use App\Models\RidePayment;
use App\Models\DriverBookingAttachment;
use App\Models\DriverPayout;
use App\Models\FranchisePayout;
use App\Models\VendorWallet;
use App\Models\VendorWalletPayment;
use App\Models\WalletTransaction;
use App\Models\CarType;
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

class RideController extends Controller
{
    public function completed_rides(Request $request)
    {
        $data['title'] = 'Completed Rides';
        return view('driver/completed-rides/index',$data);
    }

    public function get_completed_rides(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::whereIn('status',[3])->whereHas('ride_details', function($query){
                $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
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
                        $status = '<label class="badge badge-danger text-white">Ride Cancelled By Driver</label>';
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
                    $view_url = '<a href="'.@route('driver.view-completed-rides-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Ride</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type','ride_status'])
                ->make(true);
        }
    }

    public function view_completed_rides(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['ride'] = Ride::with('ride_details')->whereHas('ride_details', function($query){
            $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
        })->where($whr)->first();
        if(is_null($data['ride'])){
            return redirect()->route('driver.index-page')->with('error','Ride not found');
        }

        $ride_whr['ride_id'] = $id;
        $data['ride_details'] = RideDetail::where($ride_whr)->get();
        $data['title'] = 'View Completed Ride';
        return view('driver/completed-rides/view',$data);
    }

    public function active_rides(Request $request)
    {
        $data['title'] = 'Active Rides';
        return view('driver/active-rides/index',$data);
    }

    public function get_active_rides(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::whereIn('status',[1,2])->whereHas('ride_details', function($query){
                $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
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
                    $view_url = '<a href="'.@route('driver.view-active-rides-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Booking</a>';
                    $start_trip_link = NULL;
                    if($row->status == 1){
                        $start_trip_link = '<a href="'.@route('driver.start-active-rides-page',['id' => $row->id]).'"  class="btn btn-success btn-border">Start Trip</a>';
                    }
                    $end_trip_link = NULL;
                    if($row->status == 2){
                        $end_trip_link = '<a href="'.@route('driver.end-active-rides-page',['id' => $row->id]).'"  class="btn btn-success btn-border">End Trip</a>';
                    }
                    return '<div>
                        '.$view_url.'
                        '.$start_trip_link.'
                        '.$end_trip_link.'
                    </div>';
                })
                ->rawColumns(['action','ride_type','ride_status'])
                ->make(true);
        }
    }

    public function view_active_rides(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['ride'] = Ride::with('ride_details')->whereHas('ride_details', function($query){
            $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
        })->where($whr)->first();
        if(is_null($data['ride'])){
            return redirect()->route('driver.index-page')->with('error','Ride not found');
        }
        $ride_whr['ride_id'] = $id;
        $data['ride_details'] = RideDetail::where($ride_whr)->get(); 
        $data['title'] = 'View Active Ride';
        return view('driver/active-rides/view',$data);
    }

    public function cod_rides(Request $request)
    {
        $data['title'] = 'COD Bookings';
        return view('driver/cod-rides/index',$data);
    }

    public function get_cod_rides(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::whereHas('ride_details', function($query){
                $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
            })->whereHas('ride_payments', function($query){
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
                    $view_url = '<a href="'.@route('driver.view-cod-rides-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Booking</a>';
                    return '<div>
                        '.$view_url.'
                    </div>';
                })
                ->rawColumns(['action','ride_status'])
                ->make(true);
        }
    }

    public function view_cod_rides(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['ride'] = Ride::with('ride_details')->whereHas('ride_details', function($query){
            $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
        })->where($whr)->first();
        if(is_null($data['ride'])){
            return redirect()->route('driver.index-page')->with('error','Booking not found');
        }
        $ride_whr['ride_id'] = $id;
        $data['ride_details'] = RideDetail::where($ride_whr)->get(); 
        $data['booking_attachment'] = DriverBookingAttachment::where(['ride_id'=>$id,'driver_id'=>auth()->guard('driver')->user()->id])->get(); 
        $data['title'] = 'View Active Booking';
        return view('driver/cod-rides/view',$data);
    }

    public function start_active_rides(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['ride'] = Ride::with('ride_details')->whereHas('ride_details', function($query){
            $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
        })->where($whr)->first();
        if(is_null($data['ride'])){
            return redirect()->route('driver.index-page')->with('error','Booking not found');
        }
        if($data['ride']->status == 2) {
            return redirect()->route('driver.index-page')->with('error','Ride already started');
        }
        $ride_whr['ride_id'] = $id;
        $data['ride_details'] = RideDetail::where($ride_whr)->get(); 
        $data['booking_attachment'] = DriverBookingAttachment::where(['ride_id'=>$id,'driver_id'=>auth()->guard('driver')->user()->id])->get(); 
        $data['title'] = 'Start Trip';
        return view('driver/active-rides/start_trip',$data);
    }

    public function end_active_rides(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['ride'] = Ride::with('ride_details')->whereHas('ride_details', function($query){
            $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
        })->where($whr)->first();
        if(is_null($data['ride'])){
            return redirect()->route('driver.index-page')->with('error','Booking not found');
        }
        if($data['ride']->status == 3) {
            return redirect()->route('driver.index-page')->with('error','Ride already ended');
        }
        $ride_whr['ride_id'] = $id;
        $data['ride_details'] = RideDetail::where($ride_whr)->get(); 
        $data['booking_attachment'] = DriverBookingAttachment::where(['ride_id'=>$id,'driver_id'=>auth()->guard('driver')->user()->id])->get(); 
        $data['title'] = 'Start Trip';
        return view('driver/active-rides/end_trip',$data);
    }

    public function update_ride_active(Request $request,$id)
    {
        $request->validate([
            'ride_status' => 'required',
        ],[
            'ride_status.required'=> 'Please select the ride status'
        ]);

        try 
        {
            $apiKey = env('GOOGLE_MAP_API','AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0'); // Store key in .env
            $whr['id'] = $id;
            // $whr['driver_id'] = auth()->guard('driver')->user()->id;
            $upd['status'] = $request->ride_status;
            if(!is_null($request->ride_start_time)){
                $upd['start_time'] = date('Y-m-d H:i:s',strtotime($request->ride_start_time));
            }
            if(!is_null($request->ride_end_time)){
                $upd['end_time'] = date('Y-m-d H:i:s',strtotime($request->ride_end_time));
            }
            $ride = Ride::where($whr)->first();
            if(is_null($ride)){
                return redirect()->route('driver.index-page')->with('error','Ride not found');
            }
            $ride_details = RideDetail::where('ride_id',$ride->id)->first();
            if(is_null($ride_details)){
                return redirect()->route('driver.index-page')->with('error','Ride not found');
            }
            if($request->ride_status == 2)
            {
                if($ride->ride_start_otp == $request->ride_start_otp)
                {
                    if(is_null($request->capture_latitude) && is_null($request->capture_longitude)){
                        return redirect()->back()
                        ->withInput($request->all())
                        ->withErrors([
                            'ride_status' => 'Please enable location access',
                        ]);
                    }
                    
                    if(is_null($request->pickup_lat) && is_null($request->pickup_lan)){
                        return redirect()->back()
                        ->withInput($request->all())
                        ->withErrors([
                            'ride_status' => 'Please enable location access',
                        ]);
                    }

                    if($request->has('booking_attachment'))
                    {
                        $file1 = $request->file('booking_attachment');
                        $filename1 = Str::uuid().'.'.$file1->getClientOriginalExtension();
                        $file1->move(public_path("uploads/".date('Y')."/".date('m')."/"), $filename1);
                        $path1 = "uploads/".date('Y')."/".date('m')."/" . $filename1;
                        $ins_attachment['ride_id'] = $id;
                        $ins_attachment['ride_type'] = 1;
                        $ins_attachment['driver_id'] = auth()->guard('driver')->user()->id;
                        $ins_attachment['attachment_type'] = $file1->getClientOriginalExtension();
                        $ins_attachment['attachment'] = $path1;
                        $metadata = [
                            'capture_latitude' => $request->capture_latitude,
                            'capture_longitude' => $request->capture_longitude,
                            'capture_user_agent' => $request->capture_user_agent,
                            'capture_date_time' => now(),
                        ];
                        $ins_attachment['meta_data'] = json_encode($metadata,TRUE);
                        DriverBookingAttachment::create($ins_attachment);
                    }
                    if(isset($ride->vendor_details) && !is_null($ride->vendor_details)){
                        $wallet = VendorWallet::where(['vendor_id' => $ride->vendor_details->id])->first();
                        if($ride->payment_details->payment_type == 3 && $ride->payment_details->payment_status == 2 && !is_null($wallet)){
                            if($wallet->balance < $ride->total_amount){
                                return redirect()->back()
                                ->withInput($request->all())
                                ->with(
                                    'error' ,'You have insufficient wallet balance to start this booking. Please contact admin.',
                                );
                            }
                            $ride_payment = RidePayment::where('id',$ride->payment_details->id)->first();
                            $ride_payment->payment_status = 1;
                            $ride_payment->save();
                            $wallet->balance -= $ride->total_amount;
                            $wallet->save();
                            $wallet_transaction = new WalletTransaction();
                            $wallet_transaction->vendor_id = $ride->vendor_details->id;
                            $wallet_transaction->ride_id = $ride->id;
                            $wallet_transaction->vendor_payment_id = $ride_payment->id;
                            $wallet_transaction->type = 'debit';
                            $wallet_transaction->amount = $ride->total_amount;
                            $wallet_transaction->save();
                        }
                    }
                    $ride->pickup_lat = $request->pickup_lat;
                    $ride->pickup_lan = $request->pickup_lan;
                    $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
                        'latlng' => "$request->pickup_lat,$request->pickup_lan",
                        'key' => $apiKey,
                    ]);
                    if ($response->successful()) {
                        $data = $response->json();
                        if (!empty($data['results'])) {
                            $ride->pickup_location = $data['results'][0]['formatted_address'];
                        }
                    }
                    $ride->update($upd);
                    $ride->save();

                    $ride_details->status = 2;
                    $ride_details->save();
                    $message = 'Ride started successfully';
                    $user = User::find($ride_details->user_id);
                    if(!is_null($user))
                    {
                        $booking_id = $ride->booking_id;
                        $order_data['name'] = $user->name;
                        $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                        $order_data['subject'] = 'Ride - '.$ride->ride_uid.' Started';
                        $order_data['order_title'] = 'Ride - '.$ride->ride_uid.' Started Successfully';
                        // Mail::to($user->email)->send(new BookingMail($order_data));
                    }
                    return redirect()->route('driver.active-rides-page')->with('success', $message);
                }
                else
                {
                    return redirect()->back()
                    ->withInput($request->all())
                    ->withErrors([
                        'ride_status' => 'Invalid ride start otp',
                    ]);
                }
            }
            elseif($request->ride_status == 3)
            {
                if($ride->status != 2){
                    return redirect()->back()->withInput($request->all())
                    ->withErrors([
                        'ride_status' => 'Booking not started yet',
                    ]);
                }
                if($ride->ride_end_otp == $request->ride_end_otp)
                {
                    if(is_null($request->capture_latitude) && is_null($request->capture_longitude)){
                        return redirect()->back()
                        ->withInput($request->all())
                        ->withErrors([
                            'ride_status' => 'Please enable location access',
                        ]);
                    }
                    
                    if(is_null($request->drop_lat) && is_null($request->drop_lan)){
                        return redirect()->back()
                        ->withInput($request->all())
                        ->withErrors([
                            'ride_status' => 'Please enable location access',
                        ]);
                    }

                    if($request->has('booking_attachment'))
                    {
                        $file1 = $request->file('booking_attachment');
                        $filename1 = Str::uuid().'.'.$file1->getClientOriginalExtension();
                        $file1->move(public_path("uploads/".date('Y')."/".date('m')."/"), $filename1);
                        $path1 = "uploads/".date('Y')."/".date('m')."/" . $filename1;
                        $ins_attachment['ride_id'] = $id;
                        $ins_attachment['ride_type'] = 2;
                        $ins_attachment['driver_id'] = auth()->guard('driver')->user()->id;
                        $ins_attachment['attachment_type'] = $file1->getClientOriginalExtension();
                        $ins_attachment['attachment'] = $path1;
                        $metadata = [
                            'capture_latitude' => $request->capture_latitude,
                            'capture_longitude' => $request->capture_longitude,
                            'capture_user_agent' => $request->capture_user_agent,
                            'capture_date_time' => now(),
                        ];
                        $ins_attachment['meta_data'] = json_encode($metadata,TRUE);
                        DriverBookingAttachment::create($ins_attachment);
                    }
                    $ride->drop_lat = $request->drop_lat;
                    $ride->drop_lan = $request->drop_lan;
                    $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
                        'latlng' => "$request->drop_lat,$request->drop_lan",
                        'key' => $apiKey,
                    ]);
                    if ($response->successful()) {
                        $data = $response->json();
                        if (!empty($data['results'])) {
                            $ride->drop_location = $data['results'][0]['formatted_address'];
                        }
                    }
                    $whr_dr_pay['ride_id'] = $ride->id;
                    $whr_dr_pay['driver_id'] = auth()->guard('driver')->user()->id;
                    if(!DriverPayout::where($whr_dr_pay)->exists()){
                        $driver_commission = $ride->price_data->driver_commission ?? 0;
                        $distance_km = $ride->booking->distance_km;
                        $driver_payout = new DriverPayout();
                        $driver_payout->driver_id = auth()->guard('driver')->user()->id;
                        $driver_payout->ride_id = $ride->id;
                        $driver_payout->payout_amount = ($distance_km * $driver_commission);
                        $driver_payout->payout_status = 1;
                        $driver_payout->save();
                    }
                    $whr_fr_pay['ride_id'] = $ride->id;
                    $whr_fr_pay['driver_id'] = auth()->guard('driver')->user()->id;
                    if(isset(auth()->guard('driver')->user()->franchise_id) && !is_null(auth()->guard('driver')->user()->franchise_id)){
                        if(!FranchisePayout::where($whr_dr_pay)->exists()){
                            $franchise_commission = $ride->price_data->franchise_commission ?? 0;
                            $distance_km = $ride->booking->distance_km;
                            $franchise_payout = new FranchisePayout();
                            $franchise_payout->driver_id = auth()->guard('driver')->user()->id;
                            $franchise_payout->ride_id = $ride->id;
                            $franchise_payout->franchise_id = auth()->guard('driver')->user()->franchise_id;
                            $franchise_payout->payout_amount = ($distance_km * $franchise_commission);
                            $franchise_payout->payout_status = 1;
                            $franchise_payout->save();
                        }
                    }
                    $booking_minutes = $ride->booking->distance_minutes;
                    $start_time = Carbon::parse($ride->start_time);
                    $end_time = Carbon::parse($ride->end_time);
                    $diffInMinutes = $start_time->diffInMinutes($end_time); 
                    $time_slot = NULL;
                    $carbonTime = Carbon::parse($ride->booking->pickup_time); // Parses the time to a Carbon instance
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
                    $whr_price['car_type_id'] = $ride_details->car_type_id;
                    $whr_price['time_slot'] = $time_slot;
                    $sale_price = RidePrice::where($whr_price)->first();
                    $ride_price = $over_km_amount = 0;
                    if(!is_null($sale_price)){
                        $ride_price = ($sale_price->sale_price * $ride->booking->distance_km);
                    }
                    if($diffInMinutes > $booking_minutes){
                        if(!is_null($sale_price)){
                            $over_km_minutes = ($diffInMinutes - $booking_minutes);
                            $over_km_amount = ($over_km_minutes * $sale_price->cost_per_minute);
                            $ride->is_over_km = 1;
                            $ride->over_km_minutes = $over_km_minutes;
                            $ride->over_km_amount = $over_km_amount;
                            $ride->is_over_km_paid = 0;
                        }
                    }
                    $ride->price_id = $sale_price->id;
                    $ride->save();
                    $ride_price = ($ride_price + $over_km_amount);
                    $ride_payment = new RidePayment();
                    $ride_payment->user_id = $ride_details->user_id;
                    $ride_payment->booking_id = $ride->booking_id;
                    $ride_payment->ride_id = $ride->id;
                    $ride_payment->total_amount = $ride_price;
                    $ride_payment->paid_amount = $ride_price;
                    $ride_payment->payment_type = 2;
                    $ride_payment->payment_status = 2;
                    $ride_payment->save();
                    $order_data['name'] = $ride_details->user_details->name;
                    $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$ride->booking_id)->first();
                    $order_data['subject'] = 'Booking Payment Initiated';
                    $order_data['order_title'] = 'Booking Completed, Payment Initiated Please Complete The Payment';
                    // Mail::to($ride_details->user_details->email)->send(new BookingMail($order_data));
                    $getDistanceAndTime = Helper::getDistanceAndTime($ride->pickup_location,$ride->drop_location);
                    if(isset($getDistanceAndTime['distance_km']) && !is_null($getDistanceAndTime['distance_km'])){
                        $ride['distance_km'] = $getDistanceAndTime['distance_km'];
                    }
                    if(isset($getDistanceAndTime['duration_minutes']) && !is_null($getDistanceAndTime['duration_minutes'])){
                        $ride['distance_minutes'] = $getDistanceAndTime['duration_minutes'];
                    }
                    if(isset($getDistanceAndTime['duration_meters']) && !is_null($getDistanceAndTime['duration_meters'])){
                        $ride['distance_meter'] = $getDistanceAndTime['duration_meters'];
                    }
                    if(isset($getDistanceAndTime['duration_seconds']) && !is_null($getDistanceAndTime['duration_seconds'])){
                        $ride['distance_seconds'] = $getDistanceAndTime['duration_seconds'];
                    }
                    $ride->update($upd);
                    $ride->save();
                    $ride_details->status = 3;
                    $ride_details->save();  
                    $message = 'Ride completed successfully';
                    $user = User::find($ride_details->user_id);
                    if(!is_null($user))
                    {
                        $booking_id = $ride_details->booking_id;
                        $order_data['name'] = $user->name;
                        $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                        $order_data['subject'] = 'Ride - '.$ride->ride_uid.' Completed';
                        $order_data['order_title'] = 'Ride - '.$ride->ride_uid.' Completed Successfully';
                        // Mail::to($user->email)->send(new BookingMail($order_data));
                    }
                    return redirect()->route('driver.completed-rides-page')->with('success', $message);
                }
                else
                {
                    return redirect()->back()->withInput($request->all())->withErrors(['ride_status' => 'Invalid ride end otp',]);
                }
            }
            elseif($request->ride_status == 4)
            {
                $ride_details->status = 4;
                $ride_details->save();  
                $ride->status = 4;
                $ride->save();  
                $message = 'Ride Cancelled';
                $user = User::find($ride_details->user_id);
                if(!is_null($user))
                {
                    $booking_id = $ride_details->booking_id;
                    $order_data['name'] = $user->name;
                    $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                    $order_data['subject'] = 'Ride - '.$ride->ride_uid.' Cancelled';
                    $order_data['order_title'] = 'Ride - '.$ride->ride_uid.' Cancelled';
                    // Mail::to($user->email)->send(new BookingMail($order_data));
                }
                return redirect()->route('driver.cancelled-rides-page')->with('success', 'Ride cancelled successfully');
            }
            elseif($request->ride_status == 5)
            {
                $ride->update($upd);
                $ride_details->status = 5;
                $ride_details->save();  
                $ride->status = 5;
                $ride->save();  
                $message = 'Ride Cancelled';
                $user = User::find($ride_details->user_id);
                if(!is_null($user))
                {
                    $booking_id = $ride_details->booking_id;
                    $order_data['name'] = $user->name;
                    $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                    $order_data['subject'] = 'Ride - '.$ride->ride_uid.' Cancelled By Driver';
                    $order_data['order_title'] = 'Ride - '.$ride->ride_uid.' Cancelled';
                    Mail::to($user->email)->send(new BookingMail($order_data));
                }
                return redirect()->route('driver.cancelled-rides-page')->with('success', 'Ride cancelled by you');
            }
            else
            {
                return redirect()->route('driver.active-rides-page')->with('success', 'Ride updated successfully');
            }
        } catch (Exception $e) {
            return redirect()->route('driver.active-rides-page')->with('error', $e->getMessage());
        }
    }

    public function cancelled_rides(Request $request)
    {
        $data['title'] = 'Cancelled Rides';
        return view('driver/cancelled-rides/index',$data);
    }

    public function get_cancelled_rides(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::whereIn('status',[4,5])->whereHas('ride_details', function($query){
                $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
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
                ->editColumn('ride_status', function($row){ 
                    if($row->status == 1){
                        $status = '<label class="badge badge-warning text-white">Ride Not Started</label>';
                    }elseif($row->status == 2){
                        $status = '<label class="badge badge-success text-white">Ride Started</label>';
                    }elseif($row->status == 3){
                        $status = '<label class="badge badge-success text-white">Ride Completed</label>';
                    }elseif($row->status == 4){
                        $status = '<label class="badge badge-danger text-white">Ride Cancelled</label>';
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
                    $view_url = '<a href="'.@route('driver.view-cancelled-rides-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Ride</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type','ride_status'])
                ->make(true);
        }
    }

    public function view_cancelled_rides(Request $request,$id)
    {
        $whr['id'] = $id;
        $data['ride'] = Ride::with('ride_details')->whereHas('ride_details', function($query){
            $query->where('driver_id', '=', auth()->guard('driver')->user()->id);
        })->where($whr)->first();;
        if(is_null($data['ride'])){
            return redirect()->route('driver.index-page')->with('error','Ride not found');
        }
        $ride_whr['ride_id'] = $id;
        $data['ride_details'] = RideDetail::where($ride_whr)->get(); 
        $data['title'] = 'View Cancelled Ride';
        return view('driver/cancelled-rides/view',$data);
    }

    public function get_payment(Request $request)
    {
        $data['payment'] = RidePayment::find($request->payment_id);
        $data['title'] = 'Modal';
        return view('driver/active-rides/payment_modal',$data);
    }

    public function update_payment(Request $request,$payment_id)
    {
        $ride_type_validator = Validator::make($request->all(), [
            'payment_status'=> 'required',
        ],[
            'payment_status.required' => 'Please select the weight slap',
        ]);
        
        if ($ride_type_validator->fails()) {
            return redirect()->back()->with('error',implode(",",$ride_type_validator->errors()->all()));
        }
        try {
            $payment = RidePayment::find($payment_id);
            $payment->payment_status = $request->payment_status;
            if($request->payment_mode == 1){
                $payment->payment_type = 2;
                $payment->payment_method = $request->payment_method;
            }else{
                $payment->payment_type = 1;
                $payment->payment_method = 'Cash';
            }
            $payment->reference_id = $request->reference_id;
            $payment->save();
            return redirect()->back()->with('success','Payment updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function cancelBookings(Request $request,$id)
    {
        $request->validate([
            'ride_status' => 'required',
            'cancel_reason' => 'required',
        ],[
            'ride_status.required'=> 'Please select the status',
            'cancel_reason.required'=> 'Please enter the cancel reason'
        ]);

        try 
        {
            $apiKey = env('GOOGLE_MAP_API','AIzaSyCpl0BrXIZ5ddCgX4Ih-EDLkGLTFUHtVA0'); // Store key in .env
            $whr['id'] = $id;
            // $whr['driver_id'] = auth()->guard('driver')->user()->id;
            $upd['status'] = $request->ride_status;
            if(!is_null($request->ride_start_time)){
                $upd['start_time'] = date('Y-m-d H:i:s',strtotime($request->ride_start_time));
            }
            if(!is_null($request->ride_end_time)){
                $upd['end_time'] = date('Y-m-d H:i:s',strtotime($request->ride_end_time));
            }
            $ride = Ride::where($whr)->first();
            if(is_null($ride)){
                return redirect()->route('driver.index-page')->with('error','Booking not found');
            }
            $ride_details = RideDetail::where('ride_id',$ride->id)->first();
            if(is_null($ride_details)){
                return redirect()->route('driver.index-page')->with('error','Booking not found');
            }
            if($request->ride_status == 4)
            {
                $ride_details->status = 4;
                $ride_details->save();  
                $ride->status = 4;
                $ride->cancel_reason = $request->cancel_reason;
                $ride->save();  
                $message = 'Booking Cancelled';
                $user = User::find($ride_details->user_id);
                if(!is_null($user))
                {
                    $booking_id = $ride_details->booking_id;
                    $order_data['name'] = $user->name;
                    $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                    $order_data['subject'] = 'Booking - '.$ride->ride_uid.' Cancelled';
                    $order_data['order_title'] = 'Booking - '.$ride->ride_uid.' Cancelled';
                    // Mail::to($user->email)->send(new BookingMail($order_data));
                }
                return redirect()->route('driver.cancelled-rides-page')->with('success', 'Booking cancelled successfully');
            }
            elseif($request->ride_status == 5)
            {
                $ride->update($upd);
                $ride_details->status = 5;
                $ride_details->save();  
                $ride->status = 5;
                $ride->cancel_reason = $request->cancel_reason;
                $ride->save();  
                $message = 'Booking Cancelled';
                $user = User::find($ride_details->user_id);
                if(!is_null($user))
                {
                    $booking_id = $ride_details->booking_id;
                    $order_data['name'] = $user->name;
                    $order_data['ride'] = Booking::with(['payment_details','ride_details'])->where('id',$booking_id)->first();
                    $order_data['subject'] = 'Booking - '.$ride->ride_uid.' Cancelled By Driver';
                    $order_data['order_title'] = 'Booking - '.$ride->ride_uid.' Cancelled';
                    // Mail::to($user->email)->send(new BookingMail($order_data));
                }
                return redirect()->route('driver.cancelled-rides-page')->with('success', 'Booking cancelled by you');
            }
            else
            {
                return redirect()->route('driver.active-rides-page')->with('success', 'Booking updated successfully');
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function get_ride_fares(Request $request)
    {
        $data['car_types'] = CarType::where('type_status',1)->get();
        $data['title'] = 'Pricing List';
        return view('driver/ride-prices/index',$data);
    }

    public function get_ride_prices(Request $request)
    {
        if ($request->ajax()) {
            $whr = [];
            if(!is_null($request->ride_type)){
                $whr['ride_type'] = $request->ride_type;
            }
            if(!is_null($request->car_type_id)){
                $whr['car_type_id'] = $request->car_type_id;
            }
            if(!is_null($request->time_slot)){
                $whr['time_slot'] = $request->time_slot;
            }
            if(!is_null($request->price_type)){
                $whr['price_type'] = $request->price_type;
            }
            $data = RidePrice::where($whr)->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('price_status', function($row){ 
                    if($row->price_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
                    }else{
                        $status = '<label class="badge badge-danger text-white">Decline</label>';
                    }
                    return $status;
                })
                ->editColumn('time_slot', function($row){ 
                    $time_slot = 'NA';
                    if($row->time_slot == 1){
                        $time_slot = '<label class="badge badge-success text-white">Morning</label>';
                    }elseif($row->time_slot == 2){
                        $time_slot = '<label class="badge badge-info text-white">Afternoon</label>';
                    }elseif($row->time_slot == 3){
                        $time_slot = '<label class="badge badge-info text-white">Evening</label>';
                    }elseif($row->time_slot == 4){
                        $time_slot = '<label class="badge badge-primary text-white">Night</label>';
                    }
                    return $time_slot;
                })
                ->editColumn('cost_per_minute', function($row){
                    $return = 'NA';
                    if(isset($row->cost_per_minute) && !is_null($row->cost_per_minute)){
                        $return = $row->cost_per_minute;
                    }
                    return $return;
                })
                ->addColumn('car_type_name', function($row){
                    $return = 'NA';
                    if(isset($row->car_type_data->type_name) && !is_null($row->car_type_data->type_name)){
                        $return = $row->car_type_data->type_name;
                    }
                    return $return;
                })
                ->addColumn('price_type_data', function($row){
                    $price_type = 'NA';
                    if(isset($row->price_type) && !is_null($row->price_type)){
                        $price_types = Helper::getPriceTypes();
                        $price_type = $price_types[$row->price_type] ?? 'NA';
                    }
                    return $price_type;
                })
                ->editColumn('strike_price', function($row){
                    $return = 'NA';
                    if(isset($row->strike_price) && !is_null($row->strike_price)){
                        $return = $row->strike_price;
                    }
                    return $return;
                })
                ->editColumn('sale_price', function($row){
                    $return = 'NA';
                    if(isset($row->sale_price) && !is_null($row->sale_price)){
                        $return = $row->sale_price;
                    }
                    return $return;
                })
                ->editColumn('driver_commission', function($row){
                    $return = 'NA';
                    if(isset($row->driver_commission) && !is_null($row->driver_commission)){
                        $return = $row->driver_commission;
                    }
                    return $return;
                })
                ->editColumn('franchise_commission', function($row){
                    $return = 'NA';
                    if(isset($row->franchise_commission) && !is_null($row->franchise_commission)){
                        $return = $row->franchise_commission;
                    }
                    return $return;
                })
                ->rawColumns(['price_status','ride_type','time_slot'])
                ->make(true);
        }
    }
}
