<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RideReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vendor_id',
        'ride_id',
        'driver_id',
        'rating',
        'review',
        'review_status',
    ];

    public function user_data()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function driver_data()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function vendor_data()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function ride_data()
    {
        return $this->belongsTo(Ride::class, 'ride_id');
    }
}
