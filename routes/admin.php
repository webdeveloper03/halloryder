<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DriversController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\CarTypesController;
use App\Http\Controllers\Admin\CarsController;
use App\Http\Controllers\Admin\RidePriceController;
use App\Http\Controllers\Admin\RidesController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BlogCategoryController;
use App\Http\Controllers\Admin\ContactRequestsController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\AdminsController;
use App\Http\Controllers\Admin\RidePriceImportController;
use App\Http\Controllers\Admin\ReviewsController;
use App\Http\Controllers\Admin\DiverLocationController;
use App\Http\Controllers\Admin\CityPinCodeController;
use App\Http\Controllers\Admin\FranchiseController;
use App\Http\Controllers\Admin\FranchisePriceController;
use App\Http\Controllers\Admin\VendorsController;
use App\Http\Controllers\Admin\DriverPayoutsController;
use App\Http\Controllers\Admin\FranchisePayoutsController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/

Route::get('/login', [AuthController::class, 'index'])->name('login-page')->middleware('guest');
Route::post('/login', [AuthController::class, 'checkLogin'])->name('authenticate-login')->middleware('guest');
Route::get('/forgot-password-email', [AuthController::class, 'forgotPasswordEmail'])->name('forgot-password-email-page')->middleware('guest');
Route::post('/forgot-password-email-check', [AuthController::class, 'forgotPasswordEmailCheck'])->name('forgot-password-email-check')->middleware('guest');
Route::get('/forgot-password/{token}', [AuthController::class, 'forgotPassword'])->name('forgot-password-page')->middleware('guest');
Route::post('/forgot-password/update', [AuthController::class, 'updateForgotPassword'])->name('update-forgot-password')->middleware('guest');

Route::group(['middleware' => ['is_admin']], function () {

    Route::get('/', [AdminController::class, 'index'])->name('index-page');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard-page');
    Route::get('profile',[AdminController::class, 'profile'])->name('profile-page');
    Route::post('profile',[AdminController::class, 'updateProfile'])->name('update-profile');
    Route::get('change-password',[AdminController::class, 'changePassword'])->name('change-password-page');
    Route::post('password-update',[AdminController::class, 'updatePassword'])->name('update-password');
    Route::post('check-old-password',[AdminController::class, 'checkOldPassword'])->name('check-old-password');
    Route::get('logout',[AdminController::class, 'logout'])->name('logout');
    Route::post('/get-dashboard-rides',[AdminController::class, 'get_dashboard_rides'])->name('get-dashboard-rides');
    Route::get('/round-trip-price-migration',[AdminController::class, 'round_trip_price_migration'])->name('round-trip-price-migration');

    // Settings

    Route::prefix('settings')->group(function () {
        Route::get('settings',[AdminController::class, 'settings'])->name('settings-page');
        Route::post('update-settings',[AdminController::class, 'updateSettings'])->name('update-settings-page');
    });

    // Admins

    Route::prefix('admins')->group(function () {

        Route::get('/',[AdminsController::class, 'index'])->name('admins-index-page');
        Route::post('/get-admins',[AdminsController::class, 'get_admins'])->name('get-admins-page');
        Route::get('/create',[AdminsController::class, 'create'])->name('create-admins-page');
        Route::post('/store',[AdminsController::class, 'store'])->name('store-admins-page');
        Route::get('/edit/{id}',[AdminsController::class, 'edit'])->name('edit-admins-page');
        Route::post('/update/{id}',[AdminsController::class, 'update'])->name('update-admins-page');
        Route::get('/delete/{id}',[AdminsController::class, 'delete'])->name('delete-admins-page');
        Route::get('/status/{id}/{status}',[AdminsController::class, 'status'])->name('admins-status-page');

    });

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

    // Users

    Route::prefix('users')->group(function () {

        Route::get('/',[UsersController::class, 'index'])->name('users-index-page');
        Route::post('/get-users',[UsersController::class, 'get_users'])->name('get-users-page');
        Route::post('users-get-city',[UsersController::class, 'get_city'])->name('users-get-city');
        Route::get('/create',[UsersController::class, 'create'])->name('create-users-page');
        Route::post('/store',[UsersController::class, 'store'])->name('store-users-page');
        Route::get('/edit/{id}',[UsersController::class, 'edit'])->name('edit-users-page');
        Route::get('/view/{id}',[UsersController::class, 'view'])->name('view-users-page');
        Route::post('/get-user-rides/{id}',[UsersController::class, 'get_user_rides'])->name('get-user-rides-page');
        Route::post('/update/{id}',[UsersController::class, 'update'])->name('update-users-page');
        Route::get('/delete/{id}',[UsersController::class, 'delete'])->name('delete-users-page');
        Route::get('/status/{id}/{status}',[UsersController::class, 'status'])->name('users-status-page');

    });

    // Car Types
    
    Route::prefix('vehicle-types')->group(function () {

        Route::get('/',[CarTypesController::class, 'index'])->name('vehicle-types-index-page');
        Route::post('/get-vehicle-types',[CarTypesController::class, 'get_car_type'])->name('get-vehicle-types-page');
        Route::get('/create',[CarTypesController::class, 'create'])->name('create-vehicle-types-page');
        Route::post('/store',[CarTypesController::class, 'store'])->name('store-vehicle-types-page');
        Route::get('/edit/{id}',[CarTypesController::class, 'edit'])->name('edit-vehicle-types-page');
        Route::post('/update/{id}',[CarTypesController::class, 'update'])->name('update-vehicle-types-page');
        Route::get('/delete/{id}',[CarTypesController::class, 'delete'])->name('delete-vehicle-types-page');
        Route::get('/status/{id}/{status}',[CarTypesController::class, 'status'])->name('vehicle-types-status-page');

    });

    // Cars

    Route::prefix('vehicles')->group(function () {

        Route::get('/',[CarsController::class, 'index'])->name('vehicles-index-page');
        Route::post('/get-vehicles',[CarsController::class, 'get_vehicles'])->name('get-vehicles-page');
        Route::get('/create',[CarsController::class, 'create'])->name('create-vehicles-page');
        Route::post('/store',[CarsController::class, 'store'])->name('store-vehicles-page');
        Route::get('/edit/{id}',[CarsController::class, 'edit'])->name('edit-vehicles-page');
        Route::post('/update/{id}',[CarsController::class, 'update'])->name('update-vehicles-page');
        Route::get('/delete/{id}',[CarsController::class, 'delete'])->name('delete-vehicles-page');
        Route::get('/status/{id}/{status}',[CarsController::class, 'status'])->name('vehicles-status-page');

    });

    // Ride Prices

    Route::prefix('ride-prices')->group(function () {

        Route::get('/',[RidePriceController::class, 'index'])->name('ride-prices-index-page');
        Route::post('/get-ride-prices',[RidePriceController::class, 'get_ride_prices'])->name('get-ride-prices-page');
        Route::post('/ajax-ride-prices-city',[RidePriceController::class, 'get_ride_city'])->name('ajax-get-ride-price-city');
        Route::post('/ajax-ride-prices-cars',[RidePriceController::class, 'get_ride_cars'])->name('ajax-get-ride-price-cars');
        Route::get('/create',[RidePriceController::class, 'create'])->name('create-ride-prices-page');
        Route::post('/store',[RidePriceController::class, 'store'])->name('store-ride-prices-page');
        Route::get('/edit/{id}',[RidePriceController::class, 'edit'])->name('edit-ride-prices-page');
        Route::post('/update/{id}',[RidePriceController::class, 'update'])->name('update-ride-prices-page');
        Route::get('/delete/{id}',[RidePriceController::class, 'delete'])->name('delete-ride-prices-page');
        Route::get('/status/{id}/{status}',[RidePriceController::class, 'status'])->name('ride-prices-status-page');

        Route::get('/import-page',[RidePriceImportController::class, 'index'])->name('ride-prices-import-page');
        Route::post('/store-import-prices',[RidePriceImportController::class, 'store'])->name('store-import-prices-page');

    });

    // Masters

    Route::prefix('masters')->group(function () {

        Route::prefix('states')->group(function () {
            Route::get('/',[StateController::class, 'index'])->name('states-index-page');
            Route::post('/get-states',[StateController::class, 'get_states'])->name('get-states-page');
            Route::get('/create',[StateController::class, 'create'])->name('create-states-page');
            Route::post('/store',[StateController::class, 'store'])->name('store-states-page');
            Route::get('/edit/{id}',[StateController::class, 'edit'])->name('edit-states-page');
            Route::post('/update/{id}',[StateController::class, 'update'])->name('update-states-page');
            Route::get('/delete/{id}',[StateController::class, 'delete'])->name('delete-states-page');
            Route::get('/status/{id}/{status}',[StateController::class, 'status'])->name('states-status-page');
        });

        Route::prefix('cities')->group(function () {
            Route::get('/',[CityController::class, 'index'])->name('cities-index-page');
            Route::post('/get-cities',[CityController::class, 'get_cities'])->name('get-cities-page');
            Route::get('/create',[CityController::class, 'create'])->name('create-cities-page');
            Route::post('/store',[CityController::class, 'store'])->name('store-cities-page');
            Route::get('/edit/{id}',[CityController::class, 'edit'])->name('edit-cities-page');
            Route::post('/update/{id}',[CityController::class, 'update'])->name('update-cities-page');
            Route::get('/delete/{id}',[CityController::class, 'delete'])->name('delete-cities-page');
            Route::get('/status/{id}/{status}',[CityController::class, 'status'])->name('cities-status-page');
        });

    });

    // Bookings

    Route::prefix('bookings')->group(function () {
        Route::get('/',[RidesController::class, 'index'])->name('rides-page');
        Route::post('/get-rides',[RidesController::class, 'get_rides'])->name('get-rides');
        Route::get('/view/{id}',[RidesController::class, 'view'])->name('view-rides-page');
        Route::get('/cod-bookings',[RidesController::class, 'cod_bookings'])->name('cod-bookings-page');
        Route::post('/get-cod-bookings',[RidesController::class, 'get_cod_bookings'])->name('get-cod-bookings');
    });

    // Unassigned Bookings

    Route::prefix('unassigned-bookings')->group(function () {
        Route::get('/',[RidesController::class, 'unassigned_bookings'])->name('unassigned-bookings-page');
        Route::post('/get-rides',[RidesController::class, 'get_unassigned_bookings'])->name('get-unassigned-bookings');
        
        Route::get('/view/{id}',[RidesController::class, 'view_unassigned_bookings'])->name('view-unassigned-bookings-page');
        Route::post('/assign_driver/{id}', [RidesController::class, 'assign_driver'])->name('assign-driver');
    });

    // Ride Reviews

    Route::prefix('ride-reviews')->group(function () {
        Route::get('/',[ReviewsController::class, 'index'])->name('ride-reviews-page');
        Route::get('/view/{id}',[ReviewsController::class, 'view'])->name('view-ride-reviews-page');
        Route::post('/get-ride-reviews',[ReviewsController::class, 'get_review_rides'])->name('get-ride-reviews');
    });

    // Driver Locations
    
    Route::prefix('driver-locations')->group(function () {
        
        Route::get('/', [DiverLocationController::class, 'index'])->name('driver-locations-index-page');
        Route::get('/get-driver-locations', [DiverLocationController::class, 'getDriverLocations'])->name('get-driver-locations-page');

    });

    // Blogs

    Route::prefix('blogs')->group(function () {

        Route::get('/',[BlogController::class, 'index'])->name('blogs-index-page');
        Route::get('create',[BlogController::class, 'create'])->name('blogs-create-page');
        Route::post('store',[BlogController::class, 'store'])->name('blogs-store');
        Route::get('edit/{blog_id}',[BlogController::class, 'edit'])->name('blogs-edit-page');
        Route::get('delete/{blog_id}',[BlogController::class, 'delete'])->name('blogs-delete-page');
        Route::post('update/{blog_id}',[BlogController::class, 'update'])->name('blogs-update');
        Route::get('status/{blog_id}/{status}',[BlogController::class, 'status'])->name('blogs-status');

    });
 
    // Blog Category

    Route::prefix('blog-category')->group(function () {
 
        Route::get('/',[BlogCategoryController::class, 'index'])->name('blog-category-index-page');
        Route::get('blog-category/create',[BlogCategoryController::class, 'create'])->name('blog-category-create-page');
        Route::post('blog-category/store',[BlogCategoryController::class, 'store'])->name('blog-category-store');
        Route::get('blog-category/edit/{category_id}',[BlogCategoryController::class, 'edit'])->name('blog-category-edit-page');
        Route::get('blog-category/delete/{category_id}',[BlogCategoryController::class, 'delete'])->name('blog-category-delete-page');
        Route::post('blog-category/update/{category_id}',[BlogCategoryController::class, 'update'])->name('blog-category-update');
        Route::get('blog-category/status/{category_id}/{status}',[BlogCategoryController::class, 'status'])->name('blog-category-status');

    });

    // Reports

    Route::prefix('reports')->group(function () {
 
        Route::get('/booking-reports',[ReportsController::class, 'bookingReports'])->name('booking-reports-page');
        Route::get('/driver-reports',[ReportsController::class, 'driverReports'])->name('driver-reports-page');
        Route::get('/customer-reports',[ReportsController::class, 'customerReports'])->name('customer-reports-page');

    });

    // Contact Requests

    Route::get('contact-requests',[ContactRequestsController::class, 'index'])->name('contact-requests-index-page');

    // Testimonials

    Route::prefix('testimonials')->group(function () {

        Route::get('/',[TestimonialController::class, 'index'])->name('testimonials-index-page');
        Route::post('/get-testimonials',[TestimonialController::class, 'get_testimonials'])->name('get-testimonials-page');
        Route::get('create',[TestimonialController::class, 'create'])->name('testimonials-create-page');
        Route::post('store',[TestimonialController::class, 'store'])->name('testimonials-store');
        Route::get('edit/{id}',[TestimonialController::class, 'edit'])->name('testimonials-edit-page');
        Route::get('delete/{id}',[TestimonialController::class, 'delete'])->name('testimonials-delete-page');
        Route::post('update/{id}',[TestimonialController::class, 'update'])->name('testimonials-update');
        Route::get('status/{id}/{status}',[TestimonialController::class, 'status'])->name('testimonials-status');

    });

    Route::prefix('city-pin-codes')->group(function () {
 
        Route::get('/',[CityPinCodeController::class, 'index'])->name('city-pin-codes-index-page');
        Route::get('/create',[CityPinCodeController::class, 'create'])->name('city-pin-codes-create-page');
        Route::post('/store',[CityPinCodeController::class, 'store'])->name('city-pin-codes-store');
        Route::post('/get-city-pin-codes-city',[CityPinCodeController::class, 'get_city'])->name('get-city-pin-codes-city');
        Route::get('/edit/{pin_code_id}',[CityPinCodeController::class, 'edit'])->name('city-pin-codes-edit-page');
        Route::get('/delete/{pin_code_id}',[CityPinCodeController::class, 'delete'])->name('city-pin-codes-delete-page');
        Route::post('/update/{pin_code_id}',[CityPinCodeController::class, 'update'])->name('city-pin-codes-update');
        Route::get('/status/{pin_code_id}/{status}',[CityPinCodeController::class, 'status'])->name('city-pin-codes-status');

    });

    // Franchise

    Route::prefix('franchises')->group(function () {

        Route::get('/',[FranchiseController::class, 'index'])->name('franchises-index-page');
        Route::post('/get-franchises',[FranchiseController::class, 'get_franchises'])->name('get-franchises-page');
        Route::get('/create',[FranchiseController::class, 'create'])->name('create-franchises-page');
        Route::post('/store',[FranchiseController::class, 'store'])->name('store-franchises-page');
        Route::get('/edit/{id}',[FranchiseController::class, 'edit'])->name('edit-franchises-page');
        Route::get('/view/{id}',[FranchiseController::class, 'view'])->name('view-franchises-page');
        Route::post('/update/{id}',[FranchiseController::class, 'update'])->name('update-franchises-page');
         Route::post('/get-franchise-rides/{id}',[FranchiseController::class, 'get_franchise_bookings'])->name('get-franchise-rides-page');
        Route::get('/delete/{id}',[FranchiseController::class, 'delete'])->name('delete-franchises-page');
        Route::get('/status/{id}/{status}',[FranchiseController::class, 'status'])->name('franchises-status-page');

    });

    // Franchise Prices

    Route::prefix('franchise-prices')->group(function () {

        Route::get('/',[FranchisePriceController::class, 'index'])->name('franchise-prices-index-page');
        Route::post('/get-franchise-prices',[FranchisePriceController::class, 'get_franchise_prices'])->name('get-franchise-prices-page');
        Route::post('/get-city-lists',[FranchisePriceController::class, 'get_city_lists'])->name('get-franchise-city-lists');
        Route::post('/get-city-pin-codes',[FranchisePriceController::class, 'get_pin_codes'])->name('get-franchise-city-pin-codes');
        Route::get('/create',[FranchisePriceController::class, 'create'])->name('create-franchise-prices-page');
        Route::post('/store',[FranchisePriceController::class, 'store'])->name('store-franchise-prices-page');
        Route::get('/edit/{id}',[FranchisePriceController::class, 'edit'])->name('edit-franchise-prices-page');
        Route::post('/update/{id}',[FranchisePriceController::class, 'update'])->name('update-franchise-prices-page');
        Route::get('/delete/{id}',[FranchisePriceController::class, 'delete'])->name('delete-franchise-prices-page');
        Route::get('/status/{id}/{status}',[FranchisePriceController::class, 'status'])->name('franchise-prices-status-page');

    });

    // Vendors

    Route::prefix('vendors')->group(function () {

        Route::get('/',[VendorsController::class, 'index'])->name('vendors-index-page');
        Route::post('/get-vendors',[VendorsController::class, 'get_vendors'])->name('get-vendors-page');
        Route::get('/create',[VendorsController::class, 'create'])->name('create-vendors-page');
        Route::post('/store',[VendorsController::class, 'store'])->name('store-vendors-page');
        Route::get('/edit/{id}',[VendorsController::class, 'edit'])->name('edit-vendors-page');
        Route::get('/view/{id}',[VendorsController::class, 'view'])->name('view-vendors-page');
        Route::post('/update/{id}',[VendorsController::class, 'update'])->name('update-vendors-page');
        Route::post('/get-vendor-rides/{id}',[VendorsController::class, 'get_vendor_bookings'])->name('get-vendor-rides-page');
        Route::get('/delete/{id}',[VendorsController::class, 'delete'])->name('delete-vendors-page');
        Route::get('/status/{id}/{status}',[VendorsController::class, 'status'])->name('vendors-status-page');

    });
    
    // Driver Payouts

    Route::prefix('driver-payouts')->group(function () {

        Route::get('/',[DriverPayoutsController::class, 'index'])->name('driver-payouts-index-page');
        Route::any('/get-driver-payouts',[DriverPayoutsController::class, 'get_driver_payouts'])->name('get-driver-payouts-page');
        Route::get('/paid-payouts',[DriverPayoutsController::class, 'paid_payouts'])->name('driver-paid-payouts-index-page');
        Route::any('/get-driver-paid-payouts',[DriverPayoutsController::class, 'get_driver_paid_payouts'])->name('get-driver-paid-payouts-page');
        Route::get('/unpaid-payouts',[DriverPayoutsController::class, 'unpaid_payouts'])->name('driver-unpaid-payouts-index-page');
        Route::post('/payouts-pay-now',[DriverPayoutsController::class, 'pay_now'])->name('driver-payouts-pay-now');

    });

    // Franchise Payouts

    Route::prefix('franchise-payouts')->group(function () {

        Route::get('/',[FranchisePayoutsController::class, 'index'])->name('franchise-payouts-index-page');
        Route::any('/get-franchise-payouts',[FranchisePayoutsController::class, 'get_franchise_payouts'])->name('get-franchise-payouts-page');
        Route::get('/paid-payouts',[FranchisePayoutsController::class, 'paid_payouts'])->name('franchise-paid-payouts-index-page');
        Route::any('/get-franchise-paid-payouts',[FranchisePayoutsController::class, 'get_franchise_paid_payouts'])->name('get-franchise-paid-payouts-page');
        Route::get('/unpaid-payouts',[FranchisePayoutsController::class, 'unpaid_payouts'])->name('franchise-unpaid-payouts-index-page');
        Route::post('/payouts-pay-now',[FranchisePayoutsController::class, 'pay_now'])->name('franchise-payouts-pay-now');

    });
});