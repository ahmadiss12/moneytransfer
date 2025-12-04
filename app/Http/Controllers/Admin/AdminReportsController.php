<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Agent;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminReportsController extends Controller
{
    /**
     * Display reports and analytics.
     */
    public function index(Request $request)
    {
        // Date range filter
        $dateFrom = $request->input('date_from', now()->subMonths(1)->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        
        // User growth statistics
        $userGrowth = User::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count')
        )
        ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();
        
        // Agent growth statistics
        $agentGrowth = User::where('role', 'agent')
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            )
            ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        
        // Transfer statistics
        $transferStats = Transfer::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(CASE WHEN status = "completed" THEN fee_amount ELSE 0 END) as revenue'),
            DB::raw('SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_count')
        )
        ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
        ->groupBy('date')
        ->orderBy('date', 'asc')
        ->get();
        
        // Status breakdown
        $statusBreakdown = Transfer::select(
            'status',
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(fee_amount) as total_fees')
        )
        ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
        ->groupBy('status')
        ->get();
        
        // Top performing agents
        $topAgentsData = DB::table('agents')
            ->select(
                'agents.id',
                DB::raw('COUNT(transfers.id) as transfer_count'),
                DB::raw('COALESCE(SUM(CASE WHEN transfers.status = "completed" THEN transfers.fee_amount ELSE 0 END), 0) as revenue')
            )
            ->leftJoin('transfers', function($join) use ($dateFrom, $dateTo) {
                $join->on('agents.id', '=', 'transfers.agent_id')
                     ->whereBetween('transfers.created_at', [$dateFrom, $dateTo . ' 23:59:59']);
            })
            ->groupBy('agents.id')
            ->orderBy('transfer_count', 'desc')
            ->limit(10)
            ->get();
        
        // Load full agent models with relationships
        $topAgents = Agent::with('user')
            ->whereIn('id', $topAgentsData->pluck('id'))
            ->get()
            ->map(function($agent) use ($topAgentsData) {
                $data = $topAgentsData->firstWhere('id', $agent->id);
                $agent->transfer_count = $data->transfer_count ?? 0;
                $agent->revenue = $data->revenue ?? 0;
                return $agent;
            })
            ->sortByDesc('transfer_count')
            ->values();
        
        // Currency statistics
        $currencyStats = Transfer::select(
            'source_currency',
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(send_amount) as total_sent'),
            DB::raw('SUM(CASE WHEN status = "completed" THEN fee_amount ELSE 0 END) as revenue')
        )
        ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
        ->groupBy('source_currency')
        ->get();
        
        // Summary statistics
        $summary = [
            'total_users' => User::where('role', 'user')->count(),
            'total_agents' => User::where('role', 'agent')->count(),
            'new_users_period' => User::where('role', 'user')
                ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                ->count(),
            'new_agents_period' => User::where('role', 'agent')
                ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                ->count(),
            'total_transfers' => Transfer::whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])->count(),
            'completed_transfers' => Transfer::where('status', 'completed')
                ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                ->count(),
            'total_revenue' => Transfer::where('status', 'completed')
                ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                ->sum('fee_amount'),
            'average_transfer_amount' => Transfer::where('status', 'completed')
                ->whereBetween('created_at', [$dateFrom, $dateTo . ' 23:59:59'])
                ->avg('send_amount'),
        ];
        
        return view('admin.reports.index', compact(
            'userGrowth',
            'agentGrowth',
            'transferStats',
            'statusBreakdown',
            'topAgents',
            'currencyStats',
            'summary',
            'dateFrom',
            'dateTo'
        ));
    }
}

