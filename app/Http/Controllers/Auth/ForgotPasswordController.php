<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PasswordResetRequest;
use App\Mail\ResetPasswordCodeMail;
use App\Models\PasswordReset;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    /**
     * Show the forgot password form.
     */
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send reset code to user's email.
     */
    public function sendResetCode(PasswordResetRequest $request): RedirectResponse
    {
        $request->ensureIsNotRateLimited();

        $validated = $request->validated();
        $email = strtolower($validated['email']);

        // Generate 6-digit code
        $code = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Delete any existing unused codes for this email
        PasswordReset::where('email', $email)
            ->where('used', false)
            ->delete();

        // Create new password reset record
        $passwordReset = PasswordReset::create([
            'email' => $email,
            'code' => $code,
            'used' => false,
            'expires_at' => now()->addMinutes(15),
        ]);

        // Send email with code
        Mail::to($email)->send(new ResetPasswordCodeMail($code));

        // Clear rate limiter on success
        RateLimiter::clear($request->throttleKey());

        return redirect()->route('password.verify')
            ->with('email', $email)
            ->with('success', 'A verification code has been sent to your email.');
    }

    /**
     * Show the verify code form.
     */
    public function showVerifyForm(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('email') ?? $request->query('email');
        
        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Please enter your email first.']);
        }

        return view('auth.verify-password-code', ['email' => $email]);
    }

    /**
     * Verify the reset code.
     */
    public function verifyCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'string', 'size:6'],
        ]);

        $email = strtolower($validated['email']);
        $code = $validated['code'];

        // Rate limit verification attempts
        $throttleKey = 'password-verify:' . $email . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 10)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['code' => 'Too many verification attempts. Please try again in ' . ceil($seconds / 60) . ' minutes.']);
        }
        RateLimiter::hit($throttleKey);

        // Find the latest non-used password reset record for this email
        $passwordReset = PasswordReset::where('email', $email)
            ->where('used', false)
            ->orderBy('created_at', 'desc')
            ->first();

        // If no record found or code doesn't match
        if (!$passwordReset || $passwordReset->code !== $code) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['code' => 'Invalid code. Please try again.']);
        }

        // Check if expired
        if ($passwordReset->isExpired()) {
            // Generate new 6-digit code
            $newCode = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

            // Delete any existing unused codes for this email
            PasswordReset::where('email', $email)
                ->where('used', false)
                ->delete();

            // Create new password reset record
            PasswordReset::create([
                'email' => $email,
                'code' => $newCode,
                'used' => false,
                'expires_at' => now()->addMinutes(15),
            ]);

            // Send email with new code
            Mail::to($email)->send(new ResetPasswordCodeMail($newCode));

            return redirect()->back()
                ->withInput()
                ->withErrors(['code' => 'This code has expired. A new code has been sent.']);
        }

        // Mark code as used
        $passwordReset->update(['used' => true]);

        // Clear rate limiter on successful verification
        RateLimiter::clear($throttleKey);

        return redirect()->route('password.new')
            ->with('email', $email)
            ->with('verified', true);
    }

    /**
     * Show the new password form.
     */
    public function showNewPasswordForm(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get('email') ?? $request->query('email');
        
        if (!$email || !$request->session()->has('verified')) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Please verify your code first.']);
        }

        return view('auth.new-password', ['email' => $email]);
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $email = strtolower($validated['email']);
        $newPassword = $validated['password'];

        // Rate limit password update attempts
        $throttleKey = 'password-update:' . $email . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['password' => 'Too many attempts. Please try again in ' . ceil($seconds / 60) . ' minutes.']);
        }
        RateLimiter::hit($throttleKey);

        // Find user
        $user = User::where('email', $email)->firstOrFail();

        // Check if new password is the same as current password
        if (Hash::check($newPassword, $user->password)) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['password' => 'New password cannot be the same as your current password.']);
        }

        // Update password
        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        // Delete all password reset codes for this email
        PasswordReset::where('email', $email)->delete();

        // Clear rate limiter on success
        RateLimiter::clear($throttleKey);

        return redirect()->route('login')
            ->with('status', 'Password reset successfully. You can now login with your new password.');
    }
}
