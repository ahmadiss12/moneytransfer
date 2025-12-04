<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminUserController extends Controller
{
    use AuthorizesRequests;

    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
        // Authorization check: Only admins can view user list
        try {
            $this->authorize('viewAny', User::class);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            Log::channel('custom')->warning('Unauthorized user list access attempt', [
                'user_id' => auth()->id(),
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. Only admins can view user list.');
        }
        
        $query = User::where('role', 'user');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $users = $query->latest()->paginate(15);
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Display the specified user.
     */
    public function show(Request $request, $encryptedId)
    {
        // Decrypt the user ID from URL
        try {
            $id = decryptId($encryptedId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Log URL tampering attempt
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted user ID', [
                'user_id' => auth()->id(),
                'encrypted_value' => $encryptedId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted user ID access attempt', [
                'encrypted_value' => $encryptedId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $user = User::findOrFail($id);
        
        // Authorization check: Only admins can view user details
        try {
            $this->authorize('view', $user);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            Log::channel('custom')->warning('Unauthorized user view attempt', [
                'user_id' => auth()->id(),
                'target_user_id' => $id,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. Only admins can view user details.');
        }
        
        if ($user->role !== 'user') {
            return redirect()->route('admin.users.index')
                ->with('error', 'User not found.');
        }
        
        return view('admin.users.show', compact('user'));
    }

    /**
     * Delete a user.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role !== 'user') {
            return redirect()->back()
                ->with('error', 'Cannot delete this user.');
        }
        
        // Check if user has any transfers
        if ($user->sentTransfers()->count() > 0 || $user->receivedTransfers()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete user with existing transfers. Please deactivate instead.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Deactivate a user.
     */
    public function deactivate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Authorization check: Only admins can manage user status
        try {
            $this->authorize('manageStatus', $user);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            Log::channel('custom')->warning('Unauthorized user deactivation attempt', [
                'user_id' => auth()->id(),
                'target_user_id' => $id,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. Only admins can manage user status.');
        }
        
        if ($user->role !== 'user') {
            return redirect()->back()
                ->with('error', 'Cannot deactivate this user.');
        }
        
        $user->update(['status' => 'blocked']);
        
        return redirect()->back()
            ->with('success', 'User deactivated successfully.');
    }

    /**
     * Activate a user.
     */
    public function activate(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Authorization check: Only admins can manage user status
        try {
            $this->authorize('manageStatus', $user);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            Log::channel('custom')->warning('Unauthorized user activation attempt', [
                'user_id' => auth()->id(),
                'target_user_id' => $id,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. Only admins can manage user status.');
        }
        
        if ($user->role !== 'user') {
            return redirect()->back()
                ->with('error', 'Cannot activate this user.');
        }
        
        $user->update(['status' => 'active']);
        
        return redirect()->back()
            ->with('success', 'User activated successfully.');
    }
}

