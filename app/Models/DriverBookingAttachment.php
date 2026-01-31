<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverBookingAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'ride_id', 
        'ride_type', 
        'driver_id',
        'attachment_type', 
        'attachment',
        'meta_data',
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
