<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]|null  ...$guards
     * @return mixed
     */
    public function handle($request, Closure $next, ...$guards)
    {
        // $guards = empty($guards) ? [null] : $guards;

        // foreach ($guards as $guard) {
        //     if (Auth::guard($guard)->check()) {
        //         return redirect(RouteServiceProvider::HOME);
        //     }
        // }

        $route = Route::getRoutes()->match($request);
        if(str_contains($route->uri, 'admin')){
            if(Auth::guard('admin')->check()){
                return redirect(route('admin.dashboard-page'));
            }
        }elseif(str_contains($route->uri, 'user')){
            if(Auth::guard('web')->check()){
                return redirect(route('user.dashboard-page'));
            }
        }elseif(str_contains($route->uri, 'driver')){
            if(Auth::guard('driver')->check()){
                return redirect(route('driver.dashboard-page'));
            }
        }

        return $next($request);
    }
}
