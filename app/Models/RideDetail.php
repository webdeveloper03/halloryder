<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RideDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'ride_id', 
        'vendor_id', 
        'user_id', 
        'driver_id', 
        'booking_id', 
        'car_id',
        'car_type_id', 
        'date',
        'booked_seats',
        'ride_type',
        'amount',
        'status',
    ];

    public function ride_details()
    {
        return $this->belongsTo(Ride::class, 'ride_id');
    }

    public function user_details()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function driver_details()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function booking_details()
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function car_details() 
    {
        return $this->belongsTo(Car::class, 'car_id');
    }

    public function car_type_details()
    {
        return $this->belongsTo(CarType::class, 'car_type_id');
    }

    public function rating_details()
    {
        return $this->hasMany(RideReview::class, 'ride_id');
    }
}
