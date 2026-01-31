<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RideRequest extends Model
{
    use HasFactory;

    protected $fillable = ['user_id','vendor_id', 'ride_id', 'driver_id', 'date', 'status'];

    public function ride_data()
    {
        return $this->belongsTo(Ride::class, 'ride_id');
    }
}
