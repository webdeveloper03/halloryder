<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Driver\AuthController;
use App\Http\Controllers\Driver\DriverController;
use App\Http\Controllers\Driver\RouteAndCarController;
use App\Http\Controllers\Driver\RideController;
use App\Http\Controllers\Driver\ReviewsController;
use App\Http\Controllers\Driver\RideRequestController;
use App\Http\Controllers\Driver\PayoutsController;

/*
|--------------------------------------------------------------------------
| Driver Routes
|--------------------------------------------------------------------------
|
| Here is where you can register driver routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "driver" middleware group. Now create something great!
|
*/

Route::get('/login', [AuthController::class, 'index'])->name('login-page')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register-page')->middleware('guest');
Route::get('/sign-up', [AuthController::class, 'signUp'])->name('sign-up-page')->middleware('guest');
Route::post('/get-sign-up-city', [AuthController::class, 'getCityList'])->name('get-sign-up-city');
Route::post('/get-sign-up-pin-code', [AuthController::class, 'getPinCode'])->name('get-sign-up-pin-code');
Route::post('/login', [AuthController::class, 'checkLogin'])->name('authenticate-login')->middleware('guest');
Route::get('/forgot-password-email', [AuthController::class, 'forgotPasswordEmail'])->name('forgot-password-email-page')->middleware('guest');
Route::post('/forgot-password-email-check', [AuthController::class, 'forgotPasswordEmailCheck'])->name('forgot-password-email-check')->middleware('guest');
Route::get('/forgot-password/{token}', [AuthController::class, 'forgotPassword'])->name('forgot-password-page')->middleware('guest');
Route::post('/forgot-password/update', [AuthController::class, 'updateForgotPassword'])->name('update-forgot-password')->middleware('guest');

Route::group(['middleware' => ['is_driver']], function () {

    Route::get('/', [DriverController::class, 'index'])->name('index-page');
    Route::get('/dashboard', [DriverController::class, 'index'])->name('dashboard-page');
    Route::get('profile',[DriverController::class, 'profile'])->name('profile-page');
    Route::post('profile',[DriverController::class, 'updateProfile'])->name('update-profile');
    Route::get('change-password',[DriverController::class, 'changePassword'])->name('change-password-page');
    Route::post('password-update',[DriverController::class, 'updatePassword'])->name('update-password');
    Route::post('check-old-password',[DriverController::class, 'checkOldPassword'])->name('check-old-password');
    Route::get('logout',[DriverController::class, 'logout'])->name('logout');
    Route::post('/get-dashboard-rides',[DriverController::class, 'get_dashboard_rides'])->name('get-dashboard-rides');
    
    Route::group(['middleware' => ['is_driver_profile_completed']], function () {

            Route::prefix('ride-requests')->group(function () {
        
                Route::get('/', [RideRequestController::class, 'index'])->name('ride-requests-index-page');
                Route::get('/accept-rides/{ride_id}',[RideRequestController::class, 'acceptRide'])->name('accept-rides-page');
        
            });
        
            Route::prefix('route-and-cars')->group(function () {
        
                Route::get('/', [RouteAndCarController::class, 'index'])->name('my-route-and-cars-index-page');
                Route::get('/online-status/{status}', [RouteAndCarController::class, 'onlineStatus'])->name('my-route-and-cars-online-status-page');
                Route::post('/ajax-my-route-and-cars-city',[RouteAndCarController::class, 'get_city'])->name('ajax-get-my-route-and-cars-city');
                Route::post('/ajax-my-route-get-cars',[RouteAndCarController::class, 'get_cars'])->name('ajax-my-route-get-cars');
                Route::post('/update', [RouteAndCarController::class, 'update'])->name('my-route-and-cars-update-page');
                
            });
        
            Route::prefix('rides')->group(function () {
                
                Route::post('cancel-bookings/{id}',[RideController::class, 'cancelBookings'])->name('cancel-bookings-page');
                Route::get('/completed-rides',[RideController::class, 'completed_rides'])->name('completed-rides-page');
                Route::get('/completed-rides/view/{id}',[RideController::class, 'view_completed_rides'])->name('view-completed-rides-page');
                Route::post('/get-completed-rides',[RideController::class, 'get_completed_rides'])->name('get-completed-rides');
        
                Route::get('/cod-bookings',[RideController::class, 'cod_rides'])->name('cod-rides-page');
                Route::get('/cod-bookings/view/{id}',[RideController::class, 'view_cod_rides'])->name('view-cod-rides-page');
                Route::post('/get-cod-bookings',[RideController::class, 'get_cod_rides'])->name('get-cod-rides');
        
                Route::get('/cancelled-rides',[RideController::class, 'cancelled_rides'])->name('cancelled-rides-page');
                Route::get('/cancelled-rides/view/{id}',[RideController::class, 'view_cancelled_rides'])->name('view-cancelled-rides-page');
                Route::post('/get-cancelled-rides',[RideController::class, 'get_cancelled_rides'])->name('get-cancelled-rides');
                
                Route::get('/active-rides',[RideController::class, 'active_rides'])->name('active-rides-page');
                Route::get('/active-rides/view/{id}',[RideController::class, 'view_active_rides'])->name('view-active-rides-page');
                Route::post('/update-active-ride/{id}',[RideController::class, 'update_ride_active'])->name('update-active-ride');
                Route::post('/get-active-rides',[RideController::class, 'get_active_rides'])->name('get-active-rides');
        
                Route::get('/cod-bookings',[RideController::class, 'cod_rides'])->name('cod-rides-page');
                Route::get('/cod-bookings/view/{id}',[RideController::class, 'view_cod_rides'])->name('view-cod-rides-page');
                Route::post('/get-cod-bookings',[RideController::class, 'get_cod_rides'])->name('get-cod-rides');
                
                Route::get('/active-bookings',[RideController::class, 'active_rides'])->name('active-rides-page');
                Route::get('/active-bookings/start-tripe/{id}',[RideController::class, 'start_active_rides'])->name('start-active-rides-page');
                Route::get('/active-bookings/end-tripe/{id}',[RideController::class, 'end_active_rides'])->name('end-active-rides-page');
                Route::get('/active-bookings/view/{id}',[RideController::class, 'view_active_rides'])->name('view-active-rides-page');
                Route::post('/active-bookings/get-payment',[RideController::class, 'get_payment'])->name('active-rides-get-payment-page');
                
                Route::post('/active-bookings/update-payment/{id}',[RideController::class, 'update_payment'])->name('active-rides-update-payment-page');
                Route::post('/update-active-booking/{id}',[RideController::class, 'update_ride_active'])->name('update-active-ride');
        
                Route::get('/view/{id}',[RideController::class, 'view_rides'])->name('view-rides-page');
            });
            
            // Ride Prices

            Route::prefix('ride-fare')->group(function () {

                Route::get('/',[RideController::class, 'get_ride_fares'])->name('ride-prices-index-page');
                Route::post('/get-ride-fare',[RideController::class, 'get_ride_prices'])->name('get-ride-prices-page');

            });
        
            Route::prefix('ride-reviews')->group(function () {
                Route::get('/',[ReviewsController::class, 'index'])->name('ride-reviews-page');
                Route::get('/view/{id}',[ReviewsController::class, 'view'])->name('view-ride-reviews-page');
                Route::post('/get-ride-reviews',[ReviewsController::class, 'get_review_rides'])->name('get-ride-reviews');
            });
        
            Route::prefix('payouts')->group(function () {
                Route::get('/',[PayoutsController::class, 'index'])->name('payouts-index-page');
                Route::post('/get-driver-payouts',[PayoutsController::class, 'get_driver_payouts'])->name('get-driver-payouts-page');
            });
    });
    
});
