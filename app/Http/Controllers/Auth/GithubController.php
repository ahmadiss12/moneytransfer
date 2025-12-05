<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GithubController extends Controller
{
    /**
     * Redirect the user to GitHub OAuth page.
     */
    public function redirect()
    {
        return Socialite::driver('github')->redirect();
    }

    /**
     * Handle the callback from GitHub.
     */
    public function callback()
    {
        try {
            $githubUser = Socialite::driver('github')->user();

            // GitHub might not provide email if user hasn't made it public
            if (!$githubUser->email) {
                return redirect()->route('login')
                    ->with('error', 'GitHub account email is not public. Please make your email public in GitHub settings or use regular login.');
            }

            // Check if user already exists in users table (approved)
            $user = User::where('email', $githubUser->email)
                ->orWhere(function($query) use ($githubUser) {
                    $query->where('social_id', $githubUser->id)
                          ->where('social_provider', 'github');
                })
                ->first();

            if ($user) {
                // User already exists and is approved, log them in
                // Update social info if not set
                if (!$user->social_id) {
                    $user->update([
                        'social_id' => $githubUser->id,
                        'social_provider' => 'github',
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

            // Create User directly (not UserRequest) - OAuth users can access dashboard but actions are blocked
            // Get name from GitHub - try name first, then nickname/login as fallback
            $githubName = $githubUser->name;
            
            // If name is not available, use nickname (username) or login
            if (empty($githubName)) {
                $githubName = $githubUser->nickname ?? $githubUser->login ?? 'GitHub User';
            }
            
            // Split name into first and last name
            $nameParts = explode(' ', trim($githubName), 2);
            $firstName = $nameParts[0] ?? 'GitHub';
            $lastName = $nameParts[1] ?? 'User';
            
            // If we only got one part (like a username), use it as first name and leave last name as empty
            if (count($nameParts) === 1) {
                $firstName = $nameParts[0];
                $lastName = ''; // Will be set to a default if empty is not allowed
            }
            
            // Ensure we have valid names (some databases might not allow empty strings)
            if (empty($firstName)) {
                $firstName = 'GitHub';
            }
            if (empty($lastName)) {
                $lastName = 'User';
            }

            // Generate unique phone number (since it's required and unique)
            $phone = $this->generateUniquePhoneForRequest();

            // Create User directly with pending_approval status
            // User can access dashboard but actions will be blocked by middleware
            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'name' => $githubName,
                'email' => strtolower($githubUser->email),
                'social_id' => (string)$githubUser->id,
                'social_provider' => 'github',
                'phone' => $phone,
                'password' => Hash::make(Str::random(32)), // Random password since they use GitHub
                'role' => 'user',
                'status' => 'pending_approval', // Pending admin approval
                'profile_completed' => false, // Profile not completed yet
                'email_verified_at' => now(), // GitHub emails are verified
                // Set default values for required fields (can be updated by user later)
                'gender' => 'male',
                'dob' => '1990-01-01',
                'city' => 'Unknown',
                'country' => 'Lebanon',
                'id_type' => 'national_id',
                'id_number' => 'GITHUB_' . $githubUser->id, // Placeholder
                'balance' => 0,
                'balance_lbp' => 0,
            ]);

            // Log the user in
            Auth::login($user);
            
            // Force session regeneration to prevent session fixation
            request()->session()->regenerate(true);
            
            // Update last login
            $user->update(['last_login_at' => now()]);

            // Redirect to dashboard (actions will be blocked by middleware until approved)
            return redirect()->route('dashboard')
                ->with('info', 'Welcome! Your account is pending admin approval. You can view your dashboard but actions are disabled until approval.');

        } catch (\Exception $e) {
            \Log::error('GitHub OAuth Error: ' . $e->getMessage());
            \Log::error('GitHub OAuth Error Stack: ' . $e->getTraceAsString());
            
            // For debugging - show more detailed error
            $errorMessage = 'Failed to login with GitHub. ';
            if (str_contains($e->getMessage(), 'Invalid credentials')) {
                $errorMessage .= 'Invalid GitHub credentials. Please check your .env file.';
            } elseif (str_contains($e->getMessage(), 'redirect_uri_mismatch')) {
                $errorMessage .= 'Callback URL mismatch. Please check your GitHub OAuth app settings.';
            } else {
                $errorMessage .= 'Error: ' . $e->getMessage();
            }
            
            return redirect()->route('login')
                ->with('error', $errorMessage);
        }
    }

    /**
     * Generate a unique phone number for GitHub users (checking users table).
     */
    private function generateUniquePhoneForRequest(): string
    {
        do {
            // Generate a random phone number
            $phone = '961' . rand(1000000, 9999999); // Lebanon format
        } while (
            User::where('phone', $phone)->exists()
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
