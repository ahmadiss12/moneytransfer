<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MoneyReceivedNotification extends Notification
{
    use Queueable;

    protected $amount;
    protected $currency;
    protected $transferId;
    protected $senderName;

    public function __construct($amount, $currency = 'USD', $transferId = null, $senderName = null)
    {
        $this->amount = $amount;
        $this->currency = $currency;
        $this->transferId = $transferId;
        $this->senderName = $senderName;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        $formattedAmount = $this->currency === 'LBP' 
            ? number_format($this->amount, 0) . ' LBP'
            : '$' . number_format($this->amount, 2);
        
        $message = $this->senderName 
            ? "You received {$formattedAmount} from {$this->senderName}."
            : "Your money transfer of {$formattedAmount} has been received successfully.";

        return [
            'message' => $message,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'transfer_id' => $this->transferId,
            'sender_name' => $this->senderName,
            'type' => 'money_received',
        ];
    }
}

