<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PhoneVerification;
use App\Models\User;
use App\Services\WhatsAppOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class WhatsAppVerificationController extends Controller
{
    public function __construct(private WhatsAppOtpService $whatsAppOtpService)
    {
    }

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

        try {
            $this->whatsAppOtpService->send($user->phone, $otp);
            RateLimiter::hit($throttleKey);

            return redirect()->back()
                ->with('success', 'A new verification code has been sent to your WhatsApp.');
        } catch (\Exception $e) {
            Log::error('Failed to resend WhatsApp OTP.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Failed to send verification code. Please try again.']);
        }
    }
}
