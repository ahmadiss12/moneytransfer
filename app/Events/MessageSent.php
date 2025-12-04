<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(Message $message)
    {
        $this->message = $message->load(['fromUser', 'toUser']);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Broadcast to a private channel for the conversation between two users
        $channelName = 'chat.' . min($this->message->from_user_id, $this->message->to_user_id) . '.' . max($this->message->from_user_id, $this->message->to_user_id);
        
        // Also broadcast to a notification channel for the recipient
        // This allows the recipient to get real-time notifications on their dashboard
        $notificationChannel = 'user.' . $this->message->to_user_id . '.notifications';
        
        return [
            new PrivateChannel($channelName),
            new PrivateChannel($notificationChannel),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'message' => $this->message->message,
            'from_user_id' => $this->message->from_user_id,
            'to_user_id' => $this->message->to_user_id,
            'is_read' => $this->message->is_read,
            'from_user' => [
                'id' => $this->message->fromUser->id,
                'first_name' => $this->message->fromUser->first_name,
                'last_name' => $this->message->fromUser->last_name,
            ],
            'created_at' => $this->message->created_at->format('M d, Y H:i'),
        ];
    }
}
