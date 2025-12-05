<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect the user to Google OAuth page.
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the callback from Google.
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Google should always provide email, but check just in case
            if (!$googleUser->email) {
                return redirect()->route('login')
                    ->with('error', 'Unable to retrieve email from Google account. Please try again or use regular login.');
            }

            // Check if user already exists in users table (email is NOT encrypted, can query directly)
            $user = User::where('email', strtolower($googleUser->email))
                ->orWhere(function($query) use ($googleUser) {
                    $query->where('social_id', $googleUser->id)
                          ->where('social_provider', 'google');
                })
                ->first();

            if (!$user) {
                // Create new user if not found
                // Get name from Google - try name first, then email as fallback
                $googleName = $googleUser->name;
                
                // If name is not available, use email username or default
                if (empty($googleName)) {
                    $emailParts = explode('@', $googleUser->email);
                    $googleName = $emailParts[0] ?? 'Google User';
                }
                
                // Split name into first and last name
                $nameParts = explode(' ', trim($googleName), 2);
                $firstName = $nameParts[0] ?? 'Google';
                $lastName = $nameParts[1] ?? 'User';
                
                // If we only got one part (like a username), use it as first name
                if (count($nameParts) === 1) {
                    $firstName = $nameParts[0];
                    $lastName = ''; // Will be set to a default if empty is not allowed
                }
                
                // Ensure we have valid names (some databases might not allow empty strings)
                if (empty($firstName)) {
                    $firstName = 'Google';
                }
                if (empty($lastName)) {
                    $lastName = 'User';
                }

                // Generate unique phone number (since it's required and unique)
                $phone = $this->generateUniquePhone();

                // Create user with status='pending_approval' and profile_completed=false
                $user = User::create([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'name' => $googleName,
                    'email' => strtolower($googleUser->email),
                    'social_id' => (string)$googleUser->id,
                    'social_provider' => 'google',
                    'phone' => $phone,
                    'password' => Hash::make(Str::random(32)),
                    'role' => 'user',
                    'status' => 'pending_approval', // Must be approved by admin
                    'profile_completed' => false, // Must complete application form
                    'email_verified_at' => now(), // Google emails are verified
                    'balance' => 0,
                    'balance_lbp' => 0,
                    'preferred_currency' => 'USD',
                    // Set default values for required fields
                    'gender' => 'male',
                    'dob' => '1990-01-01',
                    'city' => 'Unknown',
                    'country' => 'Lebanon',
                    'id_type' => 'national_id',
                    'id_number' => '',
                    'id_front_path' => '',
                ]);
            } else {
                // User exists, update social info if not set
                if (!$user->social_id) {
                    $user->update([
                        'social_id' => $googleUser->id,
                        'social_provider' => 'google',
                    ]);
                }
            }
            
            // Log the user in
            Auth::login($user);
            
            // Force session regeneration to prevent session fixation
            request()->session()->regenerate(true);
            
            // Update last login
            $user->update(['last_login_at' => now()]);
            
            // Redirect based on logic
            return $this->redirectAfterLogin($user);

        } catch (\Exception $e) {
            \Log::error('Google OAuth Error: ' . $e->getMessage());
            \Log::error('Google OAuth Error Stack: ' . $e->getTraceAsString());
            
            // For debugging - show more detailed error
            $errorMessage = 'Failed to login with Google. ';
            if (str_contains($e->getMessage(), 'Invalid credentials')) {
                $errorMessage .= 'Invalid Google credentials. Please check your .env file.';
            } elseif (str_contains($e->getMessage(), 'redirect_uri_mismatch')) {
                $errorMessage .= 'Callback URL mismatch. Please check your Google OAuth app settings.';
            } else {
                $errorMessage .= 'Error: ' . $e->getMessage();
            }
            
            return redirect()->route('login')
                ->with('error', $errorMessage);
        }
    }

    /**
     * Generate a unique phone number for Google users.
     */
    private function generateUniquePhone(): string
    {
        do {
            // Generate a random phone number
            $phone = '961' . rand(1000000, 9999999); // Lebanon format
        } while (User::where('phone', $phone)->exists());

        return $phone;
    }

    /**
     * Redirect user after login based on profile completion and status.
     */
    private function redirectAfterLogin($user)
    {
        // Always redirect to dashboard (even if pending or incomplete)
        // Dashboard will show banners and middleware will block actions
        
        // If inactive → inactive.account
        if ($user->status === 'inactive') {
            return redirect()->route('inactive.account')
                ->with('error', 'Your account is inactive. Please contact support.');
        }

        // If rejected or blocked → account.blocked
        if (in_array($user->status, ['rejected', 'blocked'])) {
            return redirect()->route('account.blocked')
                ->with('error', 'Your account has been ' . $user->status . '. Please contact support.');
        }

        // Redirect to dashboard (will show banners if pending/incomplete)
        return redirect()->route('dashboard');
    }

}

