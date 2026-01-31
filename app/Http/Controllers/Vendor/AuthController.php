<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Vendor;
use App\Models\CityMaster;
use App\Models\StateMaster;
use App\Models\CityPinCode;
use App\Mail\PasswordResetMail;
use App\Mail\VendorCreationMail;
use Illuminate\Support\Facades\Validator;
use Razorpay\Api\Api;
use Mail;
use Str;
use DB;
use Auth;
use Exception;
use Helper;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Login';
        return view('vendor/auth/login', $data);
    }

    public function checkLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::guard('vendor')->attempt(['email' => $request->email, 'password' => $request->password])){
            if(Auth::guard('vendor')->user()->vendor_status == 1){
                return redirect()->route('vendor.dashboard-page')->with('success', 'Welcome Back '.Auth::guard('vendor')->user()->name.' !');
            }else{
                Auth::guard('vendor')->logout();
                return redirect()->route('vendor.login-page')->with('error', "Your account is disabled, Admin will approve shortly");
            }
        }else{
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Invalid email or password',
                ]);
        }
    }

    public function signUp(Request $request)
    {
        $data['state_lists'] = StateMaster::where('state_status','active')->where('country_code','IN')->get();
        $data['title'] = 'Sign Up Page';
        return view('vendor/auth/signUp',$data);
    }

    public function register(Request $request)
    {
        $rules =  [
            'name' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'postal' => 'required',
            'phone_number' => [
                'required',
                'digits:10',
                'numeric',
                Rule::unique('vendors')
                ->where(function($query) use($request){
                    $query->where('phone_number', $request->phone_number);
                }),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('vendors')
                ->where(function($query) use($request){
                    $query->where('email', $request->email);
                }),
            ],
            'password' => 'required|confirmed',
            'password_confirmation' => 'required',
            'address' => 'required',
            'pan_card' => 'required',
            'aadhar_number' => 'required',
        ];
        $messages = [
            'name.required' => 'Please enter the first name',
            'phone_number.required' => 'Please enter the phone number',
            'phone_number.unique' => 'This phone number already exists',
            'email.required' => 'Please enter the email address',
            'email.unique' => 'This email already exists',
            'password.required' => 'Please enter the password',
            'password.confirmed' =>'Password not matched with confirm password',
            'address.required' => 'Please enter the address',
            'pan_card.required' => 'Please enter the pan number',
            'aadhar_number.required' => 'Please enter the aadhar number',
            'state_id.required' => 'Please select the state',
            'city_id.required' => 'Please select the city',
            'postal.required' => 'Please select the pin code',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_user['vendor_uuid'] = Str::uuid();
            $ins_user['name'] = $request->name;
            $ins_user['email'] = $request->email;
            $ins_user['phone_number'] = $request->phone_number;
            $ins_user['address'] = $request->address;
            $ins_user['pan_card'] = $request->pan_card;
            $ins_user['aadhar_number'] = $request->aadhar_number;
            $ins_user['state'] = $request->state_id;
            $ins_user['city'] = $request->city_id;
            // $ins_user['postal'] = $request->city_pin_id;
            $ins_user['password'] = Hash::make($request->password);
            if($request->hasFile('aadhaar_document')){
                $ins_user['aadhaar_document'] = Helper::uploadImage($request,'aadhaar_document');
            }
            if($request->hasFile('pan_document')){
                $ins_user['pan_document'] = Helper::uploadImage($request,'pan_document');
            }
            $ins_user['vendor_status'] = 0;
            $ins_user['created_by'] = 1;
            $ins_user['updated_by'] = 1;
            // return $ins_user;
            $vendor = Vendor::create($ins_user);
            
            $data['name'] = $request->name;
            // Mail::to($request->email)->send(new VendorCreationMail($data));
            return redirect()->back()->with('success','Account created successfully, Admin will approve shortly');
        } catch (Exception $e) {
           return redirect()->back()->withInput($request->all())->with('error','Server Error');
        }
    }

    public function forgotPasswordEmail(Request $request)
    {
        $data['title'] = 'Forgot Password';
        return view('vendor.auth.forgot-password-email', $data);
    }

    public function forgotPasswordEmailCheck(Request $request)
    {
        $request->validate([
            'email' => 'required',
        ]);
        $findUser = Vendor::where('email', $request->email);
        if($findUser->count() > 0)
        {
            try 
            {
                $token = Str::uuid();
                $ins_token['email'] = $request->email;
                $ins_token['token'] = $token;
                DB::table('vendor_password_resets')->insert($ins_token);
                $data['name'] = $findUser->first()->name;
                $data['link'] = @route('vendor.forgot-password-page',['token' => $token]);
                // Mail::to($findUser->first()->email)->send(new PasswordResetMail($data));
                return redirect()->route('vendor.forgot-password-email-page')->with('success', "Password reset link sent successfully");
            } catch (Exception $e) {
                return redirect()->route('vendor.forgot-password-email-page')->with('error', "Oops something went wrong");
            }
        }
        else
        {
            return redirect()->route('vendor.login-page')->with('error', 'User not found please register your account');
        }
    }

    public function forgotPassword(Request $request, $token)
    {
        $token = DB::table('vendor_password_resets')->where('token', $token);
        if($token->count() == 0){
            return redirect()->route('vendor.forgot-password-email-page')->with('error', "Invalid token");
        }
        $findUser = Vendor::where('email',$token->first()->email)->first();
        if(is_null($findUser)){
            return redirect()->route('vendor.forgot-password-email-page')->with('error', "Vendor not found");
        }
        $data['title'] = 'Forgot Password';
        $data['user'] = $findUser->first();
        return view('vendor.auth.forgot-password', $data);
    }

    public function updateForgotPassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required',
            'confirm_password' => 'required',
        ]);
        $findUser = Vendor::where('email', $request->email);
        if($findUser->count() > 0)
        {
            try 
            {
                $findUser->update(['password'=>Hash::make($request->confirm_password)]);
                return redirect()->route('vendor.login-page')->with('success', "Password updated successfully");
            } catch (Exception $e) {
                return redirect()->route('vendor.forgot-password-page',['token' => base64_encode($findUser->first()->id)])->with('error', "Oops something went wrong");
            }
        }else{
            return redirect()->route('vendor.login-page')->with('error', 'User not found please register your account');
        }
    }

    public function getCityList(Request $request)
    {
        $whr_city['state_id'] = $request->state_id;
        $whr_city['city_status'] = 1;
        $cities = CityMaster::where($whr_city)->get();
        $options = '<option value="">Select City</option>';
        if($cities->count() > 0){
            foreach($cities as $city){
                $options.= '<option data-city_name="'.$city->city_name.'" value="'.$city->id.'">'.$city->city_name.'</option>';
            }
        }
        return $options;
    }

    public function getPinCode(Request $request)
    {
        $pin_code_ids = [];
        $whr_city['city_id'] = $request->city_id;
        $whr_city['pin_code_status'] = 1;
        $city_pin_codes = CityPinCode::where($whr_city)->whereNotIn('id',$pin_code_ids)->get();
        $options = '<option value="">Select Pin Code</option>';
        if($city_pin_codes->count() > 0){
            foreach($city_pin_codes as $city_pin_code){
                $options.= '<option data-pin_code="'.$city_pin_code->pin_code.'" value="'.$city_pin_code->id.'">'.$city_pin_code->pin_code.'</option>';
            }
        }
        return $options;
    }
}
