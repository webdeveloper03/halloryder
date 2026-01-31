<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Validation\Rule;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Admin;
use App\Models\Setting;
use App\Models\RoundTripPrice;
use Exception;
use Helper;
use Carbon\Carbon;
use DataTables;
use App\Models\Ride;
use App\Models\Trip;
use App\Models\User;
use App\Models\Driver;
use App\Models\Car;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $data['completed_rides'] = Ride::with('trip')->whereIn('status',[3])->count();
        $data['total_rides'] = Ride::with('trip')->count();
        $data['total_users'] = User::count();
        $data['total_drivers'] = Driver::count();
        $data['total_cars'] = Car::count();
        $data['title'] = 'Dashboard';
        return view('admin/index', $data);
    }

    public function get_dashboard_rides(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::where('date',date('Y-m-d'))->latest()->get();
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
                        $status = '<label class="badge badge-danger text-white">Ride Cancelled</label>';
                    }elseif($row->status == 6){
                        $status = '<label class="badge badge-success text-white">Ride Completed</label>';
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

    public function round_trip_price_migration(Request $request)
    {
        $ride_prices = [
            [
                'car_type_id' => 2,
                'ride_hours' => 4,
                'ride_kilometers' => 40,
                'sale_price' => 1500,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 2,
                'ride_hours' => 5,
                'ride_kilometers' => 50,
                'sale_price' => 1700,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 2,
                'ride_hours' => 8,
                'ride_kilometers' => 80,
                'sale_price' => 2400,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 2,
                'ride_hours' => 10,
                'ride_kilometers' => 100,
                'sale_price' => 2800,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 3,
                'ride_hours' => 4,
                'ride_kilometers' => 40,
                'sale_price' => 1300,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 3,
                'ride_hours' => 5,
                'ride_kilometers' => 50,
                'sale_price' => 1500,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 3,
                'ride_hours' => 8,
                'ride_kilometers' => 80,
                'sale_price' => 2200,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 3,
                'ride_hours' => 10,
                'ride_kilometers' => 100,
                'sale_price' => 2600,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 1,
                'ride_hours' => 4,
                'ride_kilometers' => 40,
                'sale_price' => 1100,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 1,
                'ride_hours' => 5,
                'ride_kilometers' => 50,
                'sale_price' => 1300,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 1,
                'ride_hours' => 8,
                'ride_kilometers' => 80,
                'sale_price' => 2000,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
            [
                'car_type_id' => 1,
                'ride_hours' => 10,
                'ride_kilometers' => 100,
                'sale_price' => 2400,
                'price_status' => 1,
                'created_by' => Auth::guard('admin')->user()->id,
                'updated_by' => Auth::guard('admin')->user()->id,
            ],
        ];
        if(count($ride_prices) > 0){
            foreach($ride_prices as $ride_price){
                $whr['car_type_id'] = $ride_price['car_type_id'];
                $whr['ride_hours'] = $ride_price['ride_hours'];
                $whr['ride_kilometers'] = $ride_price['ride_kilometers'];
                $insOrUpd['car_type_id'] = $ride_price['car_type_id'];
                $insOrUpd['ride_hours'] = $ride_price['ride_hours'];
                $insOrUpd['ride_kilometers'] = $ride_price['ride_kilometers'];
                $insOrUpd['ride_price'] = $ride_price['ride_price'];
                $insOrUpd['price_status'] = $ride_price['price_status'];
                $insOrUpd['created_by'] = $ride_price['created_by'];
                $insOrUpd['updated_by'] = $ride_price['updated_by'];
                RoundTripPrice::updateOrCreate($whr,$insOrUpd);
            }
        }
        return redirect()->route('admin.index-page')->with('success','Round trip price migration updated successfully');
    }

    public function profile(Request $request)
    {
        $data['title'] = 'My Profile';
        return view('admin/profile',$data);
    }

    public function settings(Request $request)
    {
        $data['setting'] = Setting::first();
        $data['title'] = 'Settings';
        return view('admin/settings',$data);
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'site_name' => 'required',
            'site_info' => 'required',
            'site_logo' => [
                function ($attribute, $value, $fail) use ($request) {
                    if($request->hasFile('site_logo'))
                    {
                        $extension = $request->file('site_logo')->getClientOriginalExtension();
                        $fileSize  = $request->file('site_logo')->getSize();
                        if (!in_array($extension,['jpg','jpeg','png','bmp','gif','svg','webp'])){
                            $fail('Allowed file types jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                },
            ],
            'address' =>'required',
            'city' =>'required',
            'state' =>'required',
            'pin_code' =>'required',
            'phone_number' =>'required|numeric',
            'mobile' =>'required|numeric',
            'whatsapp_number' =>'required|numeric',
            'email_one' =>'required|email',
        ],[
            'site_name.required' => 'Please enter the name',
            'site_info.required' => 'Please enter the site info',
            'address.required' => 'Please enter the address',
            'city.required' => 'Please enter the city',
            'state.required' => 'Please enter the state',
            'pin_code.required' => 'Please enter the pin code',
            'phone_number.required' => 'Please enter the phone number',
            'mobile.required' => 'Please enter the mobile number',
            'whatsapp_number.required' => 'Please enter the whatsapp number',
            'email_one.required' => 'Please enter the whatsapp number',
            'email_one.email' => 'Please enter a valid email address',
        ]);
        try 
        {
            $update['site_name'] = $request->site_name;
            $update['site_info'] = $request->site_info;
            if($request->has('site_logo'))
            {
                $file1 = $request->file('site_logo');
                $filename1 = Str::uuid().'.'.$file1->getClientOriginalExtension();
                $file1->move(public_path("uploads/".date('Y')."/".date('m')."/"), $filename1);
                $path1 = "uploads/".date('Y')."/".date('m')."/" . $filename1;
                $update['site_logo'] = $path1;
            }
            $update['address'] = $request->address;
            $update['city'] = $request->city;
            $update['state'] = $request->state;
            $update['pin_code'] = $request->pin_code;
            $update['phone_number'] = $request->phone_number;
            $update['phone_number_two'] = $request->phone_number_two;
            $update['mobile'] = $request->mobile;
            $update['whatsapp_number'] = $request->whatsapp_number;
            $update['email_one'] = $request->email_one;
            $update['email_two'] = $request->email_two;
            $update['facebook_link'] = $request->facebook_link;
            $update['twitter_link'] = $request->twitter_link;
            $update['instagram_link'] = $request->instagram_link;
            $update['youtube_link'] = $request->youtube_link;
            $update['linkedin_link'] = $request->linkedin_link;
            Setting::updateOrCreate(['id' => 1],$update);
            return redirect()->route('admin.settings-page')->with('success', 'Settings Updated Successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.settings-page')->with('error', 'Oops something went wrong');
        }
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => [
                            'required',
                            Rule::unique('admins')
                            ->where(function($query) use($request){
                                $query->where('id', '!=', Auth::guard('admin')->user()->id);
                                $query->where('email', $request->email);
                            }),
                        ],
        ],[
            'name.required' => 'Please enter the first name',
            'email.required' => 'Please enter the email',
            'email.unique' => 'This email address already exists',
        ]);
        
        $update['email'] = $request->email;
        $update['name'] = $request->name;
        
        if($request->has('profile_picture'))
        {
            $file1 = $request->file('profile_picture');
            $filename1 = Str::uuid().'.'.$file1->getClientOriginalExtension();
            $file1->move(public_path("uploads/".date('Y')."/".date('m')."/"), $filename1);
            $path1 = "uploads/".date('Y')."/".date('m')."/" . $filename1;
            $update['profile_picture'] = $path1;
        }
        try {
            Admin::where('id', Auth::guard('admin')->user()->id)->update($update);
            return redirect()->route('admin.profile-page')->with('success', 'Profile Updated Successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.profile-page')->with('error', 'Oops something went wrong');
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'currentpassword' => ['required', new MatchOldPassword],
            'newpassword' => ['required'],
            'confirmpassword' => ['same:newpassword'],
        ]);
        
        try {
            Admin::find(auth()->guard('admin')->user()->id)->update(['password'=> Hash::make($request->newpassword)]);
            Auth::guard('admin')->logout();
            return redirect()->route('admin.login-page')->with('success', 'Password updated successfully');
        } catch (Exception $e) {
            return redirect()->route('admin.profile-page')->with('error', 'Oops something went wrong');
        }
    }

    public function checkOldPassword(Request $request)
    {
        if (!Hash::check($request->currentpassword, auth()->guard('admin')->user()->password)) {
            return 'false';
        }else{
            return 'true';
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login-page')->with('success', 'Logged out successfully');
    }
}