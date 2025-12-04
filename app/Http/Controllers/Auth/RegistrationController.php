<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegistrationRequest;
use App\Models\PhoneVerification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Twilio\Rest\Client;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Show the registration step 1 form.
     */
    public function showStep1(): View
    {
        return view('auth.register-step1');
    }

    /**
     * Handle registration step 1 submission.
     */
    public function storeStep1(RegistrationRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $validated = $request->validated();

        // Normalize phone number - prepend +961 if not present
        $phoneNumber = $validated['phone_number'];
        // Remove any existing +961 prefix to avoid duplication
        $phoneNumber = preg_replace('/^\+?961\s*/', '', $phoneNumber);
        // Remove any spaces and prepend +961
        $phoneNumber = '+961' . preg_replace('/\s+/', '', $phoneNumber);
        
        // Check uniqueness with normalized phone number
        $existingUser = User::where('phone', $phoneNumber)
            ->orWhere('email', strtolower($validated['email']))
            ->first();
        
        if ($existingUser) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['phone_number' => 'This phone number or email is already registered.']);
        }

        // Map account_type to user_type and role
        $userType = $validated['account_type'] === 'agent' ? 'agent' : 'customer';
        $role = $validated['account_type'] === 'agent' ? 'agent' : 'user';

        // Create user directly (no UserRequest table)
        $user = User::create([
            'email' => strtolower($validated['email']),
            'phone' => $phoneNumber,
            'password' => Hash::make($validated['password']),
            'user_type' => $userType,
            'role' => $role,
            'whatsapp_verified' => false,
            'profile_completed' => false,
            'status' => 'active',
        ]);

        // Generate 6-digit OTP
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Create phone verification record
        PhoneVerification::create([
            'user_id' => $user->id,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
            'verified' => false,
        ]);

        // Send OTP via Twilio WhatsApp
        try {
            $this->sendWhatsAppOTP($phoneNumber, $otp);
        } catch (\Exception $e) {
            // Log error but don't fail registration
            \Log::error('Failed to send WhatsApp OTP: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Failed to send verification code. Please try again.']);
        }

        // Clear rate limiter on success
        RateLimiter::clear($request->throttleKey());

        // Store user_id in session instead of URL for security
        $request->session()->put('whatsapp_verification_user_id', $user->id);

        return redirect()->route('verify.whatsapp')
            ->with('success', 'Account created! Please verify your WhatsApp number.');
    }

    /**
     * Send OTP via Twilio WhatsApp
     * ALWAYS sends to TWILIO_OTP_RECEIVER (your test number in sandbox)
     * User's phone number is still saved in database normally
     */
    private function sendWhatsAppOTP(string $phoneNumber, string $otp): void
    {
        $sid = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');
        $from = env('TWILIO_WHATSAPP_FROM');
        $contentSid = env('TWILIO_CONTENT_SID');
        
        // ALWAYS send to YOUR WhatsApp number (sandbox)
        $receiver = env('TWILIO_OTP_RECEIVER');

        if (!$sid || !$token || !$from) {
            \Log::error("Twilio WhatsApp error: Credentials missing in .env");
            throw new \Exception('Twilio credentials not configured');
        }

        if (!$receiver) {
            \Log::error("Twilio WhatsApp error: TWILIO_OTP_RECEIVER not configured in .env");
            throw new \Exception('TWILIO_OTP_RECEIVER not configured');
        }

        try {
            $client = new Client($sid, $token);

            // Try Content Template first (if configured), otherwise use plain text
            if ($contentSid) {
                $message = $client->messages->create(
                    $receiver,
                    [
                        'from' => $from,
                        'contentSid' => $contentSid,
                        'contentVariables' => json_encode(['1' => $otp]),
                    ]
                );
            } else {
                // Fallback to plain text message
                $message = $client->messages->create(
                    $receiver,
                    [
                        'from' => $from,
                        'body' => "Your verification code is: {$otp}",
                    ]
                );
            }

            \Log::info("WhatsApp OTP sent successfully", [
                'user_phone' => $phoneNumber, // User's phone (for reference)
                'otp_sent_to' => $receiver,   // Where OTP actually went
                'message_sid' => $message->sid,
                'status' => $message->status,
                'otp' => $otp, // Log OTP for debugging
            ]);

        } catch (\Exception $e) {
            \Log::error("Twilio WhatsApp error: " . $e->getMessage(), [
                'user_phone' => $phoneNumber,
                'receiver' => $receiver,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
