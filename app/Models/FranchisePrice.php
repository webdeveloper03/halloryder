<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FranchisePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'state_id', 
        'city_id', 
        'pin_code_id', 
        'franchise_cost', 
        'price_status', 
        'created_by', 
        'updated_by'
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
    
    public function pin_code()
    {
        return $this->belongsTo(CityPinCode::class, 'pin_code_id');
    }

}
