<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\Ride;
use App\Models\Trip;
use App\Models\User;
use App\Models\RideDetail;
use App\Models\CityMaster;
use App\Models\StateMaster;
use App\Models\CityPinCode;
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
        return view('admin/drivers/index', $data);
    }

    public function get_drivers(Request $request)
    {
        if ($request->ajax()) {
            $data = Driver::latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function($data){ $formatedDate = Carbon::createFromFormat('Y-m-d H:i:s', $data->created_at)->format('d-m-Y'); return $formatedDate; })
                ->addIndexColumn()
                ->editColumn('franchise_approval', function($row){ 
                    if(isset($row->franchise_approval) && !is_null($row->franchise_approval)){
                        if($row->franchise_approval == 1){
                            $status = '<label class="badge badge-success text-white">Approved</label>';
                        }else{
                            $status = '<label class="badge badge-danger text-white">Decline</label>';
                        }
                    }else{
                        $status = '<label class="badge badge-warning text-white">NA</label>';
                    }
                    return $status;
                })
                ->addColumn('franchise_name', function($row){ 
                    $franchise_name = 'NA';
                    if(isset($row->franchise_data->name) && !is_null($row->franchise_data->name)){
                        $franchise_name = $row->franchise_data->name;
                    }
                    return $franchise_name;
                })
                ->editColumn('driver_status', function($row){ 
                    if($row->driver_status == 1){
                        $status = '<label class="badge badge-success text-white">Active</label>';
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
                    if($row->driver_status == 1){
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
                    $edit_url = '<a href="'.@route('admin.edit-drivers-page',['id' => $row->id]).'"  class="dropdown-item">Edit</a>';
                    $view_url = '<a href="'.@route('admin.view-drivers-page',['id' => $row->id]).'"  class="dropdown-item">View</a>';
                    $delete_url = null;
                    $status_url = '<a href="'.@route('admin.drivers-status-page',['id' => $row->id, 'status' =>$status]).'" class="dropdown-item confirm_status" title="'.$title.'">'.$text.'</a>';
                    $actionBtn = '
                            <button class="btn btn-primary btn-border dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                                <div class="dropdown-menu">
                                    '.$edit_url.'
                                    '.$view_url.'
                                    '.$status_url.'
                                    '.$delete_url.'
                                </div>';
                    return $actionBtn;
                })
                ->rawColumns(['action','driver_status','profile_picture','franchise_approval'])
                ->make(true);
        }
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
                    $view_url = '<a href="'.@route('admin.view-rides-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Ride</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type','ride_status','booking_mode'])
                ->make(true);
        }
    }

    public function edit(Request $request, $id)
    {
        $data['user'] = Driver::find($id);
        if(is_null($data['user'])){
            return redirect()->route('admin.drivers-index-page')->with('error','Driver not found');
        }
        $data['state_lists'] = StateMaster::where('state_status','active')->where('country_code','IN')->get();
        $data['city_lists'] = CityMaster::where('state_id',$data['user']->state)->where('city_status','active')->get();
        // $data['city_pin_lists'] = CityPinCode::where('city_id',$data['user']->city)->where('pin_code_status',1)->get();
        $data['title'] = 'Edit Driver';
        return view('admin/drivers/edit',$data);
    }

    public function update(Request $request,$user_id)
    {
        $rules = [
            'name' => 'required',
            'phone_number' => 'required|numeric',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'postal' => 'required',
            'email' => [
                    'required',
                    'email',
                    Rule::unique('drivers')
                    ->where(function($query) use($request,$user_id){
                        $query->where('id', '!=', $user_id);
                        $query->where('email', $request->email);
                    }),
            ],
            'profile_picture' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('profile_picture'))
                    {
                        $extension = $request->file('profile_picture')->getClientOriginalExtension();
                        $fileSize  = $request->file('profile_picture')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                },
            ],
        ];
        $messages = [
            'name.required' => 'Please enter the name',
            'phone_number.required' => 'Please enter the phone number',
            'phone_number.numeric' => 'Please enter a valid phone number',
            'email.required' => 'Please enter the email address',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email already exists',
            'address.required' => 'Please enter the address',
            'address_two.required' => 'Please enter the street address',
            'city.required' => 'Please select the city',
            'state.required' => 'Please select the state',
            'postal.required' => 'Please select the pin code',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $upd_driver['name'] = $request->name;
            $upd_driver['email'] = $request->email;
            $upd_driver['phone_number'] = $request->phone_number;
            if($request->password && !is_null($request->password)){
                $upd_driver['password'] = bcrypt($request->password);
                $data['name'] = $request->name;
                $data['email'] = $request->email;
                $data['password'] = $request->password;
                Mail::to($request->email)->send(new DriverAccountCreationMail($data));
            }
            if($request->has('profile_picture'))
            {
                $path1 = Helper::uploadImage($request,'profile_picture');
                $upd_driver['profile_picture'] = $path1;
            }
            $upd_driver['postal'] = $request->postal;
            $upd_driver['city'] = $request->city;
            $upd_driver['state'] = $request->state;
            $upd_driver['address'] = $request->address;
            $upd_driver['updated_by'] = auth()->guard('admin')->user()->id;
            Driver::where('id',$user_id)->update($upd_driver);
            return redirect()->route('admin.drivers-index-page')->with('success','Driver updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $data['state_lists'] = StateMaster::where('state_status','active')->where('country_code','IN')->get();
        $data['title'] = 'Create Driver';
        return view('admin/drivers/create',$data);
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'phone_number' => 'required|numeric',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'postal' => 'required',
            'email' => [
                    'required',
                    'email',
                    Rule::unique('drivers')
                    ->where(function($query) use($request){
                        $query->where('email', $request->email);
                    }),
            ],
            'profile_picture' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('profile_picture'))
                    {
                        $extension = $request->file('profile_picture')->getClientOriginalExtension();
                        $fileSize  = $request->file('profile_picture')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                },
            ],
        ];
        $messages = [
            'name.required' => 'Please enter the name',
            'phone_number.required' => 'Please enter the phone number',
            'phone_number.numeric' => 'Please enter a valid phone number',
            'email.required' => 'Please enter the email address',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email already exists',
            'address.required' => 'Please enter the address',
            'city.required' => 'Please select the city',
            'state.required' => 'Please select the state',
            'postal.required' => 'Please select the pin code',
        ];
        $request->validate($rules,$messages);
        try 
        {
            if($request->has('profile_picture'))
            {
                $path1 = Helper::uploadImage($request,'profile_picture');
                $ins_driver['profile_picture'] = $path1;
            }
            $ins_driver['name'] = $request->name;
            $ins_driver['email'] = $request->email;
            $ins_driver['phone_number'] = $request->phone_number;
            $ins_driver['password'] = bcrypt($request->password);
            $ins_driver['postal'] = $request->postal;
            $ins_driver['city'] = $request->city;
            $ins_driver['state'] = $request->state;
            $ins_driver['address'] = $request->address;
            $ins_driver['driver_status'] = 1;
            $ins_driver['created_by'] = auth()->guard('admin')->user()->id;
            $ins_driver['updated_by'] = auth()->guard('admin')->user()->id;
            Driver::create($ins_driver);
            $data['name'] = $request->name;
            $data['email'] = $request->email;
            $data['password'] = $request->password;
            Mail::to($request->email)->send(new DriverAccountCreationMail($data));
            return redirect()->route('admin.drivers-index-page')->with('success','Driver added successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function view(Request $request, $id)
    {
        $data['user'] = Driver::find($id);
        if(is_null($data['user'])){
            return redirect()->route('admin.drivers-index-page')->with('error','Driver not found');
        }
        $data['title'] = 'View Driver';
        return view('admin/drivers/view',$data);
    }

    public function status(Request $request, $id, $status)
    {
        $whr['id'] = $id;
        Driver::where($whr)->update(['driver_status' => $status]);
        return redirect()->route('admin.drivers-index-page')->with('success', 'Status updated successfully');
    }
}
