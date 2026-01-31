<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CityMaster extends Model
{
    use HasFactory;

    protected $table = 'cities_masters';

    protected $fillable = ['city_name', 'city_api_id', 'state_api_id', 'country_api_id', 'state_id', 'state_code', 'country_code','city_added_by', 'city_updated_by', 'city_status'];

    public function state()
    {
        return $this->belongsTo(StateMaster::class, 'state_id');
    }
}
