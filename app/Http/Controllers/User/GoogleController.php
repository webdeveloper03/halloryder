<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try 
        {
            $user = Socialite::driver('google')->user();
            $finduser = User::where('social_media_id', $user->id)->orWhere('email',$user->email)->first();
            if($finduser)
            {
                Auth::login($finduser);
                return redirect()->route('user.index-page');
            }
            else
            {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                    'is_social_login'=> 1,
                    'social_media_type'=> 1,
                    'user_status'=> 1,
                    'created_by'=> 1,
                    'updated_by'=> 1,
                    'social_media_id'=> $user->id,
                    'password' => encrypt('123456dummy')
                ]);
                Auth::login($newUser);
                return redirect()->route('user.index-page')->with('success','Logged in successfully');
            }
        } catch (Exception $e) {
            return redirect()->route('user.sign-up-page')->with('error',$e->getMessage());
        }
    }
}