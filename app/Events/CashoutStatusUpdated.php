<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CashoutStatusUpdated implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId;
    public $transferId;
    public $status;
    public $amount;
    public $currency;

    /**
     * Create a new event instance.
     */
    public function __construct($userId, $transferId, $status, $amount, $currency)
    {
        $this->userId = $userId;
        $this->transferId = $transferId;
        $this->status = $status;
        $this->amount = $amount;
        $this->currency = $currency;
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
        return 'CashoutStatusUpdated';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        $statusMessage = $this->status === 'completed' 
            ? 'Your cash out is now completed' 
            : "Your cash out status has been updated to {$this->status}";

        return [
            'title' => 'Cash Out Updated',
            'message' => $statusMessage,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'status' => $this->status,
            'transfer_id' => $this->transferId,
            'time' => now()->toDateTimeString(),
        ];
    }
}
