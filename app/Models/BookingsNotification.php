<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingsNotification extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'booking_id', 'notification_link', 'notification_type', 'notification_status'];
}
