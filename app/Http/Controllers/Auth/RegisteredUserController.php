<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserRequest;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $accountType = $request->input('account_type', 'user');
        
        if ($accountType === 'agent') {
            // Agent account validation
            $validated = $request->validate([
                'account_type' => ['required', 'in:user,agent'],
                'store_name' => ['required', 'string', 'max:255'],
                'agent_first_name' => ['required', 'string', 'max:255'],
                'agent_last_name' => ['required', 'string', 'max:255'],
                'gender' => ['required', 'in:male,female'],
                'agent_email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email', 'unique:user_requests,email'],
                'agent_phone_number' => ['required', 'string', 'starts_with:+961', 'max:20', 'unique:users,phone', 'unique:user_requests,phone'],
                'agent_dob' => ['required', 'date', 'before:' . now()->subYears(18)->toDateString()],
                'agent_city' => ['required', 'string', 'max:100'],
                'address' => ['required', 'string', 'max:500'],
                'latitude' => ['required', 'numeric', 'between:-90,90'],
                'longitude' => ['required', 'numeric', 'between:-180,180'],
                'working_hours_start' => ['required', 'date_format:H:i'],
                'working_hours_end' => ['required', 'date_format:H:i'],
                'owner_id_type' => ['required', 'in:national_id,passport'],
                'owner_id_number' => ['required', 'string', 'max:255'],
                'owner_id_front_image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
                'owner_id_back_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
                'agent_selfie_image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
                'agent_password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);
            
            // Validate owner ID back image if national_id
            if ($validated['owner_id_type'] === 'national_id' && !$request->hasFile('owner_id_back_image')) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['owner_id_back_image' => 'ID back image is required for National ID.']);
            }
            
            $userRequestData = [
                'account_type' => 'agent',
                'first_name' => $validated['agent_first_name'],
                'last_name' => $validated['agent_last_name'],
                'gender' => $validated['gender'],
                'email' => $validated['agent_email'] ?? null,
                'phone' => $validated['agent_phone_number'],
                'dob' => $validated['agent_dob'],
                'city' => $validated['agent_city'],
                'country' => 'Lebanon',
                // Use owner's ID as agent's ID (required by database)
                'id_type' => $validated['owner_id_type'],
                'id_number' => $validated['owner_id_number'],
                'store_name' => $validated['store_name'],
                'address' => $validated['address'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'working_hours_start' => $validated['working_hours_start'],
                'working_hours_end' => $validated['working_hours_end'],
                'owner_id_type' => $validated['owner_id_type'],
                'owner_id_number' => $validated['owner_id_number'],
                'commission_rate' => $request->input('commission_rate', 2.50),
                'password' => Hash::make($validated['agent_password']),
                'status' => 'pending',
            ];
            
            // Handle owner ID front image upload (use as both agent ID and owner ID)
            if ($request->hasFile('owner_id_front_image')) {
                try {
                    $path = SecureUploadService::upload($request->file('owner_id_front_image'), 'id_documents');
                    $userRequestData['id_front_path'] = $path; // Required by database
                    $userRequestData['owner_id_front_path'] = $path;
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['owner_id_front_image' => $e->getMessage()]);
                }
            }
            
            // Handle owner ID back image upload (if national_id)
            if ($request->hasFile('owner_id_back_image')) {
                try {
                    $path = SecureUploadService::upload($request->file('owner_id_back_image'), 'id_documents');
                    $userRequestData['id_back_path'] = $path; // Required by database if national_id
                    $userRequestData['owner_id_back_path'] = $path;
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['owner_id_back_image' => $e->getMessage()]);
                }
            } elseif ($validated['owner_id_type'] === 'passport') {
                $userRequestData['id_back_path'] = null;
                $userRequestData['owner_id_back_path'] = null;
            }
            
            // Handle selfie image upload
            if ($request->hasFile('agent_selfie_image')) {
                try {
                    $path = SecureUploadService::upload($request->file('agent_selfie_image'), 'selfies');
                    $userRequestData['selfie_path'] = $path;
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['agent_selfie_image' => $e->getMessage()]);
                }
            }
        } else {
            // User account validation
            $validated = $request->validate([
                'account_type' => ['required', 'in:user,agent'],
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
                'gender' => ['required', 'in:male,female'],
                'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email', 'unique:user_requests,email'],
                'phone_number' => ['required', 'string', 'starts_with:+961', 'max:20', 'unique:users,phone', 'unique:user_requests,phone'],
                'dob' => ['required', 'date', 'before:' . now()->subYears(18)->toDateString()],
                'city' => ['required', 'string', 'max:100'],
                'id_document_type' => ['required', 'in:national_id,passport'],
                'id_document_number' => ['required', 'string', 'max:255'],
                'id_front_image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
                'id_back_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
                'selfie_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:10240'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);
            
            // Validate ID back image if national_id
            if ($validated['id_document_type'] === 'national_id' && !$request->hasFile('id_back_image')) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['id_back_image' => 'ID back image is required for National ID.']);
            }
            
            $userRequestData = [
                'account_type' => 'user',
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'gender' => $validated['gender'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone_number'],
                'dob' => $validated['dob'],
                'city' => $validated['city'],
                'country' => 'Lebanon',
                'id_type' => $validated['id_document_type'],
                'id_number' => $validated['id_document_number'],
                'password' => Hash::make($validated['password']),
                'status' => 'pending',
            ];
            
            // Handle ID front image upload
            if ($request->hasFile('id_front_image')) {
                try {
                    $path = SecureUploadService::upload($request->file('id_front_image'), 'id_documents');
                    $userRequestData['id_front_path'] = $path;
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['id_front_image' => $e->getMessage()]);
                }
            }
            
            // Handle ID back image upload (if national_id)
            if ($request->hasFile('id_back_image')) {
                try {
                    $path = SecureUploadService::upload($request->file('id_back_image'), 'id_documents');
                    $userRequestData['id_back_path'] = $path;
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['id_back_image' => $e->getMessage()]);
                }
            } elseif ($validated['id_document_type'] === 'passport') {
                $userRequestData['id_back_path'] = null;
            }
            
            // Handle selfie image upload
            if ($request->hasFile('selfie_image')) {
                try {
                    $path = SecureUploadService::upload($request->file('selfie_image'), 'selfies');
                    $userRequestData['selfie_path'] = $path;
                } catch (\Exception $e) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['selfie_image' => $e->getMessage()]);
                }
            }
        }
        
        // Check if email or phone already exists in users table
        $existingUser = User::where(function($query) use ($userRequestData) {
            if (!empty($userRequestData['email'])) {
                $query->where('email', $userRequestData['email']);
            }
            $query->orWhere('phone', $userRequestData['phone']);
        })->first();
        
        if ($existingUser) {
            $field = !empty($userRequestData['email']) && $existingUser->email === $userRequestData['email'] ? 'email' : 'phone';
            return redirect()->back()
                ->withInput()
                ->withErrors([$field => "This {$field} is already registered."]);
        }
        
        // Check if email or phone already exists in user_requests with pending status
        $existingRequest = UserRequest::where(function($query) use ($userRequestData) {
            if (!empty($userRequestData['email'])) {
                $query->where('email', $userRequestData['email']);
            }
            $query->orWhere('phone', $userRequestData['phone']);
        })->where('status', 'pending')->first();
        
        if ($existingRequest) {
            $field = !empty($userRequestData['email']) && $existingRequest->email === $userRequestData['email'] ? 'email' : 'phone';
            return redirect()->back()
                ->withInput()
                ->withErrors([$field => "A registration request with this {$field} is already pending approval."]);
        }
        
        // Create the user request
        UserRequest::create($userRequestData);
        
        return redirect()->route('request-submitted');
    }
}
