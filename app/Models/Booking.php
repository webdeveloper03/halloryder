<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Enums\BookingStatus;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'pickup_location', 
        'drop_location', 
        'pickup_time', 
        'drop_lat', 
        'drop_lan', 
        'pickup_lat', 
        'pickup_lan', 
        'user_id', 
        'date', 
        'ride_type', 
        'status',  
        'booked_seats',
        'distance_km',
        'distance_meter',
        'distance_seconds',
        'distance_minutes',
    ];

    // protected $casts = [
    //     'status' => BookingStatus::class
    // ];

    public function pickup_state_data()
    {
        return $this->belongsTo(State::class, 'pickup_state');
    }

    public function user_data()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function payment_details(){
        return $this->hasOne(RidePayment::class, 'booking_id');
    }
    
    public function ride_details(){
        return $this->hasOne(Ride::class, 'booking_id');
    }

    public function ride_details_data(){
        return $this->hasOne(RideDetail::class, 'booking_id');
    }
}
