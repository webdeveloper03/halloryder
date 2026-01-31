<?php 

namespace App\Enums;


enum RideType:int {
    case ONE_WAY = 1 ;
    case ROUND_TRIP = 2 ;
    case SHARING = 3;

    public function label(){
        return match($this){
            self::ONE_WAY => 1,
            self::ROUND_TRIP => 2,
            self::SHARING => 3,
        };
    }
}