<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Agent;
use Illuminate\Http\Request;

class AdminAgentController extends Controller
{
    /**
     * Display a listing of agents.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'agent')->with('agent');
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhereHas('agent', function($agentQuery) use ($search) {
                      $agentQuery->where('store_name', 'like', "%{$search}%");
                  });
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $agents = $query->latest()->paginate(15);
        
        return view('admin.agents.index', compact('agents'));
    }

    /**
     * Display the specified agent.
     */
    public function show($id)
    {
        $user = User::with('agent')->findOrFail($id);
        
        if ($user->role !== 'agent') {
            return redirect()->route('admin.agents.index')
                ->with('error', 'Agent not found.');
        }
        
        return view('admin.agents.show', compact('user'));
    }

    /**
     * Delete an agent.
     */
    public function destroy($id)
    {
        $user = User::with('agent')->findOrFail($id);
        
        if ($user->role !== 'agent') {
            return redirect()->back()
                ->with('error', 'Cannot delete this agent.');
        }
        
        // Check if agent has any transfers
        if ($user->agent && $user->agent->transfers()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Cannot delete agent with existing transfers. Please deactivate instead.');
        }
        
        // Delete agent record first (if exists)
        if ($user->agent) {
            $user->agent->delete();
        }
        
        // Then delete user
        $user->delete();
        
        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent deleted successfully.');
    }

    /**
     * Deactivate an agent.
     */
    public function deactivate($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role !== 'agent') {
            return redirect()->back()
                ->with('error', 'Cannot deactivate this agent.');
        }
        
        $user->update(['status' => 'blocked']);
        
        return redirect()->back()
            ->with('success', 'Agent deactivated successfully.');
    }

    /**
     * Activate an agent.
     */
    public function activate($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->role !== 'agent') {
            return redirect()->back()
                ->with('error', 'Cannot activate this agent.');
        }
        
        $user->update(['status' => 'active']);
        
        return redirect()->back()
            ->with('success', 'Agent activated successfully.');
    }
}

