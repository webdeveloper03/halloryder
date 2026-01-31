<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Vendor\AuthController;
use App\Http\Controllers\Vendor\VendorController;
use App\Http\Controllers\Vendor\ApiController;
use App\Http\Controllers\Vendor\WalletController;
use App\Http\Controllers\Vendor\RidesController;

/*
|--------------------------------------------------------------------------
| Vendor Routes
|--------------------------------------------------------------------------
|
| Here is where you can register vendor routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "vendor" middleware group. Now create something great!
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

Route::group(['middleware' => ['is_vendor']], function () {

    Route::get('/', [VendorController::class, 'index'])->name('index-page');
    Route::get('/dashboard', [VendorController::class, 'index'])->name('dashboard-page');
    Route::get('profile',[VendorController::class, 'profile'])->name('profile-page');
    Route::post('profile',[VendorController::class, 'updateProfile'])->name('update-profile');
    Route::get('change-password',[VendorController::class, 'changePassword'])->name('change-password-page');
    Route::post('password-update',[VendorController::class, 'updatePassword'])->name('update-password');
    Route::post('check-old-password',[VendorController::class, 'checkOldPassword'])->name('check-old-password');
    Route::post('/get-latest-rides',[VendorController::class, 'get_latest_bookings'])->name('get-latest-rides');
    Route::get('logout',[VendorController::class, 'logout'])->name('logout');

    Route::group(['middleware' => ['is_vendor_profile_completed']], function () {

        Route::prefix('api-settings')->group(function () {
            Route::get('/',[ApiController::class, 'index'])->name('api-settings-index-page');
        });

        Route::prefix('wallet')->group(function () {
            Route::get('/',[WalletController::class, 'index'])->name('wallet-index-page');
            Route::post('/add-wallet-balance',[WalletController::class, 'add_wallet_balance'])->name('add-wallet-balance-page');
        });

        Route::prefix('bookings')->group(function () {
            Route::get('/',[RidesController::class, 'index'])->name('bookings-index-page');
            Route::get('/view/{id}',[RidesController::class, 'view_bookings'])->name('view-bookings-page');
            Route::post('/get-active-bookings',[RidesController::class, 'get_active_bookings'])->name('get-active-bookings');
        });
    
   });
    
});
