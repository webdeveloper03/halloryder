<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StateMaster extends Model
{
    use HasFactory;

    protected $fillable = ['state_name', 'country_id', 'state_api_id', 'country_api_id', 'country_code', 'country_name', 'state_code', 'state_added_by','state_updated_by', 'state_status'];

    public function country()
    {
        return $this->belongsTo(CountryMaster::class, 'country_id');
    }
}
