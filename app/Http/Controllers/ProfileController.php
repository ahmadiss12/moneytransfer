<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        
        // Redirect agents to their agent profile
        if ($user->role === 'agent') {
            return redirect()->route('agent.profile.edit');
        }
        
        // Redirect admins if they have a specific admin profile route
        if ($user->role === 'admin') {
            // You can add admin profile route here if needed
            // return redirect()->route('admin.profile.edit');
        }
        
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        // Authorization check: Ensure user can only update their own profile
        try {
            $this->authorize('update', $user);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            // Log unauthorized access attempt
            Log::channel('custom')->warning('Unauthorized profile update attempt', [
                'user_id' => Auth::id(),
                'target_user_id' => $user?->id,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. You can only update your own profile.');
        }
        
        // Only allow updating non-sensitive fields
        $validated = $request->validated();
        
        // Explicitly prevent mass assignment of sensitive fields
        $allowedFields = array_intersect_key($validated, array_flip([
            'name', 'first_name', 'last_name', 'gender', 'email', 'phone',
            'dob', 'city', 'country', 'address', 'preferred_currency'
        ]));
        
        $user->fill($allowedFields);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
