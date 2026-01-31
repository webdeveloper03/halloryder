<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Driver extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'phone_number', 
        'address', 
        'city', 
        'state', 
        'postal', 
        'city_pin_id', 
        'franchise_id', 
        'latitude', 
        'longitude', 
        'current_location', 
        'live_location_link', 
        'car_type_id', 
        'car_id', 
        'account_name', 
        'account_number', 
        'account_number', 
        'account_ifsc', 
        'account_bank', 
        'account_branch', 
        'account_upi', 
        'aadhar_number', 
        'pan_card', 
        'aadhaar_document', 
        'pan_document', 
        'profile_picture', 
        'driver_status', 
        'online_status', 
        'created_by', 
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function car_data(){
        return $this->belongsTo(Car::class, 'car_id');
    }

    public function car_type_data(){
        return $this->belongsTo(CarType::class, 'car_type_id');
    }
}
