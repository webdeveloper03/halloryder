<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranchisePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'franchise_id',
        'price_id',
        'total_amount',
        'discount_type',
        'discount_amount',
        'paid_amount',
        'payment_type',
        'payment_method',
        'reference_id',
        'payment_details',
        'payment_status',
        'payment_notes',
    ];
}
