<?php

namespace App\Observers;

use App\Models\RidePayment;
use Str;

class PaymentObserver
{
    /**
     * Handle the Ride "created" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function created(RidePayment $ride_payment)
    {
        $ride_payment->payment_uuid = Str::uuid();
        $ride_payment->save();
    }

    /**
     * Handle the Ride "updated" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function updated(RidePayment $ride_payment)
    {
        if(is_null($ride_payment->payment_uuid) || empty($ride_payment)){
            $ride_payment->payment_uuid = Str::uuid();
            $ride_payment->save();
        }
    }

    /**
     * Handle the Ride "deleted" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function deleted(RidePayment $ride_payment)
    {
        //
    }

    /**
     * Handle the Ride "restored" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function restored(RidePayment $ride_payment)
    {
        //
    }

    /**
     * Handle the Ride "force deleted" event.
     *
     * @param  \App\Models\Ride  $ride
     * @return void
     */
    public function forceDeleted(RidePayment $ride_payment)
    {
        //
    }
}
