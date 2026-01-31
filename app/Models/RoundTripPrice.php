<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoundTripPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_type_id',
        'ride_hours',
        'ride_kilometers',
        'strike_price',
        'sale_price',
        'price_status',
        'created_by',
        'updated_by',
    ];
}
