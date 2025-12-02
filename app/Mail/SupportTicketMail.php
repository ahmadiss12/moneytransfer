<?php

namespace App\Mail;

use App\Models\SupportTicket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SupportTicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public $supportTicket;

    /**
     * Create a new message instance.
     */
    public function __construct(SupportTicket $supportTicket)
    {
        $this->supportTicket = $supportTicket;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Support Request')
            ->view('emails.support-ticket')
            ->with([
                'supportTicket' => $this->supportTicket,
            ]);
    }
}
