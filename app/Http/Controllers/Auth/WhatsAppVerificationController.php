<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PhoneVerification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Twilio\Rest\Client;
use Illuminate\View\View;

class WhatsAppVerificationController extends Controller
{
    /**
     * Show the WhatsApp verification form.
     */
    public function show(Request $request): View
    {
        // Get user_id from session (more secure than URL parameter)
        $userId = $request->session()->get('whatsapp_verification_user_id');
        
        // Fallback to query parameter for backward compatibility (if session not set)
        if (!$userId) {
            $userId = $request->query('user_id');
        }
        
        if (!$userId) {
            abort(404, 'Invalid request.');
        }

        $user = User::findOrFail($userId);
        
        // Store in session for subsequent requests
        $request->session()->put('whatsapp_verification_user_id', $userId);

        // If already verified, redirect to login
        if ($user->whatsapp_verified) {
            return redirect()->route('login')
                ->with('success', 'Your WhatsApp is already verified. Please login.');
        }

        return view('auth.verify-whatsapp', ['user' => $user]);
    }

    /**
     * Handle OTP verification.
     */
    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => 'required|string|size:6',
        ]);

        // Get user_id from session (more secure than form input)
        $userId = $request->session()->get('whatsapp_verification_user_id');
        
        if (!$userId) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Verification session expired. Please register again.']);
        }

        $user = User::findOrFail($userId);

        // Rate limiting
        $throttleKey = 'whatsapp-verify:' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['otp' => 'Too many attempts. Please try again in ' . ceil($seconds / 60) . ' minutes.']);
        }

        // Find the latest unverified OTP for this user
        $phoneVerification = PhoneVerification::where('user_id', $user->id)
            ->where('verified', false)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$phoneVerification) {
            RateLimiter::hit($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['otp' => 'No verification code found. Please request a new one.']);
        }

        // Check if expired
        if ($phoneVerification->isExpired()) {
            RateLimiter::hit($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['otp' => 'Verification code has expired. Please request a new one.']);
        }

        // Verify OTP
        if ($phoneVerification->otp !== $request->input('otp')) {
            RateLimiter::hit($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['otp' => 'Invalid verification code.']);
        }

        // Mark as verified
        $phoneVerification->update(['verified' => true]);
        $user->update(['whatsapp_verified' => true]);

        // Clear rate limiter
        RateLimiter::clear($throttleKey);

        // Clear session data after successful verification
        $request->session()->forget('whatsapp_verification_user_id');

        return redirect()->route('login')
            ->with('success', 'WhatsApp verified successfully! You can now login.');
    }

    /**
     * Resend OTP.
     */
    public function resend(Request $request): RedirectResponse
    {
        // Get user_id from session (more secure than form input)
        $userId = $request->session()->get('whatsapp_verification_user_id');
        
        if (!$userId) {
            return redirect()->route('login')
                ->withErrors(['error' => 'Verification session expired. Please register again.']);
        }

        $user = User::findOrFail($userId);

        // Rate limiting for resend
        $throttleKey = 'whatsapp-resend:' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->back()
                ->withErrors(['error' => 'Too many resend attempts. Please try again in ' . ceil($seconds / 60) . ' minutes.']);
        }

        // Generate new 6-digit OTP
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Create new phone verification record
        PhoneVerification::create([
            'user_id' => $user->id,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(10),
            'verified' => false,
        ]);

        // Send OTP via Twilio WhatsApp
        try {
            $this->sendWhatsAppOTP($user->phone, $otp);
            RateLimiter::hit($throttleKey);
            return redirect()->back()
                ->with('success', 'A new verification code has been sent to your WhatsApp.');
        } catch (\Exception $e) {
            \Log::error('Failed to resend WhatsApp OTP: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['error' => 'Failed to send verification code. Please try again.']);
        }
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
