<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranchisePayout extends Model
{
    use HasFactory;

    protected $fillable = [
        'ride_id', 
        'franchise_id',
        'payout_amount', 
        'payout_status',
        'payment_method', 
        'payment_reference',
    ];

    public function ride_details()
    {
        return $this->belongsTo(Ride::class, 'ride_id');
    }

    public function franchise_details()
    {
        return $this->belongsTo(Franchise::class, 'franchise_id');
    }
}
