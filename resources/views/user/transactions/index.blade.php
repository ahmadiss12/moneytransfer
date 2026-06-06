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

@push('scripts')
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.min.js"></script>
<script>
    // Initialize Laravel Echo for real-time updates
    window.Pusher = Pusher;
    
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: '{{ config('broadcasting.connections.reverb.key') }}',
        wsHost: '{{ str_replace('"', '', config('broadcasting.connections.reverb.options.host', 'localhost')) }}',
        wsPort: {{ config('broadcasting.connections.reverb.options.port', 8080) }},
        wssPort: {{ config('broadcasting.connections.reverb.options.port', 8080) }},
        forceTLS: false,
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
        auth: {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        }
    });

    const userId = {{ Auth::id() }};
    const currentBalance = {{ Auth::user()->balance ?? 0 }};
    const currentBalanceLbp = {{ Auth::user()->balance_lbp ?? 0 }};

    // Function to update balance display
    function updateBalance(newBalance, newBalanceLbp) {
        // Update balance in dashboard if on dashboard page
        const balanceAmount = document.getElementById('balanceAmount');
        if (balanceAmount) {
            const activeCurrency = document.getElementById('usdPill')?.classList.contains('active') ? 'USD' : 'LBP';
            if (activeCurrency === 'USD') {
                balanceAmount.textContent = '$' + parseFloat(newBalance).toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            } else {
                balanceAmount.textContent = parseFloat(newBalanceLbp).toLocaleString('en-US', {
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }) + ' LBP';
            }
        }

        // Update balance in transaction rows
        document.querySelectorAll('.transaction-balance').forEach(balanceEl => {
            // This will be updated when new transactions are added
        });
    }

    // Function to add new transaction to list
    function addTransactionToList(transaction) {
        const transactionsList = document.querySelector('.transactions-list');
        if (!transactionsList) return;

        // Check if transaction already exists - use more robust check
        const existingLink = transactionsList.querySelector(`a[data-transaction-id="${transaction.id}"]`);
        if (existingLink) {
            console.log('Transaction already exists, skipping duplicate:', transaction.id);
            return; // Already exists, don't add duplicate
        }

        // Verify user is part of this transaction (sender or receiver)
        const userId = {{ Auth::id() }};
        if (transaction.sender_id !== userId && transaction.receiver_id !== userId) {
            console.log('User is not part of this transaction, skipping');
            return; // User is not sender or receiver, don't add
        }

        const userId = {{ Auth::id() }};
        const isSender = transaction.sender_id === userId;
        const currency = transaction.currency || transaction.source_currency || 'USD';
        const amount = transaction.amount || transaction.send_amount || 0;
        const fees = transaction.fee_amount || 0;
        const totalAmount = parseFloat(amount) + parseFloat(fees);
        const phone = isSender 
            ? (transaction.receiver_phone || transaction.receiver?.phone || 'N/A')
            : (transaction.sender_phone || transaction.sender?.phone || 'N/A');
        const balanceAfter = currency === 'LBP' 
            ? transaction.balance_lbp_after 
            : transaction.balance_after;
        const amountSign = isSender ? '-' : '+';
        const amountClass = isSender ? 'sent' : 'received';
        const typeLabel = transaction.type === 'wallet_to_wallet' ? 'Wallet to Wallet' 
            : transaction.type === 'cash_out' ? 'Cash Out' 
            : 'Transfer';

        const formattedAmount = currency === 'LBP'
            ? number_format(totalAmount, 0) + ' LBP'
            : '$' + number_format(totalAmount, 2);

        const formattedBalance = balanceAfter !== null
            ? (currency === 'LBP'
                ? number_format(balanceAfter, 0) + ' LBP'
                : '$' + number_format(balanceAfter, 2))
            : '';

        const transactionHtml = `
            <a href="/transactions/${transaction.encrypted_id || transaction.id}" 
               class="transaction-row" 
               data-transaction-id="${transaction.id}"
               style="animation: slideIn 0.3s ease-out;">
                <div class="transaction-left">
                    <div class="transaction-type">${typeLabel}</div>
                    <div class="transaction-phone">${phone}</div>
                </div>
                <div class="transaction-right">
                    <div class="transaction-amount ${amountClass}">
                        ${amountSign} ${formattedAmount}
                    </div>
                    ${formattedBalance ? `<div class="transaction-balance">Balance: ${formattedBalance}</div>` : ''}
                </div>
            </a>
        `;

        // Insert at the top of the list
        transactionsList.insertAdjacentHTML('afterbegin', transactionHtml);

        // Update balance
        if (transaction.balance !== undefined) {
            updateBalance(transaction.balance, transaction.balance_lbp);
        }
    }

    function number_format(number, decimals) {
        const num = parseFloat(number) || 0;
        return num.toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals
        });
    }

    // Function to show prominent notification toast
    function showProminentNotification(title, message, type = 'success') {
        // Create notification toast element
        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: ${type === 'success' ? 'linear-gradient(135deg, #10B981, #059669)' : '#EF4444'};
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            z-index: 10000;
            min-width: 300px;
            max-width: 400px;
            animation: slideInRight 0.3s ease-out;
            cursor: pointer;
        `;
        
        toast.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <div style="flex-shrink: 0; width: 40px; height: 40px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div style="flex: 1;">
                    <p style="margin: 0; font-size: 1rem; font-weight: 700; color: white;">${title}</p>
                    <p style="margin: 0.25rem 0 0 0; font-size: 0.875rem; color: rgba(255,255,255,0.9);">${message}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" style="background: none; border: none; color: white; cursor: pointer; padding: 0.25rem; opacity: 0.8; transition: opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.8'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        `;
        
        // Add animation CSS if not already added
        if (!document.getElementById('toast-animations')) {
            const style = document.createElement('style');
            style.id = 'toast-animations';
            style.textContent = `
                @keyframes slideInRight {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                @keyframes slideOutRight {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
        
        document.body.appendChild(toast);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.3s ease-out';
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 300);
        }, 5000);
        
        // Click to dismiss
        toast.addEventListener('click', () => {
            toast.style.animation = 'slideOutRight 0.3s ease-out';
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.remove();
                }
            }, 300);
        });
    }

    // Listen for real-time transfer events
    if (window.Echo && userId) {
        window.Echo.private('user.' + userId)
            .listen('.MoneySent', (e) => {
                console.log('MoneySent event received:', e);
                // Only add transaction if user is the sender
                if (e.transfer && e.transfer.sender_id === userId) {
                    addTransactionToList(e.transfer);
                    if (e.balance !== undefined) {
                        updateBalance(e.balance, e.balance_lbp);
                    }
                }
            })
            .listen('.MoneyReceived', (e) => {
                console.log('MoneyReceived event received:', e);
                
                // Only process if user is the receiver
                if (e.transfer && e.transfer.receiver_id === userId) {
                    // Show prominent notification for received money
                    showProminentNotification('Money Received!', e.message || e.title, 'success');
                    
                    addTransactionToList(e.transfer);
                    if (e.balance !== undefined) {
                        updateBalance(e.balance, e.balance_lbp);
                    }
                }
            });
    }

    // Add CSS animation for new transactions
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);
</script>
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
                    <a href="{{ route('transactions.show', encryptId($transaction->id)) }}" class="transaction-row" data-transaction-id="{{ $transaction->id }}">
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


