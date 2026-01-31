<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountryMaster extends Model
{
    use HasFactory;

    protected $fillable = ['country_name', 'country_api_id', 'country_code', 'country_added_by','country_updated_by', 'country_status'];

}
