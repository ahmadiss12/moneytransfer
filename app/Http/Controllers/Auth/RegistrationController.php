<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegistrationRequest;
use App\Models\PhoneVerification;
use App\Models\User;
use App\Services\WhatsAppOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(private WhatsAppOtpService $whatsAppOtpService)
    {
    }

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
        // Remove spaces and local leading zero before adding the country code
        $phoneNumber = preg_replace('/\s+/', '', $phoneNumber);
        $phoneNumber = preg_replace('/^0+/', '', $phoneNumber);
        $phoneNumber = '+961' . $phoneNumber;
        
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

        try {
            $this->whatsAppOtpService->send($phoneNumber, $otp);
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp OTP during registration.', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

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
}
