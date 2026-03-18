<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Website\CheckoutController;
use App\Http\Controllers\User\RideController;
use App\Http\Controllers\Vendor\WalletController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [WebsiteController::class, 'index'])->name('website.index-page');
Route::get('/about-us', [WebsiteController::class, 'aboutUs'])->name('website.about-us-page');
Route::get('/contact-us', [WebsiteController::class, 'contactUs'])->name('website.contact-us-page');
Route::post('/send-contact-request', [WebsiteController::class, 'sendContactRequest'])->name('website.send-contact-request');
Route::get('/blogs', [WebsiteController::class, 'blogs'])->name('website.blogs-page');
Route::get('/blogs/category/{slug}', [WebsiteController::class, 'blogCategory'])->name('website.blog-category-page');
Route::get('/blog/{slug}', [WebsiteController::class, 'blogDetails'])->name('website.blog-details-page');
Route::get('/booking-fare', [WebsiteController::class, 'bookingFare'])->name('website.booking-fare-page');

Route::any('/booking-vehicle', [CheckoutController::class, 'bookingVehicle'])->name('website.booking-vehicle-page');
Route::any('/booking', [CheckoutController::class, 'booking'])->name('website.booking-page');
Route::post('/booking-payment', [CheckoutController::class, 'bookingPayment'])->name('website.booking-payment-page');
Route::post('/get-booking-city', [CheckoutController::class, 'bookingCity'])->name('website.booking-get-booking-city');
Route::post('/check-price-exists', [CheckoutController::class, 'checkPriceExists'])->name('website.check-price-exists');
Route::post('/get-booking-driver-info', [CheckoutController::class, 'bookingDriverInfo'])->name('website.get-booking-driver-info');
Route::post('/ride-payment', [CheckoutController::class, 'ridePayment'])->name('website.ride-payment-page');
Route::get('/refund-policy', [WebsiteController::class, 'refundPolicy'])->name('website.refund-policy-page');
Route::get('/privacy-policy', [WebsiteController::class, 'privacyPolicy'])->name('website.privacy-policy-page');
Route::get('/terms-and-conditions', [WebsiteController::class, 'termsConditions'])->name('website.terms-conditions-page');

Route::any('/cash-free-payment-response', [RideController::class, 'cashFreePaymentResponse'])->name('website.cash-free-payment-response-page');
Route::any('/cash-free-vendor-response', [WalletController::class, 'cashFreeVendorResponse'])->name('website.cash-free-vendor-response-page');
