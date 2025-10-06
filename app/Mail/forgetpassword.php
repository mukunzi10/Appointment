<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class forgetpassword extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct( )
    {
        //
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    //insert data userForgetPassword


    public function build()
    {
        return $this->view('forgetPassword');
    }
}
