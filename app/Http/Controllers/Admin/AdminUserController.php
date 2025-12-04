<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index(Request $request)
    {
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
    public function show($id)
    {
        $user = User::findOrFail($id);
        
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
    public function deactivate($id)
    {
        $user = User::findOrFail($id);
        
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
    public function activate($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role !== 'user') {
            return redirect()->back()
                ->with('error', 'Cannot activate this user.');
        }
        
        $user->update(['status' => 'active']);
        
        return redirect()->back()
            ->with('success', 'User activated successfully.');
    }
}

