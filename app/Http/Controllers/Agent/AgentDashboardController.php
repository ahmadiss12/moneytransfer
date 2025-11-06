<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AgentDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_transfers' => 0,
            'pending_transfers' => 0,
            'completed_transfers' => 0,
            'total_commission' => 0,
            'account_balance' => 0,
            'today_transfers' => 0,
            'month_revenue' => 0,
        ];
        
        $recentTransfers = collect([]);
        $agent = null;
        
        return view('agent.dashboard', compact('stats', 'recentTransfers', 'agent'));
    }
}

