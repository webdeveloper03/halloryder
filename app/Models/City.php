<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    use HasFactory;

    protected $fillable = ['state_id', 'city_slug', 'city_name', 'city_lat', 'city_lang', 'city_place_id', 'city_google_id', 'city_status','created_by', 'updated_by'];

    public function state_data()
    {
        return $this->belongsTo(State::class, 'state_id');
    }
}
