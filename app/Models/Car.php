<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = ['car_type_id', 'car_name', 'car_slug', 'car_model', 'car_capacity', 'car_reg_number','car_thumbnail', 'car_photos', 'car_fuel_type', 'car_status', 'created_by', 'updated_by'];

    public function car_type_data()
    {
        return $this->belongsTo(CarType::class, 'car_type_id');
    }
}
