<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => 0,
            'total_agents' => 0,
            'pending_agents' => 0,
            'total_transfers' => 0,
            'pending_transfers' => 0,
            'completed_transfers' => 0,
            'total_revenue' => 0,
            'today_transfers' => 0,
            'month_revenue' => 0,
        ];

        $recentTransfers = collect([]);
        $pendingAgents = collect([]);

        return view('admin.dashboard', compact('stats', 'recentTransfers', 'pendingAgents'));
    }
}

