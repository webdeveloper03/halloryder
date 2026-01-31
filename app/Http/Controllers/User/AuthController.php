<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Mail;
use Helper;
use App\Mail\AccountCreationMail;
use App\Mail\PasswordResetMail;
use Hash;
use Illuminate\Validation\Rule;
use Validator;
use Carbon\Carbon;
use DB;
use Str;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Login Page';
        return view('user/auth/login',$data);
    }

    public function checkLogin(Request $request)
    {
        $rules =  [
            'email' => 'required|email',
            'password' => 'required',
        ];
        $messages = [
            'email.required' => 'Please enter the email address',
            'password.required' => 'Please enter the password',
        ];
        $request->validate($rules,$messages);
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password]))
        {
            $user = Auth::user();
            if(Auth::user()->user_status == 1)
            {
                return redirect()->route('user.index-page')->with('success','Welcome Back '.$user->name);
            }
            else
            {
                Auth::logout();
                return redirect()->route('user.login-page')->withInput($request->only('email'))
                    ->withErrors([
                        'email' => "You don't have the access to login this account",
                    ]);
            }
        }
        else
        {
            return redirect()->route('user.login-page')->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Invalid email or password',
                ]);
        }
    }

    public function signUp(Request $request)
    {
        $data['title'] = 'Sign Up Page';
        return view('user/auth/signUp',$data);
    }

    public function register(Request $request)
    {
        $rules =  [
            'name' => 'required',
            'phone_number' => [
                'required',
                'digits:10',
                'numeric',
                Rule::unique('users')
                ->where(function($query) use($request){
                    $query->where('phone_number', $request->phone_number);
                }),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users')
                ->where(function($query) use($request){
                    $query->where('email', $request->email);
                }),
            ],
            'password' => 'required|confirmed',
            'password_confirmation' => 'required',
        ];
        $messages = [
            'name.required' => 'Please enter the first name',
            'phone_number.required' => 'Please enter the phone number',
            'phone_number.unique' => 'This phone number already exists',
            'last_name.required' => 'Please enter the last name',
            'email.required' => 'Please enter the email address',
            'email.unique' => 'This email already exists',
            'password.required' => 'Please enter the password',
            'password.confirmed' =>'Password not matched with confirm password'
        ];
        $request->validate($rules,$messages);
        try 
        {
            $ins_user['name'] = $request->name;
            $ins_user['email'] = $request->email;
            $ins_user['phone_number'] = $request->phone_number;
            $ins_user['password'] = Hash::make($request->password);
            $ins_user['user_status'] = 1;
            $ins_user['created_by'] = 1;
            $ins_user['updated_by'] = 1;
            User::create($ins_user);
            $data['name'] = $request->name;
            // Mail::to($request->email)->send(new AccountCreationMail($data));
            return redirect()->route('user.login-page')->with('success','Account created successfully');
        } catch (Exception $e) {
            return redirect()->back()->withInput($request)->with('error', $e->getMessage());
        }
    }

    public function forgotPasswordEmail(Request $request)
    {
        $data['title'] = 'Forgot Password';
        return view('user/auth/forgot-password-email', $data);
    }

    public function forgotPasswordEmailCheck(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
        ]);
        $findUser = User::where('email', $request->email);
        if($findUser->count() > 0)
        {
            try 
            {
                $token = Str::uuid();
                $ins_token['email'] = $request->email;
                $ins_token['token'] = $token;
                DB::table('password_resets')->insert($ins_token);
                $data['name'] = $findUser->first()->name;
                $data['link'] = @route('user.forgot-password-page',['token' => $token]);
                // Mail::to($findUser->first()->email)->send(new PasswordResetMail($data));
                return redirect()->route('user.forgot-password-email-page')->with('success', "Password reset link sent successfully");
            } catch (Exception $e) {
                return redirect()->route('user.forgot-password-email-page')->with('error', "Oops something went wrong");
            }
        }else{
            return redirect()->route('user.login-page')->with('error', 'User not found please register your account');
        }
    }

    public function forgotPassword(Request $request, $token)
    {
        $token = DB::table('password_resets')->where('token', $token);
        if($token->count() == 0){
            return redirect()->route('user.forgot-password-email-page')->with('error', "Invalid token");
        }
        $findUser = User::where('email',$token->first()->email)->first();
        if(is_null($findUser)){
            return redirect()->route('user.forgot-password-email-page')->with('error', "User not found");
        }
        $data['title'] = 'Forgot Password';
        $data['user'] = $findUser;
        return view('user/auth/forgot-password', $data);
    }

    public function updateForgotPassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required',
            'confirm_password' => 'required',
        ]);
        $findUser = User::where('email', $request->email);
        if($findUser->count() > 0){
            try {
                $findUser->update(['password'=>Hash::make($request->confirm_password)]);
                return redirect()->route('user.login-page')->with('success', "Password updated successfully");
            } catch (Exception $e) {
                return redirect()->route('user.forgot-password-page',['token' => base64_encode($findUser->first()->id)])->with('error', "Oops something went wrong");
            }
        }else{
            return redirect()->route('user.login-page')->with('error', 'User not found please register your account');
        }
    }
}
