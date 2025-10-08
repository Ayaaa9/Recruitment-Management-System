<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StatusMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $user;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user)
    {
        $this->user = $user;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this
        ->subject($this->user->verified ? "Félicitations, votre Pass est activé!" :  "Attention, votre Pass est desactivé!")
        ->from("authentic@minculture.gov.ma", "L'équipe Pass Jeunes")
        ->view('mails.activated', ["user" => $this->user]);
    }
}
