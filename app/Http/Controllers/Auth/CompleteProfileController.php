<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class CompleteProfileController extends Controller
{
    /**
     * Show the complete profile form.
     */
    public function show(): View
    {
        $user = Auth::user();

        // If already completed, redirect to dashboard
        if ($user->profile_completed) {
            return redirect()->route('dashboard')
                ->with('success', 'Your profile is already completed.');
        }

        return view('auth.complete-profile', ['user' => $user]);
    }

    /**
     * Handle profile completion submission.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Rate limiting
        $throttleKey = 'complete-profile:' . $user->id . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Too many submission attempts. Please try again in ' . ceil($seconds / 60) . ' minutes.']);
        }

        // Validation rules
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'id_number' => 'required|string|max:255',
            'id_front_image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
            'id_back_image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
            'selfie_image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        try {
            // Upload ID front image
            $idFrontPath = SecureUploadService::upload(
                $request->file('id_front_image'),
                'id-documents'
            );

            // Upload ID back image
            $idBackPath = SecureUploadService::upload(
                $request->file('id_back_image'),
                'id-documents'
            );

            // Upload selfie
            $selfiePath = SecureUploadService::upload(
                $request->file('selfie_image'),
                'selfies'
            );

            // Calculate age from DOB
            $dob = \Carbon\Carbon::parse($validated['dob']);
            $age = $dob->age;

            // Split name into first_name and last_name
            $nameParts = explode(' ', trim($validated['name']), 2);
            $firstName = $nameParts[0];
            $lastName = isset($nameParts[1]) ? $nameParts[1] : '';

            // Update user with profile data
            $user->update([
                'name' => $validated['name'],
                'first_name' => $firstName,
                'last_name' => $lastName,
                'gender' => $validated['gender'],
                'dob' => $validated['dob'],
                'id_number' => $validated['id_number'],
                'id_front_path' => $idFrontPath,
                'id_back_path' => $idBackPath,
                'selfie_path' => $selfiePath,
                'profile_completed' => true,
                'status' => 'pending_approval', // Set status to pending_approval - admin must approve
            ]);

            // Clear rate limiter
            RateLimiter::clear($throttleKey);

            // Redirect to pending approval page
            return redirect()->route('pending.approval')
                ->with('success', 'Profile completed successfully! Please wait for admin approval to access all features.');
        } catch (\Exception $e) {
            RateLimiter::hit($throttleKey);
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Failed to upload files: ' . $e->getMessage()]);
        }
    }
}
