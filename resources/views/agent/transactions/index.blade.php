<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transactions - Agent Dashboard</title>
    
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
        <!-- Sidebar -->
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
                <a href="{{ route('agent.transactions.search-pending') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>Search Pending</span>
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
                    <h2 class="page-title">Transactions</h2>
                    <p class="page-subtitle">View and manage all your transactions</p>
                </div>
                <div class="header-actions">
                    <a href="{{ route('agent.transactions.search-pending') }}" class="btn btn-secondary" style="margin-right: 0.5rem;">
                        <svg style="width: 16px; height: 16px; margin-right: 0.25rem; display: inline-block; vertical-align: middle;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Search Pending Transfers
                    </a>
                    <a href="{{ route('agent.transactions.create') }}" class="btn btn-primary">
                        Create Transaction
                    </a>
                </div>
            </header>

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-transactions">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Transactions</p>
                        <p class="stat-value">{{ $stats['total'] }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-pending">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Pending</p>
                        <p class="stat-value">{{ $stats['pending'] }}</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon stat-icon-completed">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Completed</p>
                        <p class="stat-value">{{ $stats['completed'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="content-card">
                <form method="GET" action="{{ route('agent.transactions.index') }}" class="filters-form">
                    <div class="filters-grid">
                        <div class="filter-group">
                            <label for="search" class="filter-label">Search</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Tracking number..." class="filter-input">
                        </div>
                        <div class="filter-group">
                            <label for="status" class="filter-label">Status</label>
                            <select name="status" id="status" class="filter-input">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="filter-group">
                            <label for="date_from" class="filter-label">From Date</label>
                            <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="filter-input">
                        </div>
                        <div class="filter-group">
                            <label for="date_to" class="filter-label">To Date</label>
                            <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}" class="filter-input">
                        </div>
                        <div class="filter-group">
                            <button type="submit" class="filter-btn">Filter</button>
                            <a href="{{ route('agent.transactions.index') }}" class="filter-btn filter-btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Transactions List -->
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">All Transactions</h3>
                    <a href="{{ route('agent.transactions.create') }}" class="btn btn-primary">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px; margin-right: 0.5rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Create Transaction
                    </a>
                </div>
                <div class="card-content">
                    @if($transfers->count() > 0)
                        <div class="transfers-list">
                            @foreach($transfers as $transfer)
                                <div class="transfer-item">
                                    <div class="transfer-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                        </svg>
                                    </div>
                                    <div class="transfer-details">
                                        <p class="transfer-amount">
                                            {{ number_format($transfer->send_amount, 2) }} {{ $transfer->source_currency }} → 
                                            {{ number_format($transfer->receive_amount, 2) }} {{ $transfer->destination_currency }}
                                        </p>
                                        <p class="transfer-info">
                                            From: {{ $transfer->sender ? $transfer->sender->name : 'N/A' }} | 
                                            Tracking: {{ $transfer->tracking_number }}
                                        </p>
                                        <p class="transfer-date">{{ $transfer->created_at ? $transfer->created_at->format('M d, Y H:i') : 'N/A' }}</p>
                                    </div>
                                    <div class="transfer-status">
                                        <span class="status-badge status-{{ $transfer->status }}">{{ ucfirst($transfer->status) }}</span>
                                    </div>
                                    <div class="transfer-actions">
                                        <a href="{{ route('agent.transactions.show', encryptId($transfer->id)) }}" class="action-link">View</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Pagination -->
                        <div class="pagination-wrapper">
                            {{ $transfers->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p>No transactions found</p>
                            <p class="empty-text-small">Transactions will appear here once customers start using your store.</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
    
    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>

