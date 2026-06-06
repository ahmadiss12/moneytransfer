<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Twilio\Rest\Client;

class WhatsAppOtpService
{
    public function send(string $userPhoneNumber, string $otp): void
    {
        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = config('services.twilio.whatsapp_otp.from') ?: config('services.twilio.from');
        $contentSid = config('services.twilio.whatsapp_otp.content_sid');
        $receiver = config('services.twilio.whatsapp_otp.receiver') ?: $userPhoneNumber;

        if (!$sid || !$token || !$from) {
            Log::error('Twilio WhatsApp OTP credentials are missing.');
            throw new InvalidArgumentException('Twilio credentials are not configured.');
        }

        if (!$receiver) {
            Log::error('Twilio WhatsApp OTP receiver is missing.');
            throw new InvalidArgumentException('WhatsApp OTP receiver is not configured.');
        }

        $payload = ['from' => $from];

        if ($contentSid) {
            $payload['contentSid'] = $contentSid;
            $payload['contentVariables'] = json_encode(['1' => $otp]);
        } else {
            $payload['body'] = "Your verification code is: {$otp}";
        }

        $message = (new Client($sid, $token))->messages->create($receiver, $payload);

        Log::info('WhatsApp OTP sent successfully.', [
            'user_phone' => $this->maskPhone($userPhoneNumber),
            'otp_sent_to' => $this->maskPhone($receiver),
            'message_sid' => $message->sid,
            'status' => $message->status,
        ]);
    }

    private function maskPhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $visible = substr($phone, -4);

        return str_repeat('*', max(strlen($phone) - 4, 0)) . $visible;
    }
}
