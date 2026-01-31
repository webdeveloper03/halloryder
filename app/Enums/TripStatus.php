<?php 

namespace App\Enums;

enum TripStatus: string {
    case ACTIVE = '1' ;
    case STARTED = '2' ;
    case COMPLETED = '3';
    case CANCELLED ='4';
}