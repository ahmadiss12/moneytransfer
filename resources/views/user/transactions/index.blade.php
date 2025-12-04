@extends('layouts.user')

@section('title', 'Transactions')
@section('page-title', 'Transaction History')
@section('page-subtitle', 'Review your sent and received transfers.')

@push('styles')
<style>
    .filters-card {
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .filters-row {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
    }
    .filters-row .form-group {
        min-width: 180px;
    }
    .filters-row label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #6B7280;
        margin-bottom: 0.25rem;
    }
    .filters-row input[type="date"] {
        padding: 0.6rem 0.75rem;
        border-radius: 10px;
        border: 1.5px solid #E5E7EB;
        font-size: 0.9rem;
    }
    .filters-row input[type="date"]:focus {
        outline: none;
        border-color: #00b67a;
        box-shadow: 0 0 0 2px rgba(0,182,122,0.15);
    }
    .filters-actions {
        display: flex;
        gap: 0.5rem;
        margin-left: auto;
        flex-wrap: wrap;
    }
    .btn-outline-small,
    .btn-primary-small {
        padding: 0.55rem 0.95rem;
        border-radius: 999px;
        border: 1px solid #D1D5DB;
        background: #fff;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4B5563;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .btn-outline-small.active {
        background: #ECFDF5;
        border-color: #00b67a;
        color: #047857;
    }
    .btn-primary-small {
        border-color: transparent;
        background: linear-gradient(135deg,#00b67a,#009966);
        color: #fff;
    }
    .btn-primary-small:hover {
        box-shadow: 0 4px 12px rgba(0,182,122,0.25);
    }
    .transactions-card {
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }
    .transactions-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        max-height: 70vh;
        overflow-y: auto;
    }
    .transaction-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1.5rem;
        padding: 1.05rem 1.2rem;
        border-radius: 16px;
        border: 1px solid #E5E7EB;
        background: #fff;
        box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        text-decoration: none;
        transition: background 0.15s ease, box-shadow 0.15s ease, transform 0.08s ease;
    }
    .transaction-row:hover {
        background: #F9FAFB;
        box-shadow: 0 4px 10px rgba(15,23,42,0.09);
        transform: translateY(-1px);
    }
    .transaction-left {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }
    .transaction-type {
        font-size: 0.9rem;
        font-weight: 600;
        color: #111827;
    }
    .transaction-phone {
        font-size: 0.85rem;
        color: #6B7280;
    }
    .transaction-right {
        text-align: right;
    }
    .transaction-amount {
        font-size: 1rem;
        font-weight: 700;
    }
    .transaction-amount.sent {
        color: #e74c3c;
    }
    .transaction-amount.received {
        color: #2ecc71;
    }
    .transaction-balance {
        margin-top: 0.2rem;
        font-size: 0.8rem;
        color: #9CA3AF;
    }
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #6B7280;
    }
    .empty-state svg {
        width: 52px;
        height: 52px;
        margin-bottom: 0.75rem;
        color: #D1D5DB;
    }
    @media (max-width: 640px) {
        .filters-row {
            flex-direction: column;
            align-items: stretch;
        }
        .filters-actions {
            margin-left: 0;
        }
        .transaction-row {
            flex-direction: column;
            align-items: flex-start;
        }
        .transaction-right {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')
    <div class="filters-card">
        <form method="GET" action="{{ route('transactions.index') }}">
            <div class="filters-row">
                <div class="form-group">
                    <label for="from">From</label>
                    <input type="date" id="from" name="from" value="{{ $from }}">
                </div>
                <div class="form-group">
                    <label for="to">To</label>
                    <input type="date" id="to" name="to" value="{{ $to }}">
                </div>
                <div class="filters-actions">
                    <button type="submit" class="btn-primary-small">Apply</button>
                    <a href="{{ route('transactions.index', ['range' => '1day']) }}"
                       class="btn-outline-small {{ $range === '1day' ? 'active' : '' }}">1 Day</a>
                    <a href="{{ route('transactions.index', ['range' => '1week']) }}"
                       class="btn-outline-small {{ $range === '1week' ? 'active' : '' }}">1 Week</a>
                    <a href="{{ route('transactions.index', ['range' => '1month']) }}"
                       class="btn-outline-small {{ $range === '1month' ? 'active' : '' }}">1 Month</a>
                    <a href="{{ route('transactions.exportExcel', request()->query()) }}"
                       class="btn-outline-small">Export as Excel</a>
                </div>
            </div>
        </form>
    </div>

    <div class="transactions-card">
        @if($transactions->count() === 0)
            <div class="empty-state">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p>Your transactions will appear here.</p>
            </div>
        @else
            <div class="transactions-list">
                @foreach($transactions as $transaction)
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
                    <a href="{{ route('transactions.show', encryptId($transaction->id)) }}" class="transaction-row">
                        <div class="transaction-left">
                            <div class="transaction-type">{{ $typeLabel }}</div>
                            <div class="transaction-phone">{{ $phone }}</div>
                        </div>
                        <div class="transaction-right">
                            <div class="transaction-amount {{ $amountClass }}">
                                {{ $amountSign }}
                                @if($currency === 'LBP')
                                    {{ number_format($totalAmount, 0) }} LBP
                                @else
                                    ${{ number_format($totalAmount, 2) }}
                                @endif
                            </div>
                            @if(!is_null($balanceAfter))
                                <div class="transaction-balance">
                                    Balance:
                                    @if($currency === 'LBP')
                                        {{ number_format($balanceAfter, 0) }} LBP
                                    @else
                                        ${{ number_format($balanceAfter, 2) }}
                                    @endif
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection


