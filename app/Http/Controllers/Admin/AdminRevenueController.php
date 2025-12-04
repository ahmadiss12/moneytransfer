<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminRevenueController extends Controller
{
    /**
     * Display revenue details and statistics.
     */
    public function index(Request $request)
    {
        $query = Transfer::where('status', 'completed');
        
        // Filter by date range
        $dateFrom = $request->input('date_from', now()->startOfMonth()->toDateString());
        $dateTo = $request->input('date_to', now()->toDateString());
        
        // Create base query for period filtering
        $periodQuery = Transfer::where('status', 'completed');
        if ($dateFrom) {
            $periodQuery->whereDate('completed_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $periodQuery->whereDate('completed_at', '<=', $dateTo);
        }
        
        // Get revenue breakdown (use a fresh query)
        $revenueDataQuery = Transfer::where('status', 'completed');
        if ($dateFrom) {
            $revenueDataQuery->whereDate('completed_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $revenueDataQuery->whereDate('completed_at', '<=', $dateTo);
        }
        
        $revenueData = $revenueDataQuery->select(
            DB::raw('DATE(completed_at) as date'),
            DB::raw('COUNT(*) as count'),
            DB::raw('SUM(fee_amount) as revenue'),
            DB::raw('SUM(send_amount) as total_sent'),
            DB::raw('SUM(receive_amount) as total_received')
        )
        ->groupBy('date')
        ->orderBy('date', 'desc')
        ->get();
        
        // Overall statistics
        $stats = [
            'total_revenue' => Transfer::where('status', 'completed')->sum('fee_amount'),
            'total_revenue_period' => $periodQuery->sum('fee_amount'),
            'total_transfers' => Transfer::where('status', 'completed')->count(),
            'total_transfers_period' => $periodQuery->count(),
            'average_fee' => Transfer::where('status', 'completed')->avg('fee_amount'),
            'today_revenue' => Transfer::where('status', 'completed')
                ->whereDate('completed_at', today())
                ->sum('fee_amount'),
            'month_revenue' => Transfer::where('status', 'completed')
                ->whereMonth('completed_at', now()->month)
                ->whereYear('completed_at', now()->year)
                ->sum('fee_amount'),
        ];
        
        // Revenue by currency
        $revenueByCurrency = Transfer::where('status', 'completed')
            ->select(
                'source_currency',
                DB::raw('SUM(fee_amount) as revenue'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('source_currency')
            ->get();
        
        // Recent completed transfers
        $recentTransfers = Transfer::where('status', 'completed')
            ->with(['sender', 'beneficiary'])
            ->latest('completed_at')
            ->limit(20)
            ->get();
        
        return view('admin.revenue.index', compact('revenueData', 'stats', 'revenueByCurrency', 'recentTransfers', 'dateFrom', 'dateTo'));
    }
}

