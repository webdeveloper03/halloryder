<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\RideController;
use App\Http\Controllers\User\GoogleController;

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
|
| Here is where you can register user routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "user" middleware group. Now create something great!
|
*/

Route::get('/login', [AuthController::class, 'index'])->name('login-page')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register-page')->middleware('guest');
Route::get('/sign-up', [AuthController::class, 'signUp'])->name('sign-up-page')->middleware('guest');
Route::post('/login', [AuthController::class, 'checkLogin'])->name('authenticate-login')->middleware('guest');
Route::get('/forgot-password-email', [AuthController::class, 'forgotPasswordEmail'])->name('forgot-password-email-page')->middleware('guest');
Route::post('/forgot-password-email-check', [AuthController::class, 'forgotPasswordEmailCheck'])->name('forgot-password-email-check')->middleware('guest');
Route::get('/forgot-password/{token}', [AuthController::class, 'forgotPassword'])->name('forgot-password-page')->middleware('guest');
Route::post('/forgot-password/update', [AuthController::class, 'updateForgotPassword'])->name('update-forgot-password')->middleware('guest');

// Google Login

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google-sign-in-page');
Route::get('auth/google/feedback', [GoogleController::class, 'handleGoogleCallback'])->name('google-sign-in-callback');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google-sign-in-callback');

Route::group(['middleware' => ['is_user']], function () {

    Route::get('/', [UserController::class, 'index'])->name('index-page');
    Route::get('/dashboard', [UserController::class, 'index'])->name('dashboard-page');

    Route::get('profile',[UserController::class, 'profile'])->name('profile-page');
    Route::post('profile',[UserController::class, 'updateProfile'])->name('update-profile');
    Route::post('profile-get-city',[UserController::class, 'get_city'])->name('profile-get-city');
    
    Route::get('change-password',[UserController::class, 'changePassword'])->name('change-password-page');
    Route::post('password-update',[UserController::class, 'updatePassword'])->name('update-password');
    Route::post('check-old-password',[UserController::class, 'checkOldPassword'])->name('check-old-password');
    Route::get('logout',[UserController::class, 'logout'])->name('logout');

    Route::get('/booking-history', [RideController::class, 'booking_history'])->name('booking-history-page');
    Route::get('/booking-history/view/{booking_id}', [RideController::class, 'booking_view'])->name('booking-view-page');
    Route::post('/booking-history/review', [RideController::class, 'booking_review'])->name('booking-review-page');
    Route::post('/cancel-booking', [RideController::class, 'cancelBooking'])->name('cancel-booking-page');
    Route::post('/booking-history/ajax-review', [RideController::class, 'booking_ajax_review'])->name('booking-ajax-review-page');
    Route::get('/booking-history/invoice/{booking_id}', [RideController::class, 'booking_invoice'])->name('booking-invoice-page');
    Route::post('/ride/extra-time-payment', [RideController::class, 'rideExtraTimePayment'])->name('ride-extra-time-payment-page');
    Route::post('/booking-payment', [RideController::class, 'bookingPayment'])->name('booking-payment-page');
    Route::get('/cash-free-payment/{ride_id}/{payment_id}', [RideController::class, 'cashFreePayment'])->name('cash-free-payment-page');

});
