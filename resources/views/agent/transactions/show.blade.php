<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transaction Details - Agent Dashboard</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <script src="{{ asset('js/script.js') }}"></script>
</head>
<body class="antialiased">
    <div class="dashboard-container">
        <!-- Sidebar (same as index) -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon">
                    <svg class="logo-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="brand-title">Money Transfer</h1>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('agent.dashboard') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('agent.chat.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    <span>Chat</span>
                </a>
                <a href="{{ route('agent.transactions.index') }}" class="nav-item active">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Transactions</span>
                </a>
                <a href="{{ route('agent.commissions.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Commissions</span>
                </a>
                <a href="{{ route('agent.store-settings.edit') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>Store Settings</span>
                </a>
                <a href="{{ route('agent.profile.edit') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Profile</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <header class="dashboard-header">
                <div class="header-left">
                    <a href="{{ route('agent.transactions.index') }}" class="back-link">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Transactions
                    </a>
                    <h2 class="page-title">Transaction Details</h2>
                    <p class="page-subtitle">Tracking Number: {{ $transfer->tracking_number }}</p>
                </div>
            </header>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Transaction Details -->
            <div class="content-grid">
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Transaction Information</h3>
                        <span class="status-badge status-{{ $transfer->status }}">{{ ucfirst($transfer->status) }}</span>
                    </div>
                    <div class="card-content">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <span class="detail-label">Tracking Number</span>
                                <span class="detail-value">{{ $transfer->tracking_number }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Status</span>
                                <span class="detail-value">
                                    <span class="status-badge status-{{ $transfer->status }}">{{ ucfirst($transfer->status) }}</span>
                                </span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Send Amount</span>
                                <span class="detail-value">{{ number_format($transfer->send_amount, 2) }} {{ $transfer->source_currency }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Receive Amount</span>
                                <span class="detail-value">{{ number_format($transfer->receive_amount, 2) }} {{ $transfer->destination_currency }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Exchange Rate</span>
                                <span class="detail-value">1 {{ $transfer->source_currency }} = {{ number_format($transfer->exchange_rate, 6) }} {{ $transfer->destination_currency }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Fee</span>
                                <span class="detail-value">{{ number_format($transfer->fee_amount, 2) }} {{ $transfer->source_currency }} ({{ $transfer->fee_percentage }}%)</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Payment Method</span>
                                <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $transfer->payment_method ?? 'N/A')) }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Payout Method</span>
                                <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $transfer->payout_method ?? 'N/A')) }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Created At</span>
                                <span class="detail-value">{{ $transfer->created_at ? $transfer->created_at->format('M d, Y H:i:s') : 'N/A' }}</span>
                            </div>
                            @if($transfer->completed_at)
                            <div class="detail-item">
                                <span class="detail-label">Completed At</span>
                                <span class="detail-value">{{ $transfer->completed_at->format('M d, Y H:i:s') }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Sender Information</h3>
                    </div>
                    <div class="card-content">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <span class="detail-label">Name</span>
                                <span class="detail-value">{{ $transfer->sender ? $transfer->sender->name : 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Email</span>
                                <span class="detail-value">{{ $transfer->sender ? $transfer->sender->email : 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Phone</span>
                                <span class="detail-value">{{ $transfer->sender && $transfer->sender->phone ? $transfer->sender->phone : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Beneficiary Information</h3>
                    </div>
                    <div class="card-content">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <span class="detail-label">Name</span>
                                <span class="detail-value">{{ $transfer->beneficiary ? $transfer->beneficiary->first_name . ' ' . $transfer->beneficiary->last_name : 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Country</span>
                                <span class="detail-value">{{ $transfer->beneficiary ? $transfer->beneficiary->country : 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Phone</span>
                                <span class="detail-value">{{ $transfer->beneficiary && $transfer->beneficiary->phone ? $transfer->beneficiary->phone : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if($transfer->status === 'pending' || $transfer->status === 'processing')
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">Actions</h3>
                </div>
                <div class="card-content">
                    <div class="action-buttons">
                        <form method="POST" action="{{ route('agent.transactions.complete', $transfer) }}" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('Mark this transaction as completed? Commission will be added to your account.')">Complete Transaction</button>
                        </form>
                        <form method="POST" action="{{ route('agent.transactions.cancel', $transfer) }}" class="inline-form">
                            @csrf
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this transaction?')">Cancel Transaction</button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </main>
    </div>

    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>

