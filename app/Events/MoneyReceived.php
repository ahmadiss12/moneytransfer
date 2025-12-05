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
    public $transfer;
    public $balance;
    public $balanceLbp;

    /**
     * Create a new event instance.
     */
    public function __construct($userId, $senderId, $amount, $currency, $senderName, $transfer = null, $balance = null, $balanceLbp = null)
    {
        $this->userId = $userId;
        $this->senderId = $senderId;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->senderName = $senderName;
        $this->transfer = $transfer;
        $this->balance = $balance;
        $this->balanceLbp = $balanceLbp;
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
        $data = [
            'title' => 'Money Received',
            'message' => "You received " . number_format($this->amount, 2) . " {$this->currency} from {$this->senderName}",
            'amount' => $this->amount,
            'currency' => $this->currency,
            'time' => now()->toDateTimeString(),
        ];

        if ($this->transfer) {
            $data['transfer'] = [
                'id' => $this->transfer->id,
                'encrypted_id' => encryptId($this->transfer->id),
                'sender_id' => $this->transfer->sender_id,
                'receiver_id' => $this->transfer->receiver_id,
                'type' => $this->transfer->type,
                'amount' => $this->transfer->amount ?? $this->transfer->receive_amount,
                'receive_amount' => $this->transfer->receive_amount,
                'fee_amount' => $this->transfer->fee_amount ?? 0,
                'currency' => $this->transfer->currency ?? $this->transfer->destination_currency,
                'destination_currency' => $this->transfer->destination_currency,
                'balance_after' => $this->transfer->balance_after,
                'balance_lbp_after' => $this->transfer->balance_lbp_after,
                'receiver_phone' => $this->transfer->receiver_phone,
                'sender_phone' => $this->transfer->sender_phone,
                'created_at' => $this->transfer->created_at?->toDateTimeString(),
            ];
        }

        if ($this->balance !== null) {
            $data['balance'] = $this->balance;
        }
        if ($this->balanceLbp !== null) {
            $data['balance_lbp'] = $this->balanceLbp;
        }

        return $data;
    }
}
