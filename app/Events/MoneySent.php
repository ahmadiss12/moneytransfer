<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MoneySent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId;
    public $receiverId;
    public $amount;
    public $currency;
    public $receiverName;

    /**
     * Create a new event instance.
     */
    public function __construct($userId, $receiverId, $amount, $currency, $receiverName)
    {
        $this->userId = $userId;
        $this->receiverId = $receiverId;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->receiverName = $receiverName;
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
        return 'MoneySent';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'title' => 'Money Sent',
            'message' => "You sent " . number_format($this->amount, 2) . " {$this->currency} to {$this->receiverName}",
            'amount' => $this->amount,
            'currency' => $this->currency,
            'time' => now()->toDateTimeString(),
        ];
    }
}
