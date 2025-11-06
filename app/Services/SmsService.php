<?php

namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Cache;

class SmsService
{
    protected $twilio;

    public function __construct()
    {
        $this->twilio = new Client(
            config('services.twilio.sid'),
            config('services.twilio.token')
        );
    }

    public function sendVerificationCode(string $phoneNumber): string
    {
  
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store code in cache for 10 minutes
        Cache::put('phone_verification_' . $phoneNumber, $code, now()->addMinutes(10));
        
        // Send SMS
        $this->twilio->messages->create(
            $phoneNumber,
            [
                'from' => config('services.twilio.from'),
                'body' => "Your verification code is: {$code}. Valid for 10 minutes."
            ]
        );
        
        return $code;
    }

    public function verifyCode(string $phoneNumber, string $code): bool
    {
        $storedCode = Cache::get('phone_verification_' . $phoneNumber);
        
        if ($storedCode && $storedCode === $code) {
            Cache::forget('phone_verification_' . $phoneNumber);
            return true;
        }
        
        return false;
    }
}

