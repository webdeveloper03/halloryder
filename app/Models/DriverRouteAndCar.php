<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverRouteAndCar extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'from_city',
        'from_state',
        'to_city',
        'to_state',
        'car_type_id',
        'car_id',
        'ride_type',
    ];

    public function driver_data()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function from_city_data()
    {
        return $this->belongsTo(City::class, 'from_city');
    }

    public function from_state_data()
    {
        return $this->belongsTo(State::class, 'from_state');
    }

    public function to_city_data()
    {
        return $this->belongsTo(City::class, 'to_city');
    }

    public function to_state_data()
    {
        return $this->belongsTo(State::class, 'to_state');
    }

    public function car_type_data()
    {
        return $this->belongsTo(CarType::class, 'car_type_id');
    }
    
    public function car_data()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }
}
