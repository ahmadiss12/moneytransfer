<?php

namespace App\Mail;


use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userRequest;
    public $token;

    public function __construct($userRequest, $token)
    {
        $this->userRequest = $userRequest;
        $this->token = $token;
    }

    public function build()
    {
        return $this->subject('Verify Your Email - Money Transfer')
            ->view('emails.verify-email')
            ->with([
                'user' => $this->userRequest,
                'token' => $this->token
            ]);
    }
}

