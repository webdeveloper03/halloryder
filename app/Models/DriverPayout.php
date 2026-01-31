<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverPayout extends Model
{
    use HasFactory;

    protected $fillable = [
        'ride_id', 
        'driver_id',
        'payout_amount', 
        'payout_status',
        'payment_method', 
        'payment_reference',
    ];

    public function ride_details()
    {
        return $this->belongsTo(Ride::class, 'ride_id');
    }

    public function driver_details()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }
}
