<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\Admin;
use Mail;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index(Request $request)
    {
        $data['title'] = 'Login';
        return view('admin/auth/login', $data);
    }

    public function checkLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])){
            if(Auth::guard('admin')->user()->admin_status == 1){
                return redirect()->route('admin.dashboard-page')->with('success', 'Logged in successfully');
            }else{
                Auth::guard('admin')->logout();
                return redirect()->route('admin.login-page')->with('success', "Your account is disabled");
            }
        }else{
            return redirect()->back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'email' => 'Invalid email or password',
                ]);
        }
    }

    public function forgotPasswordEmail(Request $request)
    {
        $data['title'] = 'Forgot Password';
        return view('admin.auth.forgot-password-email', $data);
    }

    public function forgotPasswordEmailCheck(Request $request)
    {
        $request->validate([
            'email' => 'required',
        ]);
        $findUser = Admin::where('email', $request->email);
        if($findUser->count() > 0){
            try {
                $data['name'] = $findUser->first()->name;
                $data['link'] = @route('admin.forgot-password-page',['token' => base64_encode($findUser->first()->id)]);
                // Mail::to($findUser->first()->email)->send(new PasswordResetMail($data));
                return redirect()->route('admin.forgot-password-email-page')->with('success', "Password reset link sent successfully");
            } catch (Exception $e) {
                return redirect()->route('admin.forgot-password-email-page')->with('error', "Oops something went wrong");
            }
        }else{
            return redirect()->route('admin.login-page')->with('error', 'User not found please register your account');
        }
    }

    public function forgotPassword(Request $request, $token)
    {
        $userId = base64_decode($token);
        $findUser = Admin::where('id', $userId);
        if($findUser->count() == 0){
            return redirect()->route('admin.forgot-password-email-page')->with('error', "Invalid token");
        }
        $data['title'] = 'Forgot Password';
        $data['user'] = $findUser->first();
        return view('admin.auth.forgot-password', $data);
    }

    public function updateForgotPassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required',
            'confirm_password' => 'required',
        ]);
        $findUser = Admin::where('email', $request->email);
        if($findUser->count() > 0){
            try {
                $findUser->update(['password'=>Hash::make($request->confirm_password)]);
                return redirect()->route('admin.login-page')->with('success', "Password updated successfully");
            } catch (Exception $e) {
                return redirect()->route('admin.forgot-password-page',['token' => base64_encode($findUser->first()->id)])->with('error', "Oops something went wrong");
            }
        }else{
            return redirect()->route('admin.login-page')->with('error', 'User not found please register your account');
        }
    }
}