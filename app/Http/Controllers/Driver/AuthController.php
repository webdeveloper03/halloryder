<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Driver;
use Mail;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Str;
use DB;
use App\Mail\DriverCreationMail;
use App\Models\CityMaster;
use App\Models\StateMaster;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Login';
        return view('driver/auth/login', $data);
    }

    public function checkLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::guard('driver')->attempt(['email' => $request->email, 'password' => $request->password])){
            if(Auth::guard('driver')->user()->driver_status == 1){
                return redirect()->route('driver.dashboard-page')->with('success', 'Welcome Back '.Auth::guard('driver')->user()->name.' !');
            }else{
                Auth::guard('driver')->logout();
                return redirect()->route('driver.login-page')->with('error', "Your account is disabled, Admin will approve shortly");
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
        return view('driver/auth/signUp',$data);
    }

    public function register(Request $request)
    {
        $rules =  [
            'name' => 'required',
            'phone_number' => [
                'required',
                'digits:10',
                'numeric',
                Rule::unique('drivers')
                ->where(function($query) use($request){
                    $query->where('phone_number', $request->phone_number);
                }),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('drivers')
                ->where(function($query) use($request){
                    $query->where('email', $request->email);
                }),
            ],
            'password' => 'required|confirmed',
            'password_confirmation' => 'required',
            'postal' => 'required',
            'address' => 'required',
            'pan_card' => 'required',
            'aadhar_number' => 'required',
        ];
        $messages = [
            'name.required' => 'Please enter the first name',
            'phone_number.required' => 'Please enter the phone number',
            'phone_number.unique' => 'This phone number already exists',
            'last_name.required' => 'Please enter the last name',
            'email.required' => 'Please enter the email address',
            'email.unique' => 'This email already exists',
            'password.required' => 'Please enter the password',
            'password.confirmed' =>'Password not matched with confirm password',
            'postal.required' => 'Please enter the postal',
            'address.required' => 'Please enter the address',
            'pan_card.required' => 'Please enter the pan number',
            'aadhar_number.required' => 'Please enter the aadhar number',
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_user['name'] = $request->name;
            $ins_user['email'] = $request->email;
            $ins_user['phone_number'] = $request->phone_number;
            $ins_user['postal'] = $request->postal;
            $ins_user['address'] = $request->address;
            $ins_user['pan_card'] = $request->pan_card;
            $ins_user['aadhar_number'] = $request->aadhar_number;
            $ins_user['password'] = Hash::make($request->password);
            if($request->hasFile('aadhaar_document')){
                $ins_user['aadhaar_document'] = Helper::uploadImage($request,'aadhaar_document');
            }
            if($request->hasFile('pan_document')){
                $ins_user['pan_document'] = Helper::uploadImage($request,'pan_document');
            }
            $ins_user['driver_status'] = 0;
            $ins_user['created_by'] = 1;
            $ins_user['updated_by'] = 1;
            Driver::create($ins_user);
            $data['name'] = $request->name;
            // Mail::to($request->email)->send(new DriverCreationMail($data));
            return redirect()->route('driver.sign-up-page')->with('success','Account created successfully, Admin will approve shortly');
        } catch (Exception $e) {
            return redirect()->back()->withInput($request)->with('error', $e->getMessage());
        }
    }

    public function forgotPasswordEmail(Request $request)
    {
        $data['title'] = 'Forgot Password';
        return view('driver.auth.forgot-password-email', $data);
    }

    public function forgotPasswordEmailCheck(Request $request)
    {
        $request->validate([
            'email' => 'required',
        ]);
        $findUser = Driver::where('email', $request->email);
        if($findUser->count() > 0)
        {
            try 
            {
                $token = Str::uuid();
                $ins_token['email'] = $request->email;
                $ins_token['token'] = $token;
                DB::table('driver_password_resets')->insert($ins_token);
                $data['name'] = $findUser->first()->name;
                $data['link'] = @route('driver.forgot-password-page',['token' => $token]);
                // Mail::to($findUser->first()->email)->send(new PasswordResetMail($data));
                return redirect()->route('driver.forgot-password-email-page')->with('success', "Password reset link sent successfully");
            } catch (Exception $e) {
                return redirect()->route('driver.forgot-password-email-page')->with('error', "Oops something went wrong");
            }
        }
        else
        {
            return redirect()->route('driver.login-page')->with('error', 'User not found please register your account');
        }
    }

    public function forgotPassword(Request $request, $token)
    {
        $token = DB::table('driver_password_resets')->where('token', $token);
        if($token->count() == 0){
            return redirect()->route('driver.forgot-password-email-page')->with('error', "Invalid token");
        }
        $findUser = Driver::where('email',$token->first()->email)->first();
        if(is_null($findUser)){
            return redirect()->route('driver.forgot-password-email-page')->with('error', "Driver not found");
        }
        $data['title'] = 'Forgot Password';
        $data['user'] = $findUser->first();
        return view('driver.auth.forgot-password', $data);
    }

    public function updateForgotPassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required',
            'confirm_password' => 'required',
        ]);
        $findUser = Driver::where('email', $request->email);
        if($findUser->count() > 0)
        {
            try 
            {
                $findUser->update(['password'=>Hash::make($request->confirm_password)]);
                return redirect()->route('driver.login-page')->with('success', "Password updated successfully");
            } catch (Exception $e) {
                return redirect()->route('driver.forgot-password-page',['token' => base64_encode($findUser->first()->id)])->with('error', "Oops something went wrong");
            }
        }else{
            return redirect()->route('driver.login-page')->with('error', 'User not found please register your account');
        }
    }

    public function getCityList(Request $request)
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

}