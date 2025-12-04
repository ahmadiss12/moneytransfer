<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Transfer;
use App\Models\ExchangeRate;
use App\Models\AuditLog;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AgentDashboardController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = Auth::user();
        
        // Authorization check: Ensure user is an agent
        if (!$user || !$user->isAgent()) {
            Log::channel('custom')->warning('Unauthorized agent dashboard access attempt', [
                'user_id' => $user?->id,
                'role' => $user?->role,
                'ip' => request()->ip(),
                'url' => request()->fullUrl(),
            ]);
            abort(403, 'Unauthorized. Only agents can access this dashboard.');
        }
        
        $agent = $user->agent;
        
        // Check if agent has a pending request in user_requests table
        $pendingRequest = \App\Models\UserRequest::where(function($query) use ($user) {
                $query->where('email', $user->email)
                      ->orWhere('phone', $user->phone);
            })
            ->where('account_type', 'agent')
            ->whereNotIn('status', ['approved', 'rejected'])
            ->first();
        
        // If agent doesn't exist and no pending request, something is wrong
        if (!$agent && !$pendingRequest) {
            // This shouldn't happen, but handle gracefully
            $agent = null;
        }
        
        // Get agent's transfers (if agent exists)
        $transfers = $agent ? Transfer::where('agent_id', $agent->id) : Transfer::whereRaw('1 = 0'); // Empty query if no agent
        
        // Get preferred currency
        $currency = $user->preferred_currency ?? 'USD';
        $balance = $user->getCurrentBalance();
        
        // Calculate stats
        $stats = [
            'total_transfers' => $agent ? $transfers->count() : 0,
            'pending_transfers' => $agent ? (clone $transfers)->where('status', 'pending')->count() : 0,
            'completed_transfers' => $agent ? (clone $transfers)->where('status', 'completed')->count() : 0,
            'total_commission' => $agent ? ($agent->total_commission_earned ?? 0) : 0,
            'account_balance' => $balance,
            'currency' => $currency,
            'today_transfers' => $agent ? (clone $transfers)->whereDate('created_at', today())->count() : 0,
            'month_revenue' => $agent ? (clone $transfers)
                ->where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('fee_amount') : 0,
        ];
        
        // Get recent transfers
        $recentTransfers = $agent ? Transfer::where('agent_id', $agent->id)
            ->with(['sender', 'beneficiary'])
            ->latest()
            ->limit(5)
            ->get() : collect([]);
        
        $profileCompleted = $user->profile_completed ?? false;
        
        return view('agent.dashboard', compact('stats', 'recentTransfers', 'agent', 'pendingRequest', 'profileCompleted'));
    }
    
    /**
     * Display activity history/logs
     */
    public function history(Request $request)
    {
        $user = Auth::user();
        
        $query = AuditLog::where('user_id', $user->id)
            ->with('user')
            ->latest();
        
        // Filter by action type
        if ($request->has('action') && $request->action) {
            $query->where('action', $request->action);
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $logs = $query->paginate(20);
        
        // Get action types for filter
        $actionTypes = AuditLog::where('user_id', $user->id)
            ->distinct()
            ->pluck('action')
            ->toArray();
        
        return view('agent.history', compact('logs', 'actionTypes'));
    }
    
    /**
     * Exchange currency between USD and LBP
     */
    public function exchangeCurrency(Request $request)
    {
        $user = Auth::user();
        
        // Authorization check: Ensure user is authenticated and is an agent
        if (!$user || !$user->isAgent()) {
            abort(403, 'Unauthorized. Only agents can exchange currency.');
        }
        
        $validated = $request->validate([
            'from_currency' => ['required', 'string', 'in:USD,LBP'],
            'to_currency' => ['required', 'string', 'in:USD,LBP'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);
        
        if ($validated['from_currency'] === $validated['to_currency']) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot exchange to the same currency.'
            ], 400);
        }
        
        try {
            DB::beginTransaction();
            
            // Get exchange rate
            $exchangeRate = ExchangeRate::getRate($validated['from_currency'], $validated['to_currency']);
            
            if (!$exchangeRate) {
                // Fallback rates
                if ($validated['from_currency'] === 'USD' && $validated['to_currency'] === 'LBP') {
                    $rate = 90000;
                } else {
                    $rate = 1 / 90000; // LBP to USD
                }
            } else {
                $rate = $exchangeRate->rate;
            }
            
            // Check if user has sufficient balance
            if (!$user->hasSufficientBalance($validated['amount'], $validated['from_currency'])) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient balance in ' . $validated['from_currency'] . '.'
                ], 400);
            }
            
            // Get balances before transaction for logging
            $fromBalanceBefore = $user->getBalance($validated['from_currency']);
            $toBalanceBefore = $user->getBalance($validated['to_currency']);
            
            // Calculate converted amount
            $convertedAmount = $validated['amount'] * $rate;
            
            // Deduct from source currency
            $user->deductBalance($validated['amount'], $validated['from_currency']);
            
            // Add to destination currency
            $user->addBalance($convertedAmount, $validated['to_currency']);
            
            // Get balances after transaction for logging
            $fromBalanceAfter = $user->getBalance($validated['from_currency']);
            $toBalanceAfter = $user->getBalance($validated['to_currency']);
            
            // Log currency exchange
            AuditLog::log(
                'currency_exchanged',
                $user,
                [
                    'from_balance_before' => $fromBalanceBefore,
                    'to_balance_before' => $toBalanceBefore,
                ],
                [
                    'from_balance_after' => $fromBalanceAfter,
                    'to_balance_after' => $toBalanceAfter,
                    'from_amount' => $validated['amount'],
                    'to_amount' => $convertedAmount,
                    'rate' => $rate,
                ],
                "Currency exchange: {$validated['amount']} {$validated['from_currency']} → {$convertedAmount} {$validated['to_currency']} (Rate: {$rate})"
            );
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Currency exchanged successfully.',
                'from_amount' => (float) $validated['amount'],
                'from_currency' => $validated['from_currency'],
                'to_amount' => (float) $convertedAmount,
                'to_currency' => $validated['to_currency'],
                'rate' => (float) $rate,
                'usd_balance' => (float) $user->getBalance('USD'),
                'lbp_balance' => (float) $user->getBalance('LBP'),
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to exchange currency: ' . $e->getMessage()
            ], 500);
        }
    }
}

