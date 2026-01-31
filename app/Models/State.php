<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $fillable = ['state_name', 'state_slug', 'state_lat', 'state_lang', 'state_place_id', 'state_google_id', 'state_status','created_by', 'updated_by'];

    public function city_list()
    {
        return $this->hasMany(City::class, 'state_id');
    }
}
