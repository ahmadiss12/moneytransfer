<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MoneyReceived implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId;
    public $senderId;
    public $amount;
    public $currency;
    public $senderName;

    /**
     * Create a new event instance.
     */
    public function __construct($userId, $senderId, $amount, $currency, $senderName)
    {
        $this->userId = $userId;
        $this->senderId = $senderId;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->senderName = $senderName;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->userId),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'MoneyReceived';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'title' => 'Money Received',
            'message' => "You received " . number_format($this->amount, 2) . " {$this->currency} from {$this->senderName}",
            'amount' => $this->amount,
            'currency' => $this->currency,
            'time' => now()->toDateTimeString(),
        ];
    }
}
