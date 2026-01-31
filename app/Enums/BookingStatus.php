<?php 

namespace App\Enums;


enum BookingStatus: string {
    case PENDING='0';
    case CONFIRMED='1';
    case ASSIGNED='2';
}