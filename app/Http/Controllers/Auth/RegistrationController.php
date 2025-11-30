<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\EmailVerificationMail;
use App\Models\UserRequest;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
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
    public function storeStep1(Request $request): RedirectResponse
    {
        // Base validation rules (same for both user and agent)
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email', 'unique:user_requests,email'],
            'phone_number' => ['required', 'string', 'starts_with:+961', 'max:20', 'unique:users,phone', 'unique:user_requests,phone'],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
            'account_type' => 'required|in:user,agent',
        ]);

        // Create user request
        $userRequest = UserRequest::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'email'      => strtolower($validated['email']), // Ensure lowercase
            'phone'      => $validated['phone_number'], // Map phone_number to phone column
            'password'   => Hash::make($validated['password']),
            'account_type' => $validated['account_type'],
            'email_verified' => false,
            'status' => 'email_pending',
        ]);

        // Generate token
        $token = Str::random(64);

        $userRequest->update([
            'email_verification_token' => $token,
            'email_verification_expires' => now()->addHours(1),
        ]);

        // Send email
        Mail::to($userRequest->email)->send(new EmailVerificationMail($userRequest, $token));

        return redirect()->route('verify.email.sent');
    }

    /**
     * Handle email verification link.
     */
    public function verifyEmail($token): RedirectResponse
    {
        $userRequest = UserRequest::where('email_verification_token', $token)->first();

        if (!$userRequest) {
            abort(404, "Invalid verification token.");
        }

        if ($userRequest->email_verification_expires < now()) {
            return redirect()->route('verify.email.sent')
                ->withErrors(['expired' => 'Your verification link has expired.']);
        }

        // Mark verified
        $userRequest->update([
            'email_verified' => true,
            'status' => 'kyc_pending',
            'email_verification_token' => null,
        ]);

        return redirect()->route('register.kyc', ['id' => $userRequest->id]);
    }

    /**
     * Show the KYC form.
     */
    public function showKyc(Request $request): View
    {
        $id = $request->query('id');
        
        if (!$id) {
            abort(404, 'Invalid request.');
        }

        $userRequest = UserRequest::findOrFail($id);

        // Verify email is verified and status is kyc_pending
        if (!$userRequest->email_verified || $userRequest->status !== 'kyc_pending') {
            abort(403, 'You must verify your email first.');
        }

        return view('auth.register-kyc', ['userRequest' => $userRequest]);
    }

    /**
     * Handle KYC form submission.
     */
    public function storeKyc(Request $request): RedirectResponse
    {
        // Validate request_id first
        $request->validate([
            'id' => ['required', 'exists:user_requests,id'],
            'request_id' => ['nullable', 'exists:user_requests,id'], // Optional, for compatibility
        ]);

        $id = $request->input('id');
        $userRequest = UserRequest::findOrFail($id);

        // Verify email is verified and status is kyc_pending
        if (!$userRequest->email_verified || $userRequest->status !== 'kyc_pending') {
            abort(403, 'You must verify your email first.');
        }

        // Base validation rules for KYC
        $validated = $request->validate([
            'gender' => 'required|in:male,female',
            'dob' => ['required', 'date', 'before_or_equal:' . now()->subYears(18)->format('Y-m-d')],
            'city' => 'required|string|max:100',
            'country' => ['required', 'string', 'in:Lebanon'],
            'address' => 'required|string|max:500',
            'id_type' => 'required|in:national_id,passport',
            'id_number' => 'required|string|max:255',
            'id_front_image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
            'id_back_image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
            'selfie_image' => 'required|image|mimes:jpeg,png,jpg|max:10240',
            'proof_of_address_image' => 'nullable|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        // Validate ID back image if national_id
        if ($validated['id_type'] === 'national_id' && !$request->hasFile('id_back_image')) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['id_back_image' => 'ID back image is required for National ID.']);
        }

        try {
            // Upload ID front image
            $idFrontPath = SecureUploadService::upload(
                $request->file('id_front_image'),
                'id-documents'
            );

            // Upload ID back image if provided
            $idBackPath = null;
            if ($request->hasFile('id_back_image')) {
                $idBackPath = SecureUploadService::upload(
                    $request->file('id_back_image'),
                    'id-documents'
                );
            }

            // Upload selfie if provided
            $selfiePath = null;
            if ($request->hasFile('selfie_image')) {
                $selfiePath = SecureUploadService::upload(
                    $request->file('selfie_image'),
                    'selfies'
                );
            }

            // Upload proof of address if provided
            $proofOfAddressPath = null;
            if ($request->hasFile('proof_of_address_image')) {
                $proofOfAddressPath = SecureUploadService::upload(
                    $request->file('proof_of_address_image'),
                    'proof-of-address'
                );
            }

            // Update user request with KYC data
            // Force country to Lebanon (ignore user input)
            $userRequest->update([
                'gender' => $validated['gender'],
                'dob' => $validated['dob'],
                'city' => $validated['city'],
                'country' => 'Lebanon', // Force country to Lebanon
                'address' => $validated['address'],
                'id_type' => $validated['id_type'],
                'id_number' => $validated['id_number'],
                'id_front_path' => $idFrontPath,
                'id_back_path' => $idBackPath,
                'selfie_path' => $selfiePath,
                'proof_of_address_path' => $proofOfAddressPath,
                'status' => 'pending_admin_approval',
            ]);

            return redirect()->route('pending.approval');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Failed to upload files: ' . $e->getMessage()]);
        }
    }
}

