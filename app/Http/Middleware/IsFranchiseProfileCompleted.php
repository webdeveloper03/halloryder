<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

class IsFranchiseProfileCompleted
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('franchise')->check()) {
            if(is_null(Auth::guard('franchise')->user()->account_name) 
                || is_null(Auth::guard('franchise')->user()->account_number) 
                || is_null(Auth::guard('franchise')->user()->account_ifsc) 
                || is_null(Auth::guard('franchise')->user()->account_bank) 
                || is_null(Auth::guard('franchise')->user()->account_branch) 
                || is_null(Auth::guard('franchise')->user()->account_upi) 
                || is_null(Auth::guard('franchise')->user()->pan_card)
                || is_null(Auth::guard('franchise')->user()->aadhar_number)){
                return redirect(route('franchise.profile-page'))->with('error','Please complete your profile information');
            }
            return $next($request);
        }else{
            if ($request->ajax() || $request->wantsJson()) {
                return response('Unauthorized.', 401);
            }else{
                return redirect(route('franchise.login-page'))->with('error','Please login into your account');
            }
        }
    }
}