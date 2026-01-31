<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ride extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'price_id',
        'date',
        'booked_seats',
        'remaining_seats',
        'total_seats',
        'start_time',
        'end_time',
        'ride_uid',
        'ride_type',
        'ride_start_otp',
        'ride_end_otp',
        'total_amount',
        'pickup_lat',
        'pickup_lan',
        'drop_lat',
        'drop_lan',
        'drop_location',
        'pickup_location',
        'total_time',
        'total_km',
        'distance_km',
        'distance_meter',
        'distance_seconds',
        'distance_minutes',
        'is_over_km',
        'over_km_amount',
        'over_km_minutes',
        'is_over_km_paid',
        'status',
        'cancel_reason',
    ];

    public function payment_details()
    {
        return $this->hasOne(RidePayment::class, 'ride_id');
    }

    public function ride_payments()
    {
        return $this->hasMany(RidePayment::class, 'ride_id');
    }

    public function ride_details()
    {
        return $this->hasOne(RideDetail::class, 'ride_id');
    }

    public function price_details()
    {
        return $this->hasOne(RidePrice::class, 'price_id');
    }

    public static function geRideUuId(){
        if(Ride::orderBy('created_at','DESC')->count() > 0){
            $latestOrder = Ride::orderBy('created_at','DESC')->first()->id;    
        }else{
            $latestOrder = 0;
        }
        return 'TXC-'.str_pad($latestOrder + 1, 9, "0", STR_PAD_LEFT);
    }

    public function booking(){
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function rating_details()
    {
        return $this->hasMany(RideReview::class, 'ride_id');
    }
}
