<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BookingReceiverMail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($details)
    {
        $this->details = $details;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = 'Booking Created Successfully';
        if(isset($this->details['subject']) && !is_null($this->details['subject'])){
            $subject = $this->details['subject'];
        }
        return $this->subject(config('app.name', 'Laravel').' - '.$subject)->view('email.bookingReceiverMail');
    }
}