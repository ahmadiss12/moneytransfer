<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;

class NotificationService
{
    protected $smsService;

    public function __construct(SmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    public function sendTransferNotification(User $user, string $type, array $data)
    {
        $messages = [
            'initiated' => "Your transfer {$data['tracking_number']} has been initiated.",
            'completed' => "Your transfer {$data['tracking_number']} has been completed.",
            'failed' => "Your transfer {$data['tracking_number']} has failed.",
        ];

        $message = $messages[$type] ?? 'Transfer status update';

        // Send email
        $this->sendEmail($user, 'Transfer Update', $message, $data);

        // Send SMS if phone verified
        if ($user->phone_verified) {
            $this->sendSMS($user, $message);
        }

        // Create in-app notification
        $this->createInAppNotification($user, 'Transfer Update', $message, $data);
    }

    protected function sendEmail(User $user, string $subject, string $message, array $data)
    {
        Notification::create([
            'user_id' => $user->id,
            'channel' => 'email',
            'recipient_address' => $user->email,
            'subject' => $subject,
            'message_body' => $message,
            'status' => 'pending',
            'transfer_id' => $data['transfer_id'] ?? null,
        ]);

        // Queue email sending
        // ... email queue logic
    }

    protected function sendSMS(User $user, string $message)
    {
        Notification::create([
            'user_id' => $user->id,
            'channel' => 'sms',
            'recipient_address' => $user->phone,
            'message_body' => $message,
            'status' => 'pending',
        ]);

        // Queue SMS sending
        // ... SMS queue logic
    }

    protected function createInAppNotification(User $user, string $subject, string $message, array $data)
    {
        Notification::create([
            'user_id' => $user->id,
            'channel' => 'in_app',
            'recipient_address' => $user->email,
            'subject' => $subject,
            'message_body' => $message,
            'status' => 'delivered',
            'transfer_id' => $data['transfer_id'] ?? null,
        ]);
    }
}

