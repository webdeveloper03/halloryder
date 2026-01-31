<?php

namespace App\Observers;

use App\Models\Ride;

class RideObserver
{
    /**
     * Handle the Ride "created" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function created(Ride $ride)
    {
        $ride->ride_uid = Ride::geRideUuId();
        $ride->save();
    }

    /**
     * Handle the Ride "updated" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function updated(Ride $ride)
    {
        if(is_null($ride->ride_uid) || empty($ride->ride_uid)){
            $ride->ride_uid = Ride::geRideUuId();
            $ride->save();
        }
    }

    /**
     * Handle the Ride "deleted" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function deleted(Ride $ride)
    {
        //
    }

    /**
     * Handle the Ride "restored" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function restored(Ride $ride)
    {
        //
    }

    /**
     * Handle the Ride "force deleted" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function forceDeleted(Ride $ride)
    {
        //
    }
}
