<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use App\Models\Vendor;

class CheckBearerToken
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
        $token = $request->bearerToken();
        $vendor_api_key = Vendor::where('vendor_api_key', $token)->first();
        if(is_null($vendor_api_key)) {
            return response()->json(['status'=>'failed','message'=>'Invalid vendor key, Please pass the valid key in bearer authorization'],401);
        }
        if (!$token || $token !== $vendor_api_key->vendor_api_key) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        return $next($request);
    }
}