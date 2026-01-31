<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RidePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_type_id', 
        'car_id', 
        'ride_duration', 
        'ride_type', 
        'from_state_id', 
        'from_city_id', 
        'to_state_id', 
        'to_city_id', 
        'per_seat', 
        'time_slot', 
        'cost_per_minute', 
        'strike_price', 
        'sale_price', 
        'driver_commission', 
        'franchise_commission', 
        'price_status', 
        'created_by', 
        'updated_by'
    ];

    public function car_type_data()
    {
        return $this->belongsTo(CarType::class, 'car_type_id');
    }

    public function car_data()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }

    public function from_state_data()
    {
        return $this->belongsTo(State::class, 'from_state_id');
    }

    public function to_state_data()
    {
        return $this->belongsTo(State::class, 'to_state_id');
    }

    public function from_city_data()
    {
        return $this->belongsTo(City::class, 'from_city_id');
    }

    public function to_city_data()
    {
        return $this->belongsTo(City::class, 'to_city_id');
    }
}
