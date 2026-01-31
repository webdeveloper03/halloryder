<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Franchise\AuthController;
use App\Http\Controllers\Franchise\FranchiseController;
use App\Http\Controllers\Franchise\DriversController;
use App\Http\Controllers\Franchise\RidesController;
use App\Http\Controllers\Franchise\PayoutsController;
use App\Http\Controllers\Franchise\DiverLocationController;

/*
|--------------------------------------------------------------------------
| Franchise Routes
|--------------------------------------------------------------------------
|
| Here is where you can register franchise routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "franchise" middleware group. Now create something great!
|
*/

Route::get('/login', [AuthController::class, 'index'])->name('login-page')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register-page')->middleware('guest');
Route::get('/sign-up', [AuthController::class, 'signUp'])->name('sign-up-page')->middleware('guest');
Route::post('/get-sign-up-city', [AuthController::class, 'getCityList'])->name('get-sign-up-city');
Route::post('/get-franchise-city', [AuthController::class, 'getFranchiseCity'])->name('get-franchise-city');
Route::post('/get-sign-up-pin-code', [AuthController::class, 'getPinCode'])->name('get-sign-up-pin-code');
Route::post('/get-franchise-price', [AuthController::class, 'getFranchisePrice'])->name('get-franchise-price');
Route::post('/login', [AuthController::class, 'checkLogin'])->name('authenticate-login')->middleware('guest');
Route::get('/forgot-password-email', [AuthController::class, 'forgotPasswordEmail'])->name('forgot-password-email-page')->middleware('guest');
Route::post('/forgot-password-email-check', [AuthController::class, 'forgotPasswordEmailCheck'])->name('forgot-password-email-check')->middleware('guest');
Route::get('/forgot-password/{token}', [AuthController::class, 'forgotPassword'])->name('forgot-password-page')->middleware('guest');
Route::post('/forgot-password/update', [AuthController::class, 'updateForgotPassword'])->name('update-forgot-password')->middleware('guest');

Route::group(['middleware' => ['is_franchise']], function () {

    Route::get('/', [FranchiseController::class, 'index'])->name('index-page');
    Route::get('/dashboard', [FranchiseController::class, 'index'])->name('dashboard-page');
    Route::get('profile',[FranchiseController::class, 'profile'])->name('profile-page');
    Route::post('profile',[FranchiseController::class, 'updateProfile'])->name('update-profile');
    Route::get('change-password',[FranchiseController::class, 'changePassword'])->name('change-password-page');
    Route::post('password-update',[FranchiseController::class, 'updatePassword'])->name('update-password');
    Route::post('check-old-password',[FranchiseController::class, 'checkOldPassword'])->name('check-old-password');
    Route::post('/get-latest-rides',[FranchiseController::class, 'get_latest_bookings'])->name('get-latest-rides');
    Route::get('logout',[FranchiseController::class, 'logout'])->name('logout');

    Route::group(['middleware' => ['is_franchise_profile_completed']], function () {
        
        // Drivers

        Route::prefix('drivers')->group(function () {

            Route::get('/',[DriversController::class, 'index'])->name('drivers-index-page');
            Route::post('/get-drivers',[DriversController::class, 'get_drivers'])->name('get-drivers-page');
            Route::get('/create',[DriversController::class, 'create'])->name('create-drivers-page');
            Route::post('/store',[DriversController::class, 'store'])->name('store-drivers-page');
            Route::get('/edit/{id}',[DriversController::class, 'edit'])->name('edit-drivers-page');
            Route::get('/view/{id}',[DriversController::class, 'view'])->name('view-drivers-page');
            Route::post('/get-driver-rides/{id}',[DriversController::class, 'get_driver_rides'])->name('get-driver-rides-page');
            Route::post('/update/{id}',[DriversController::class, 'update'])->name('update-drivers-page');
            Route::get('/delete/{id}',[DriversController::class, 'delete'])->name('delete-drivers-page');
            Route::get('/status/{id}/{status}',[DriversController::class, 'status'])->name('drivers-status-page');

        });

        Route::prefix('bookings')->group(function () {
            
            Route::get('/',[RidesController::class, 'index'])->name('bookings-index-page');
            Route::get('/view/{id}',[RidesController::class, 'view_bookings'])->name('view-bookings-page');
            Route::post('/get-active-bookings',[RidesController::class, 'get_active_bookings'])->name('get-active-bookings');
        });
        
        // Ride Prices

        Route::prefix('ride-fare')->group(function () {

            Route::get('/',[RidesController::class, 'get_ride_fares'])->name('ride-prices-index-page');
            Route::post('/get-ride-fare',[RidesController::class, 'get_ride_prices'])->name('get-ride-prices-page');

        });
    
        Route::prefix('payouts')->group(function () {
            Route::get('/',[PayoutsController::class, 'index'])->name('payouts-index-page');
            Route::post('/get-franchise-payouts',[PayoutsController::class, 'get_franchise_payouts'])->name('get-franchise-payouts-page');
        });

        // Driver Locations
    
        Route::prefix('driver-locations')->group(function () {
            
            Route::get('/', [DiverLocationController::class, 'index'])->name('driver-locations-index-page');
            Route::get('/get-driver-locations', [DiverLocationController::class, 'getDriverLocations'])->name('get-driver-locations-page');

        });
   });
    
});
