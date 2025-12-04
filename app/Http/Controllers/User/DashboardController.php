<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userId = $user->id;

        // Total Sent (USD) - wallet_to_wallet OR cash_out, status: completed, received, or pending
        $totalSentUsd = Transfer::where('sender_id', $userId)
            ->whereIn('type', ['wallet_to_wallet', 'cash_out'])
            ->where(function($query) {
                $query->where('currency', 'USD')
                      ->orWhere(function($q) {
                          $q->whereNull('currency')
                            ->where('source_currency', 'USD');
                      });
            })
            ->whereIn('status', ['completed', 'received', 'pending'])
            ->get()
            ->sum(function($transfer) {
                return (float) ($transfer->amount ?? $transfer->send_amount ?? 0);
            });

        // Total Sent (LBP)
        $totalSentLbp = Transfer::where('sender_id', $userId)
            ->whereIn('type', ['wallet_to_wallet', 'cash_out'])
            ->where(function($query) {
                $query->where('currency', 'LBP')
                      ->orWhere(function($q) {
                          $q->whereNull('currency')
                            ->where('source_currency', 'LBP');
                      });
            })
            ->whereIn('status', ['completed', 'received', 'pending'])
            ->get()
            ->sum(function($transfer) {
                return (float) ($transfer->amount ?? $transfer->send_amount ?? 0);
            });

        // Total Received (USD) - wallet_to_wallet only, status: completed or received
        $totalReceivedUsd = Transfer::where('receiver_id', $userId)
            ->where('type', 'wallet_to_wallet')
            ->where(function($query) {
                $query->where('currency', 'USD')
                      ->orWhere(function($q) {
                          $q->whereNull('currency')
                            ->where('destination_currency', 'USD');
                      });
            })
            ->whereIn('status', ['completed', 'received'])
            ->get()
            ->sum(function($transfer) {
                return (float) ($transfer->amount ?? $transfer->receive_amount ?? 0);
            });

        // Total Received (LBP)
        $totalReceivedLbp = Transfer::where('receiver_id', $userId)
            ->where('type', 'wallet_to_wallet')
            ->where(function($query) {
                $query->where('currency', 'LBP')
                      ->orWhere(function($q) {
                          $q->whereNull('currency')
                            ->where('destination_currency', 'LBP');
                      });
            })
            ->whereIn('status', ['completed', 'received'])
            ->get()
            ->sum(function($transfer) {
                return (float) ($transfer->amount ?? $transfer->receive_amount ?? 0);
            });

        // Pending (USD) - only sender's pending transfers
        $pendingUsdTotal = Transfer::where('sender_id', $userId)
            ->where('status', 'pending')
            ->where(function($query) {
                $query->where('currency', 'USD')
                      ->orWhere(function($q) {
                          $q->whereNull('currency')
                            ->where('source_currency', 'USD');
                      });
            })
            ->get()
            ->sum(function($transfer) {
                return (float) ($transfer->amount ?? $transfer->send_amount ?? 0);
            });

        // Pending (LBP)
        $pendingLbpTotal = Transfer::where('sender_id', $userId)
            ->where('status', 'pending')
            ->where(function($query) {
                $query->where('currency', 'LBP')
                      ->orWhere(function($q) {
                          $q->whereNull('currency')
                            ->where('source_currency', 'LBP');
                      });
            })
            ->get()
            ->sum(function($transfer) {
                return (float) ($transfer->amount ?? $transfer->send_amount ?? 0);
            });

        // Beneficiaries count
        $beneficiariesCount = $user->beneficiaries()->count();

        // Legacy stats for backward compatibility
        $stats = [
            'total_sent' => 0,
            'total_received' => 0,
            'total_beneficiaries' => $beneficiariesCount,
            'pending_transfers' => Transfer::where('sender_id', $userId)->where('status', 'pending')->count(),
            'completed_transfers' => 0,
        ];
        

        $recentTransfers = Transfer::where(function($query) use ($userId) {
                $query->where('sender_id', $userId)
                      ->orWhere('receiver_id', $userId);
            })
            ->with(['sender', 'receiver', 'beneficiary'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($transfer) {
                // Calculate display_amount: for cash_out, add fees; for others, use amount
                $baseAmount = $transfer->amount ?? $transfer->send_amount ?? 0;
                $feeAmount = $transfer->fee_amount ?? 0;
                
                $transfer->display_amount = $transfer->type === 'cash_out'
                    ? $baseAmount + $feeAmount
                    : $baseAmount;
                
                return $transfer;
            });
        
        $recentBeneficiaries = $user->beneficiaries()->latest()->take(5)->get();
        $beneficiariesForTransfer = $user->beneficiaries()->orderBy('first_name')->get();
        
        return view('user.dashboard', compact(
            'stats',
            'recentTransfers',
            'recentBeneficiaries',
            'beneficiariesForTransfer'
        ))->with([
            'balance' => $user->balance ?? 0,
            'balance_lbp' => $user->balance_lbp ?? 0,
            'total_sent_usd' => $totalSentUsd,
            'total_sent_lbp' => $totalSentLbp,
            'total_received_usd' => $totalReceivedUsd,
            'total_received_lbp' => $totalReceivedLbp,
            'pending_usd_total' => $pendingUsdTotal,
            'pending_lbp_total' => $pendingLbpTotal,
            'beneficiaries_count' => $beneficiariesCount,
        ]);

        $recentTransfers = collect([]);
        $recentBeneficiaries = collect([]);
        $profileCompleted = auth()->user()->profile_completed ?? false;
        
        return view('user.dashboard', compact('stats', 'recentTransfers', 'recentBeneficiaries', 'profileCompleted'));

    }
}

