<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Agent;
use App\Models\Transfer;
use App\Models\UserRequest;
use App\Models\Message;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminDashboardController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $admin = Auth::user();
        
        // Authorization check: Ensure user is an admin
        if (!$admin || !$admin->isAdmin()) {
            Log::channel('custom')->warning('Unauthorized admin dashboard access attempt', [
                'user_id' => $admin?->id,
                'role' => $admin?->role,
                'ip' => request()->ip(),
                'url' => request()->fullUrl(),
            ]);
            abort(403, 'Unauthorized. Only admins can access this dashboard.');
        }
        
        // Calculate statistics
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_agents' => User::where('role', 'agent')->count(),
            'pending_users' => UserRequest::where('account_type', 'user')
                ->whereNotIn('status', ['approved', 'rejected'])
                ->count(),
            'pending_agents' => UserRequest::where('account_type', 'agent')
                ->whereNotIn('status', ['approved', 'rejected'])
                ->count(),
            'total_transfers' => Transfer::count(),
            'pending_transfers' => Transfer::where('status', 'pending')->count(),
            'completed_transfers' => Transfer::where('status', 'completed')->count(),
            'total_revenue' => Transfer::where('status', 'completed')->sum('fee_amount'),
            'today_transfers' => Transfer::whereDate('created_at', today())->count(),
            'month_revenue' => Transfer::where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('fee_amount'),
            'unread_messages' => Message::where('to_user_id', $admin->id)
                ->where('is_read', false)
                ->count(),
        ];

        // Get recent transfers
        $recentTransfers = Transfer::with(['sender', 'beneficiary'])
            ->latest()
            ->limit(10)
            ->get();

        // Get pending agents (from user_requests) - show all except approved/rejected
        $pendingAgents = UserRequest::where('account_type', 'agent')
            ->whereNotIn('status', ['approved', 'rejected'])
            ->latest()
            ->limit(5)
            ->get();

        // Get pending users - show all except approved/rejected
        $pendingUsers = UserRequest::where('account_type', 'user')
            ->whereNotIn('status', ['approved', 'rejected'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTransfers', 'pendingAgents', 'pendingUsers'));
    }
}

