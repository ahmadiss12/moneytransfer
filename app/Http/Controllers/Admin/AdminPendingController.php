<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserRequest;
use App\Models\User;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminPendingController extends Controller
{
    /**
     * Display a listing of pending requests.
     */
    public function index(Request $request)
    {
        $type = $request->query('type', 'all'); // 'user', 'agent', or 'all'
        
        // Show ALL requests except approved/rejected
        $query = UserRequest::whereNotIn('status', ['approved', 'rejected']);
        
        if ($type === 'user') {
            $query->where('account_type', 'user');
        } elseif ($type === 'agent') {
            $query->where('account_type', 'agent');
        }
        
        $pendingRequests = $query->latest()->paginate(15);
        
        // Calculate validation for each request to show in list
        foreach ($pendingRequests as $request) {
            $request->validation = $this->validateRequest($request);
        }
        
        return view('admin.pending.index', compact('pendingRequests', 'type'));
    }

    /**
     * Display the specified pending request.
     */
    public function show($id)
    {
        $userRequest = UserRequest::findOrFail($id);
        
        // Allow viewing any request (even if already processed, for reference)
        // But only allow approve/reject if not already processed
        if (in_array($userRequest->status, ['approved', 'rejected'])) {
            // Still show but with read-only message
        }
        
        // Check for missing required fields
        $validation = $this->validateRequest($userRequest);
        
        return view('admin.pending.show', compact('userRequest', 'validation'));
    }

    /**
     * Approve a pending request and create user/agent.
     */
    public function approve($id)
    {
        $userRequest = UserRequest::findOrFail($id);
        
        // Only allow approving requests that are not already processed
        if (in_array($userRequest->status, ['approved', 'rejected'])) {
            return redirect()->back()
                ->with('error', 'This request has already been processed.');
        }
        
        // Validate all required fields are present - this is the only requirement
        $validation = $this->validateRequest($userRequest);
        if (!$validation['is_complete']) {
            return redirect()->back()
                ->with('error', 'Cannot approve: Missing required information. Please check all fields.');
        }
        
        DB::beginTransaction();
        try {
            // Create user
            $user = User::create([
                'first_name' => $userRequest->first_name,
                'last_name' => $userRequest->last_name,
                'email' => $userRequest->email,
                'phone' => $userRequest->phone,
                'password' => $userRequest->password, // Already hashed
                'gender' => $userRequest->gender,
                'dob' => $userRequest->dob,
                'city' => $userRequest->city,
                'country' => $userRequest->country ?? 'Lebanon',
                'address' => $userRequest->address,
                'id_type' => $userRequest->id_type,
                'id_number' => $userRequest->id_number,
                'id_front_path' => $userRequest->id_front_path,
                'id_back_path' => $userRequest->id_back_path,
                'selfie_path' => $userRequest->selfie_path,
                'role' => $userRequest->account_type,
                'status' => 'active',
                'email_verified_at' => $userRequest->email_verified ? now() : null,
                // Transfer social login info if present
                'social_id' => $userRequest->social_id,
                'social_provider' => $userRequest->social_provider,
            ]);
            
            // If agent, create agent record
            if ($userRequest->account_type === 'agent') {
                // Convert working hours from datetime to time if needed
                $workingHoursStart = $userRequest->working_hours_start;
                $workingHoursEnd = $userRequest->working_hours_end;
                
                if ($workingHoursStart instanceof \DateTime) {
                    $workingHoursStart = $workingHoursStart->format('H:i:s');
                }
                if ($workingHoursEnd instanceof \DateTime) {
                    $workingHoursEnd = $workingHoursEnd->format('H:i:s');
                }
                
                Agent::create([
                    'user_id' => $user->id,
                    'store_name' => $userRequest->store_name,
                    'address' => $userRequest->address,
                    'latitude' => $userRequest->latitude,
                    'longitude' => $userRequest->longitude,
                    'working_hours_start' => $workingHoursStart,
                    'working_hours_end' => $workingHoursEnd,
                    'commission_rate' => $userRequest->commission_rate ?? 2.50,
                    'owner_id_type' => $userRequest->id_type, // Using same ID type
                    'owner_id_number' => $userRequest->id_number,
                    'owner_id_front_path' => $userRequest->id_front_path,
                    'owner_id_back_path' => $userRequest->id_back_path,
                ]);
            }
            
            // DELETE the user_request after successful creation
            $accountType = $userRequest->account_type;
            $userRequest->delete();
            
            DB::commit();
            
            return redirect()->route('admin.pending.index', ['type' => $accountType])
                ->with('success', ucfirst($accountType) . ' approved and moved to ' . ($accountType === 'agent' ? 'agents' : 'users') . ' table successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Failed to approve: ' . $e->getMessage());
        }
    }

    /**
     * Reject a pending request.
     */
    public function reject($id, Request $request)
    {
        $userRequest = UserRequest::findOrFail($id);
        
        // Only allow rejecting requests that are not already processed
        if (in_array($userRequest->status, ['approved', 'rejected'])) {
            return redirect()->back()
                ->with('error', 'This request has already been processed.');
        }
        
        // Store account type before deletion
        $accountType = $userRequest->account_type;
        $rejectionReason = $request->input('rejection_reason');
        
        // DELETE the user_request
        $userRequest->delete();
        
        return redirect()->route('admin.pending.index', ['type' => $accountType])
            ->with('success', ucfirst($accountType) . ' request rejected and removed from pending list.');
    }

    /**
     * Validate if all required fields are present.
     */
    private function validateRequest(UserRequest $userRequest): array
    {
        $missing = [];
        $complete = true;
        
        // Required for all account types
        $requiredFields = [
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'gender' => 'Gender',
            'dob' => 'Date of Birth',
            'city' => 'City',
            'country' => 'Country',
            'address' => 'Address',
            'id_type' => 'ID Type',
            'id_number' => 'ID Number',
            'id_front_path' => 'ID Front Photo',
            'selfie_path' => 'Selfie Photo',
        ];
        
        foreach ($requiredFields as $field => $label) {
            if (empty($userRequest->$field)) {
                $missing[] = $label;
                $complete = false;
            }
        }
        
        // ID back is required for national_id
        if ($userRequest->id_type === 'national_id' && empty($userRequest->id_back_path)) {
            $missing[] = 'ID Back Photo (required for National ID)';
            $complete = false;
        }
        
        // Additional requirements for agents
        if ($userRequest->account_type === 'agent') {
            $agentRequired = [
                'store_name' => 'Store Name',
                'latitude' => 'Latitude',
                'longitude' => 'Longitude',
                'working_hours_start' => 'Working Hours Start',
                'working_hours_end' => 'Working Hours End',
            ];
            
            foreach ($agentRequired as $field => $label) {
                if (empty($userRequest->$field)) {
                    $missing[] = $label;
                    $complete = false;
                }
            }
        }
        
        return [
            'is_complete' => $complete,
            'missing_fields' => $missing,
        ];
    }
}

