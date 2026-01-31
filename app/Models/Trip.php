<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Enums\TripStatus;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = ['driver_id', 'car_id','date', 'drop_state', 'drop_city', 'pickup_state', 'pickup_city','status','cancel_reason','car_type_id'];

    // protected $casts = [
    //     'status' => TripStatus::class
    // ];

    public function rides(){
        return $this->hasOne(Ride::class, 'trip_id');
    }

    public function car_details() {
        return $this->belongsTo(Car::class, 'car_id');
    }

    public function driver_details() {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function car_type_details(){
        return $this->belongsTo(CarType::class, 'car_type_id');
    }

    public function pickup_state_data()
    {
        return $this->belongsTo(State::class, 'pickup_state');
    }

    public function pickup_city_data()
    {
        return $this->belongsTo(City::class, 'pickup_city');
    }

    public function drop_state_data()
    {
        return $this->belongsTo(State::class, 'drop_state');
    }

    public function drop_city_data()
    {
        return $this->belongsTo(City::class, 'drop_city');
    }
}
