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
    public $transfer;
    public $balance;
    public $balanceLbp;

    /**
     * Create a new event instance.
     */
    public function __construct($userId, $receiverId, $amount, $currency, $receiverName, $transfer = null, $balance = null, $balanceLbp = null)
    {
        $this->userId = $userId;
        $this->receiverId = $receiverId;
        $this->amount = $amount;
        $this->currency = $currency;
        $this->receiverName = $receiverName;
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
        return 'MoneySent';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        $data = [
            'title' => 'Money Sent',
            'message' => "You sent " . number_format($this->amount, 2) . " {$this->currency} to {$this->receiverName}",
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
                'amount' => $this->transfer->amount ?? $this->transfer->send_amount,
                'send_amount' => $this->transfer->send_amount,
                'fee_amount' => $this->transfer->fee_amount ?? 0,
                'currency' => $this->transfer->currency ?? $this->transfer->source_currency,
                'source_currency' => $this->transfer->source_currency,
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
