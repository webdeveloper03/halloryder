<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorWalletPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'vendor_id', 'vendor_wallet_id', 'wallet_amount', 'payment_type', 'payment_method', 'reference_id', 'payment_details', 'payment_status', 'payment_notes'
    ];
}
