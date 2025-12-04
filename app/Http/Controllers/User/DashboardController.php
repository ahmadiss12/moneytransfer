<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_sent' => 0,
            'total_received' => 0,
            'total_beneficiaries' => 0,
            'pending_transfers' => 0,
            'completed_transfers' => 0,
        ];
        
        $recentTransfers = collect([]);
        $recentBeneficiaries = collect([]);
        $profileCompleted = auth()->user()->profile_completed ?? false;
        
        return view('user.dashboard', compact('stats', 'recentTransfers', 'recentBeneficiaries', 'profileCompleted'));
    }
}

