<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarType extends Model
{
    use HasFactory;

    protected $fillable = ['type_name', 'type_slug', 'type_description', 'type_image', 'type_status','created_by', 'updated_by'];
}
