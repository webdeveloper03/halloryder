<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Franchise extends Authenticatable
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
        'fr_state_id', 
        'fr_city_id', 
        'city_pin_id',
        'profile_picture', 
        'franchise_status', 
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

    public function city_data(){
        return $this->belongsTo(CityMaster::class, 'city');
    }

    public function state_data(){
        return $this->belongsTo(StateMaster::class, 'state');
    }

    public function fr_city_data(){
        return $this->belongsTo(City::class, 'fr_city_id');
    }

    public function fr_state_data(){
        return $this->belongsTo(State::class, 'fr_state_id');
    }

    public function city_pin_data(){
        return $this->belongsTo(CityPinCode::class, 'city_pin_id');
    }

    public function franchise_payment(){
        return $this->hasOne(FranchisePayment::class, 'franchise_id');
    }
}
