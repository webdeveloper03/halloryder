<?php

namespace App\Http\Controllers\Franchise;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Validation\Rule;
use App\Rules\MatchFranchisePassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Franchise;
use App\Models\Setting;
use App\Models\Ride;
use Exception;
use Helper;
use Carbon\Carbon;
use DataTables;

class FranchiseController extends Controller
{
    public function index(Request $request)
    {
        $data['completed_rides'] = Ride::with('ride_details.driver_details')->whereIn('status',[3])
        ->whereHas('ride_details.driver_details', function($query){
            $query->where('franchise_id', '=', auth()->guard('franchise')->user()->id);
        })->count();
        $data['active_rides'] = Ride::with('ride_details.driver_details')->whereIn('status',[1,2])
        ->whereHas('ride_details.driver_details', function($query){
            $query->where('franchise_id', '=', auth()->guard('franchise')->user()->id);
        })->count();
        $data['total_rides'] = Ride::with('ride_details.driver_details')->whereHas('ride_details.driver_details', function($query){
            $query->where('franchise_id', '=', auth()->guard('franchise')->user()->id);
        })->count();
        $data['title'] = 'Dashboard';
        return view('franchise/index', $data);
    }

    public function profile(Request $request)
    {
        $data['title'] = 'My Profile';
        return view('franchise/profile',$data);
    }

    public function get_latest_bookings(Request $request)
    {
        if ($request->ajax()) {
            $data = Ride::whereHas('ride_details.driver_details', function($query){
                $query->where('franchise_id', '=', auth()->guard('franchise')->user()->id);
            })->latest()->get();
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
                    $view_url = '<a href="'.@route('franchise.view-bookings-page',['id' => $row->id]).'"  class="btn btn-primary btn-border">View Booking</a>';
                    return $view_url;
                })
                ->rawColumns(['action','ride_type','ride_status','booking_mode'])
                ->make(true);
        }
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'account_name' => 'required',
            'account_number' => 'required',
            'account_ifsc' => 'required',
            'account_bank' => 'required',
            'account_branch' => 'required',
            'account_upi' => 'required',
            'aadhar_number' => 'required',
            'pan_card' => 'required',
            'email' => [
                            'required',
                            Rule::unique('franchises')
                            ->where(function($query) use($request){
                                $query->where('id', '!=', Auth::guard('franchise')->user()->id);
                                $query->where('email', $request->email);
                            }),
                        ],
        ],[
            'name.required' => 'Please enter the first name',
            'email.required' => 'Please enter the email',
            'email.unique' => 'This email address already exists',
            'account_name.required' => 'Please enter the account name',
            'account_number.required' => 'Please enter the account number',
            'account_ifsc.required' => 'Please enter the account ifsc',
            'account_bank.required' => 'Please enter the account bank',
            'account_branch.required' => 'Please enter the account branch',
            'account_upi.required' => 'Please enter the account upi',
            'aadhar_number.required' => 'Please enter the aadhaar number',
            'pan_card.required' => 'Please enter the pan card',
        ]);
        
        try 
        {
            $update['email'] = $request->email;
            $update['name'] = $request->name;
            $update['account_name'] = $request->account_name;
            $update['account_bank'] = $request->account_bank;
            $update['account_number'] = $request->account_number;
            $update['account_ifsc'] = $request->account_ifsc;
            $update['account_branch'] = $request->account_branch;
            $update['account_upi'] = $request->account_upi;
            $update['aadhar_number'] = $request->aadhar_number;
            $update['pan_card'] = $request->pan_card;
            
            if($request->has('profile_picture'))
            {
                $file1 = $request->file('profile_picture');
                $filename1 = Str::uuid().'.'.$file1->getClientOriginalExtension();
                $file1->move(public_path("uploads/".date('Y')."/".date('m')."/"), $filename1);
                $path1 = "uploads/".date('Y')."/".date('m')."/" . $filename1;
                $update['profile_picture'] = $path1;
            }
            if($request->hasFile('aadhaar_document')){
                $update['aadhaar_document'] = Helper::uploadImage($request,'aadhaar_document');
            }
            if($request->hasFile('pan_document')){
                $update['pan_document'] = Helper::uploadImage($request,'pan_document');
            }
            Franchise::where('id', Auth::guard('franchise')->user()->id)->update($update);
            return redirect()->route('franchise.profile-page')->with('success', 'Profile Updated Successfully');
        } catch (Exception $e) {
            return redirect()->route('franchise.profile-page')->with('error', 'Oops something went wrong');
        }
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'currentpassword' => ['required', new MatchFranchisePassword],
            'newpassword' => ['required'],
            'confirmpassword' => ['same:newpassword'],
        ]);
        
        try {
            Franchise::find(auth()->guard('franchise')->user()->id)->update(['password'=> Hash::make($request->newpassword)]);
            Auth::guard('franchise')->logout();
            return redirect()->route('franchise.login-page')->with('success', 'Password updated successfully');
        } catch (Exception $e) {
            return redirect()->route('franchise.profile-page')->with('error', 'Oops something went wrong');
        }
    }

    public function checkOldPassword(Request $request)
    {
        if (!Hash::check($request->currentpassword, auth()->guard('franchise')->user()->password)) {
            return 'false';
        }else{
            return 'true';
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('franchise')->logout();
        return redirect()->route('franchise.login-page')->with('success', 'Logged out successfully');
    }
}