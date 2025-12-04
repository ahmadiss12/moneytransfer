@extends('layouts.user')

@section('title', 'Transaction Details')
@section('page-title', 'Transaction Details')
@section('page-subtitle', 'Full information about this transfer.')

@push('styles')
<style>
    .tx-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #E5E7EB;
        padding: 1.75rem;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        max-width: 720px;
    }
    .tx-row {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.55rem 0;
        border-bottom: 1px solid #F3F4F6;
        font-size: 0.95rem;
    }
    .tx-row:last-child {
        border-bottom: none;
    }
    .tx-label {
        font-weight: 600;
        color: #4B5563;
    }
    .tx-value {
        color: #111827;
        text-align: right;
    }
    .tx-amount.sent {
        color: #e74c3c;
        font-weight: 700;
    }
    .tx-amount.received {
        color: #2ecc71;
        font-weight: 700;
    }
    .mt-6 {
        margin-top: 1.5rem;
    }
    .btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.7rem 1.3rem;
        border-radius: 10px;
        border: 1.5px solid #E5E7EB;
        background: #fff;
        color: #374151;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .btn-outline:hover {
        background: #F9FAFB;
        border-color: #D1D5DB;
    }
    @media (max-width: 640px) {
        .tx-card {
            padding: 1.25rem;
        }
        .tx-row {
            flex-direction: column;
            align-items: flex-start;
        }
        .tx-value {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
    @php
        $userId = auth()->id();
        $isSender = $transaction->sender_id === $userId;
        $currency = $transaction->currency ?? $transaction->source_currency;
        $amount = $transaction->amount ?? $transaction->send_amount;
        $fees = $transaction->fee_amount ?? 0;
        // Total amount = amount + fees
        $totalAmount = $amount + $fees;
        // Get phone from transaction record first, then fallback to relationship
        if ($isSender) {
            $phone = $transaction->receiver_phone ?? optional($transaction->receiver)->phone;
        } else {
            $phone = $transaction->sender_phone ?? optional($transaction->sender)->phone;
        }
        // Only show N/A if both are missing
        if (empty($phone)) {
            $phone = 'N/A';
        }

        // Get receiver name - support both wallet-to-wallet and cash-out
        $receiverName = null;
        if ($isSender) {
            // For sender, show receiver name
            if ($transaction->receiver) {
                // CASE 1: Wallet to Wallet - use receiver relationship
                $receiverName = trim(($transaction->receiver->first_name ?? '') . ' ' . ($transaction->receiver->last_name ?? ''));
            } else {
                // CASE 2: Cash Out - use stored fields
                $receiverName = trim(($transaction->receiver_first_name ?? '') . ' ' . ($transaction->receiver_last_name ?? ''));
            }
        } else {
            // For receiver, show sender name
            if ($transaction->sender) {
                $receiverName = trim(($transaction->sender->first_name ?? '') . ' ' . ($transaction->sender->last_name ?? ''));
            }
        }
        // Only show N/A if name is empty
        if (empty($receiverName)) {
            $receiverName = 'N/A';
        }
        $balanceAfter = $currency === 'LBP'
            ? $transaction->balance_lbp_after
            : $transaction->balance_after;
        $amountSign = $isSender ? '-' : '+';
        $amountClass = $isSender ? 'sent' : 'received';
        $typeLabel = match($transaction->type) {
            'wallet_to_wallet' => 'Wallet to Wallet',
            'cash_out' => 'Cash Out',
            default => 'Transfer',
        };
    @endphp

    <div class="tx-card">
        <div class="tx-row">
            <div class="tx-label">Type</div>
            <div class="tx-value">{{ $typeLabel }}</div>
        </div>
        <div class="tx-row">
            <div class="tx-label">Date &amp; Time</div>
            <div class="tx-value">{{ $transaction->created_at?->format('Y-m-d H:i:s') }}</div>
        </div>
        <div class="tx-row">
            <div class="tx-label">Amount</div>
            <div class="tx-value tx-amount {{ $amountClass }}">
                {{ $amountSign }}
                @if($currency === 'LBP')
                    {{ number_format($totalAmount, 0) }} LBP
                @else
                    ${{ number_format($totalAmount, 2) }}
                @endif
            </div>
        </div>
        <div class="tx-row">
            <div class="tx-label">Currency</div>
            <div class="tx-value">{{ $currency }}</div>
        </div>
        <div class="tx-row">
            <div class="tx-label">{{ $isSender ? 'Receiver Phone' : 'Sender Phone' }}</div>
            <div class="tx-value">{{ $phone }}</div>
        </div>
        <div class="tx-row">
            <div class="tx-label">{{ $isSender ? 'Receiver Name' : 'Sender Name' }}</div>
            <div class="tx-value">{{ $receiverName }}</div>
        </div>
        @if($transaction->note)
            <div class="tx-row">
                <div class="tx-label">Note</div>
                <div class="tx-value">{{ $transaction->note }}</div>
            </div>
        @endif
        @if($transaction->type === 'cash_out')
            <div class="tx-row">
                <div class="tx-label">Fees</div>
                <div class="tx-value">
                    @if($transaction->fee_amount)
                        @if($currency === 'LBP')
                            {{ number_format($transaction->fee_amount, 0) }} LBP
                        @else
                            ${{ number_format($transaction->fee_amount, 2) }}
                        @endif
                    @else
                        -
                    @endif
                </div>
            </div>
            <div class="tx-row">
                <div class="tx-label">LTN Code</div>
                <div class="tx-value">{{ $transaction->ltn_code ?? '-' }}</div>
            </div>
        @endif
        <div class="tx-row">
            <div class="tx-label">Balance After</div>
            <div class="tx-value">
                @if(!is_null($balanceAfter))
                    @if($currency === 'LBP')
                        {{ number_format($balanceAfter, 0) }} LBP
                    @else
                        ${{ number_format($balanceAfter, 2) }}
                    @endif
                @else
                    -
                @endif
            </div>
        </div>
        <div class="tx-row">
            <div class="tx-label">Status</div>
            <div class="tx-value">{{ ucfirst($transaction->status ?? 'pending') }}</div>
        </div>

        <div class="mt-6">
            <a href="{{ route('transactions.index') }}" class="btn-outline">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to history
            </a>
        </div>
    </div>
@endsection


