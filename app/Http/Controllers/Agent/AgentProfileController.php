<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AgentProfileController extends Controller
{
    /**
     * Display the agent's profile form
     */
    public function edit()
    {
        $user = Auth::user();
        $agent = $user->agent;
        
        return view('agent.profile.edit', compact('user', 'agent'));
    }
    
    /**
     * Update the agent's profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'preferred_currency' => ['nullable', 'string', 'in:USD,LBP'],
            'current_password' => ['nullable', 'required_with:password'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);
        
        // Update user info
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        
        if (isset($validated['phone'])) {
            $user->phone = $validated['phone'];
        }
        
        if (isset($validated['preferred_currency'])) {
            $user->preferred_currency = $validated['preferred_currency'];
        }
        
        // Update password if provided
        if (isset($validated['password'])) {
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $user->password = Hash::make($validated['password']);
        }
        
        // If email changed, reset verification
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }
        
        // Get old values for logging
        $oldValues = [
            'name' => $user->getOriginal('name'),
            'email' => $user->getOriginal('email'),
            'phone' => $user->getOriginal('phone'),
            'preferred_currency' => $user->getOriginal('preferred_currency'),
        ];
        
        $user->save();
        
        // Get new values for logging
        $newValues = [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'preferred_currency' => $user->preferred_currency,
        ];
        
        // Log profile update
        AuditLog::log(
            'profile_updated',
            $user,
            $oldValues,
            $newValues,
            "Profile updated: " . implode(', ', array_filter([
                $oldValues['name'] !== $newValues['name'] ? "Name: {$oldValues['name']} → {$newValues['name']}" : null,
                $oldValues['email'] !== $newValues['email'] ? "Email: {$oldValues['email']} → {$newValues['email']}" : null,
                $oldValues['phone'] !== $newValues['phone'] ? "Phone: {$oldValues['phone']} → {$newValues['phone']}" : null,
                $oldValues['preferred_currency'] !== $newValues['preferred_currency'] ? "Currency: {$oldValues['preferred_currency']} → {$newValues['preferred_currency']}" : null,
            ]))
        );
        
        return redirect()->route('agent.profile.edit')
            ->with('success', 'Profile updated successfully.');
    }
    
    /**
     * Update preferred currency
     */
    public function updateCurrency(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'currency' => ['required', 'string', 'in:USD,LBP'],
        ]);
        
        $oldCurrency = $user->preferred_currency;
        $user->preferred_currency = $validated['currency'];
        $user->save();
        
        // Log currency preference update
        AuditLog::log(
            'currency_preference_updated',
            $user,
            ['preferred_currency' => $oldCurrency],
            ['preferred_currency' => $user->preferred_currency],
            "Currency preference changed: {$oldCurrency} → {$user->preferred_currency}"
        );
        
        return response()->json([
            'success' => true,
            'message' => 'Currency preference updated successfully.',
            'currency' => $user->preferred_currency,
            'balance' => $user->getCurrentBalance(),
        ]);
    }
}

