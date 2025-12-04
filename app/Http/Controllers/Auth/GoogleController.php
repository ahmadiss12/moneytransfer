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

            // Check if user already exists in users table (approved)
            $user = User::where('email', $googleUser->email)
                ->orWhere(function($query) use ($googleUser) {
                    $query->where('social_id', $googleUser->id)
                          ->where('social_provider', 'google');
                })
                ->first();

            if ($user) {
                // User already exists and is approved, log them in
                // Update social info if not set
                if (!$user->social_id) {
                    $user->update([
                        'social_id' => $googleUser->id,
                        'social_provider' => 'google',
                    ]);
                }
                
                Auth::login($user);
                
                // Force session regeneration to prevent session fixation
                request()->session()->regenerate(true);
                
                // Update last login
                $user->update(['last_login_at' => now()]);
                
                // Redirect based on user role
                return $this->redirectToDashboard($user);
            }

            // Check if user request already exists (pending approval)
            $existingRequest = UserRequest::where(function($query) use ($googleUser) {
                $query->where('email', $googleUser->email)
                      ->orWhere(function($q) use ($googleUser) {
                          $q->where('social_id', (string)$googleUser->id)
                            ->where('social_provider', 'google');
                      });
            })
            ->whereNotIn('status', ['approved', 'rejected'])
            ->first();

            if ($existingRequest) {
                // Request already exists and is pending, redirect to pending approval page
                return redirect()->route('pending.approval')
                    ->with('info', 'Your registration request is already pending admin approval.');
            }

            // Create new user request (not approved yet)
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
            $phone = $this->generateUniquePhoneForRequest();

            // Create user request with minimal required data
            // Since Google email is verified, we skip email verification step
            // and go directly to pending_admin_approval status
            UserRequest::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => strtolower($googleUser->email),
                'social_id' => (string)$googleUser->id, // Store Google ID
                'social_provider' => 'google', // Store provider
                'phone' => $phone,
                'password' => Hash::make(Str::random(32)), 
                'account_type' => 'user', // Default to user for Google OAuth
                'email_verified' => true, // Google emails are verified
                'status' => 'pending_admin_approval', // Skip email and KYC, go straight to admin approval
                // Set default values for required fields (can be updated by admin or user later)
                'gender' => 'male',
                'dob' => '1990-01-01',
                'city' => 'Unknown',
                'country' => 'Lebanon',
                'id_type' => 'national_id',
                'id_number' => 'GOOGLE_' . $googleUser->id, // Placeholder
                'id_front_path' => '', // Empty, needs to be uploaded
            ]);

            // Redirect to pending approval page
            return redirect()->route('pending.approval')
                ->with('success', 'Your registration request has been submitted. Please wait for admin approval.');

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
     * Generate a unique phone number for Google users (checking both users and user_requests).
     */
    private function generateUniquePhoneForRequest(): string
    {
        do {
            // Generate a random phone number
            $phone = '961' . rand(1000000, 9999999); // Lebanon format
        } while (
            User::where('phone', $phone)->exists() || 
            UserRequest::where('phone', $phone)->exists()
        );

        return $phone;
    }

    /**
     * Redirect user to appropriate dashboard based on role.
     */
    private function redirectToDashboard($user)
    {
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'agent':
                return redirect()->route('agent.dashboard');
            case 'user':
            default:
                return redirect()->route('user.dashboard');
        }
    }
}

