<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_info',
        'site_logo',
        'address',
        'city',
        'state',
        'pin_code',
        'phone_number',
        'phone_number_two',
        'mobile',
        'whatsapp_number',
        'email_one',
        'email_two',
        'facebook_link',
        'twitter_link',
        'instagram_link',
        'youtube_link',
        'linkedin_link',
    ];
}
