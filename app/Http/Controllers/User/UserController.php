<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\User;
use App\Models\StateMaster;
use App\Models\Ride;
use App\Models\RideDetail;
use App\Models\Booking;
use App\Models\CityMaster;
use App\Models\RideReview;
use Illuminate\Validation\Rule;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use PDF;
use Helper;
use Mail;
use App\Mail\BookingMail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $data['states_list'] = StateMaster::where('state_status','active')->where('country_code','IN')->get();
        $data['city_list'] = CityMaster::where(['city_status'=>'active','state_id'=>Auth::user()->state])->get();
        $data['title'] = 'My Account';
        return view('user/index',$data);
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'address' => 'required',
            'state' => 'required',
            'city' => 'required',
            'phone_number' => 'required',
            'name' => 'required',
            'email' => [
                            'required',
                            Rule::unique('users')
                            ->where(function($query) use($request){
                                $query->where('id', '!=', Auth::user()->id);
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
                            $fail('Allowed file types : jpg,jpeg,png,bmp,gif,svg,webp');
                        }
                        if ($fileSize > 5242880){
                            $fail('Allowed file size is 5 MB');
                        }
                    }
                },
            ],
        ],[
            'name.required' => 'Please enter the name',
            'address.required' => 'Please enter the address',
            'state.required' => 'Please enter the state',
            'city.required' => 'Please enter the city',
            'phone_number.required' => 'Please enter the phone number',
            'email.required' => 'Please enter the email',
            'email.unique' => 'This email address already exists',
        ]);
        
        $update['email'] = $request->email;
        $update['name'] = $request->name;
        $update['phone_number'] = $request->phone_number;
        $update['address'] = $request->address;
        $update['city'] = $request->city;
        $update['state'] = $request->state;
        
        if($request->has('profile_picture'))
        {
            $file1 = $request->file('profile_picture');
            $filename1 = Str::uuid().'.'.$file1->getClientOriginalExtension();
            $file1->move(public_path("uploads/".date('Y')."/".date('m')."/"), $filename1);
            $path1 = "uploads/".date('Y')."/".date('m')."/" . $filename1;
            $update['profile_picture'] = $path1;
        }
        try 
        {
            User::where('id', Auth::user()->id)->update($update);
            return redirect()->route('user.index-page')->with('success', 'Profile Updated Successfully');
        } catch (Exception $e) {
            return redirect()->route('user.index-page')->with('error', 'Oops something went wrong');
        }
    }

    public function changePassword(Request $request)
    {
        $data['title'] = 'Change Password';
        return view('user/change-password',$data);
    }

    public function get_city(Request $request)
    {
        $whr_city['state_id'] = $request->state_id;
        $whr_city['city_status'] = 'active';
        $cities = CityMaster::where($whr_city)->get();
        $options = '<option value="">Select City</option>';
        if($cities->count() > 0){
            foreach($cities as $city){
                $options.= '<option value="'.$city->id.'">'.$city->city_name.'</option>';
            }
        }
        return $options;
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'currentpassword' => ['required', new MatchOldPassword],
            'newpassword' => ['required'],
            'confirmpassword' => ['same:newpassword'],
        ],[
            'currentpassword.required' => 'Please enter the current password',
            'newpassword.required' => 'Please enter the new password',
            'confirmpassword.required' => 'Please enter the confirm password',
        ]);
        
        try {
            User::find(auth()->user()->id)->update(['password'=> Hash::make($request->newpassword)]);
            Auth::logout();
            return redirect()->route('user.login-page')->with('success', 'Password updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Oops something went wrong');
        }
    }

    public function checkOldPassword(Request $request)
    {
        if (!Hash::check($request->currentpassword, auth()->user()->password)) {
            return 'false';
        }else{
            return 'true';
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('website.index-page')->with('success','Logged out successfully');
    }
}
