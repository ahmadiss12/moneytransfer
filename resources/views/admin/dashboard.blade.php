<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Dashboard - Money Transfer</title>
    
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
                <a href="{{ route('admin.dashboard') }}" class="nav-item active">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.pending.index', ['type' => 'all']) }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Pending Approvals</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <span>Users</span>
                </a>
                <a href="{{ route('admin.agents.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span>Agents</span>
                </a>
                <a href="{{ route('admin.transfers.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Transfers</span>
                </a>
                <a href="{{ route('admin.revenue.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Revenue</span>
                </a>
                <a href="{{ route('admin.reports.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span>Reports</span>
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="nav-item">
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
                    <h2 class="page-title">Admin Dashboard</h2>
                    <p class="page-subtitle">Welcome back, {{ Auth::check() && Auth::user()->name ? Auth::user()->name : 'Admin' }}!</p>
                </div>
                <div class="header-right">
                    <a href="{{ route('admin.chat.notifications') }}" style="position: relative; text-decoration: none; color: inherit;">
                        <button class="notification-btn" type="button" style="background: none; border: none; cursor: pointer; position: relative;">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                            @if($stats['unread_messages'] > 0)
                                <span class="notification-badge" style="position: absolute; top: -8px; right: -8px; background: #ef4444; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600;">{{ $stats['unread_messages'] }}</span>
                            @endif
                    </button>
                    </a>
                    <div class="user-menu">
                        <div class="user-avatar">
                            {{ Auth::check() && Auth::user()->name ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'A' }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Status Banners -->
            @if(Auth::check())
                @if(!Auth::user()->profile_completed)
                    <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-400 rounded-lg p-4 mb-6 flex items-center justify-between gap-4 shadow-sm">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <svg class="w-6 h-6 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-semibold text-amber-900 mb-0.5">Your profile is incomplete</h3>
                                <p class="text-sm text-amber-800">Please complete your profile to access all features.</p>
                            </div>
                        </div>
                        <a href="{{ route('application.form') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap flex-shrink-0">
                            Complete Profile
                        </a>
                    </div>
                @elseif(Auth::user()->status === 'pending_approval')
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-400 rounded-lg p-4 mb-6 flex items-center justify-between gap-4 shadow-sm">
                        <div class="flex items-center gap-3 flex-1 min-w-0">
                            <svg class="w-6 h-6 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="flex-1 min-w-0">
                                <h3 class="text-base font-semibold text-blue-900 mb-0.5">Your account is pending approval</h3>
                                <p class="text-sm text-blue-800">Please wait until an admin approves your account to access all features.</p>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <!-- Stats Cards -->
            <div class="stats-grid">
                <a href="{{ route('admin.users.index') }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-users">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Users</p>
                        <p class="stat-value">{{ $stats['total_users'] }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.agents.index') }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-agents">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Agents</p>
                        <p class="stat-value">{{ $stats['total_agents'] }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.pending.index', ['type' => 'user']) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-pending">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Pending Users</p>
                        <p class="stat-value">{{ $stats['pending_users'] }}</p>
                </div>
                </a>

                <a href="{{ route('admin.pending.index', ['type' => 'agent']) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-pending">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Pending Agents</p>
                        <p class="stat-value">{{ $stats['pending_agents'] }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.transfers.index') }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-transactions">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Transfers</p>
                        <p class="stat-value">{{ $stats['total_transfers'] }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.transfers.index', ['status' => 'pending']) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-pending">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Pending Transfers</p>
                        <p class="stat-value">{{ $stats['pending_transfers'] }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.transfers.index', ['status' => 'completed']) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-completed">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Completed</p>
                        <p class="stat-value">{{ $stats['completed_transfers'] }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.revenue.index') }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-revenue">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Revenue</p>
                        <p class="stat-value">${{ number_format($stats['total_revenue'], 2) }}</p>
                    </div>
                </a>

                <a href="{{ route('admin.transfers.index', ['date_from' => today()->toDateString(), 'date_to' => today()->toDateString()]) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-icon stat-icon-today">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Today's Transfers</p>
                        <p class="stat-value">{{ $stats['today_transfers'] }}</p>
                    </div>
                </a>
            </div>

            <!-- Main Content Grid -->
            <div class="content-grid">
                <!-- Recent Transfers -->
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Transfers</h3>
                        <a href="{{ route('admin.transfers.index') }}" class="card-link">View All</a>
                    </div>
                    <div class="card-content">
                        @if($recentTransfers->count() > 0)
                            <div class="transfers-list">
                                @foreach($recentTransfers as $transfer)
                                    <div class="transfer-item">
                                        <div class="transfer-icon">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                            </svg>
                                        </div>
                                        <div class="transfer-details">
                                            <p class="transfer-amount">
                                                {{ number_format($transfer->send_amount, 2) }} {{ $transfer->source_currency }}
                                            </p>
                                            <p class="transfer-info">
                                                From: {{ $transfer->sender ? $transfer->sender->name : 'N/A' }}
                                                @if($transfer->beneficiary)
                                                    → To: {{ $transfer->beneficiary->first_name }} {{ $transfer->beneficiary->last_name }}
                                                @endif
                                            </p>
                                            <p class="transfer-date">{{ $transfer->created_at->format('M d, Y H:i') }}</p>
                                        </div>
                                        <div class="transfer-status">
                                            <span class="status-badge status-{{ $transfer->status }}">{{ ucfirst($transfer->status) }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p>No transfers yet</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Pending Users -->
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Pending User Approvals</h3>
                        <a href="{{ route('admin.pending.index', ['type' => 'user']) }}" class="card-link">View All</a>
                    </div>
                    <div class="card-content">
                        @if($pendingUsers->count() > 0)
                            <div class="agents-list">
                                @foreach($pendingUsers as $userRequest)
                                    <a href="{{ route('admin.pending.show', $userRequest->id) }}" class="agent-item" style="text-decoration: none; color: inherit; display: block;">
                                        <div class="agent-avatar">
                                            {{ strtoupper(substr($userRequest->first_name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div class="agent-details">
                                            <p class="agent-name">{{ $userRequest->first_name }} {{ $userRequest->last_name }}</p>
                                            <p class="agent-info">{{ $userRequest->email ?? 'N/A' }} • {{ $userRequest->city ?? 'N/A' }}</p>
                                            <p class="agent-date">Applied: {{ $userRequest->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div class="agent-actions">
                                            <span class="view-link">View Details →</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p>No pending approvals</p>
                                <p class="empty-text-small">All users have been reviewed.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Pending Agents -->
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Pending Agent Approvals</h3>
                        <a href="{{ route('admin.pending.index', ['type' => 'agent']) }}" class="card-link">View All</a>
                    </div>
                    <div class="card-content">
                        @if($pendingAgents->count() > 0)
                            <div class="agents-list">
                                @foreach($pendingAgents as $agentRequest)
                                    <a href="{{ route('admin.pending.show', $agentRequest->id) }}" class="agent-item" style="text-decoration: none; color: inherit; display: block;">
                                        <div class="agent-avatar">
                                            {{ strtoupper(substr($agentRequest->store_name ?? 'A', 0, 1)) }}
                                        </div>
                                        <div class="agent-details">
                                            <p class="agent-name">{{ $agentRequest->store_name ?? 'N/A' }}</p>
                                            <p class="agent-info">{{ $agentRequest->first_name }} {{ $agentRequest->last_name }} • {{ $agentRequest->city ?? 'N/A' }}</p>
                                            <p class="agent-date">Applied: {{ $agentRequest->created_at->format('M d, Y') }}</p>
                                        </div>
                                        <div class="agent-actions">
                                            <span class="view-link">View Details →</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p>No pending approvals</p>
                                <p class="empty-text-small">All agents have been reviewed.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Laravel Echo and Pusher JS for WebSockets -->
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.min.js"></script>
    <script>
        // Initialize Laravel Echo with Reverb for real-time notifications
        window.Pusher = Pusher;
        
        window.Echo = new Echo({
            broadcaster: 'reverb',
            key: '{{ env('REVERB_APP_KEY') }}',
            wsHost: '{{ str_replace('"', '', env('REVERB_HOST', 'localhost')) }}',
            wsPort: {{ env('REVERB_PORT', 8080) }},
            wssPort: {{ env('REVERB_PORT', 8080) }},
            forceTLS: false,
            enabledTransports: ['ws', 'wss'],
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            }
        });

        // Get initial unread count
        let unreadCount = {{ $stats['unread_messages'] }};
        const notificationBadge = document.querySelector('.notification-badge');
        const notificationBtn = document.querySelector('.notification-btn');

        // Function to update notification badge
        function updateNotificationBadge(count) {
            unreadCount = count;
            if (count > 0) {
                if (notificationBadge) {
                    notificationBadge.textContent = count;
                } else {
                    // Create badge if it doesn't exist
                    const badge = document.createElement('span');
                    badge.className = 'notification-badge';
                    badge.style.cssText = 'position: absolute; top: -8px; right: -8px; background: #ef4444; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600;';
                    badge.textContent = count;
                    notificationBtn.appendChild(badge);
                }
            } else {
                // Remove badge if count is 0
                if (notificationBadge) {
                    notificationBadge.remove();
                }
            }
        }

        // Listen for new messages sent to admin via notification channel
        const adminId = {{ Auth::id() }};
        
        // Listen to the admin's notification channel for real-time updates
        window.Echo.private('user.' + adminId + '.notifications')
            .listen('.message.sent', (e) => {
                console.log('New message notification received:', e);
                // Increment unread count when a new unread message arrives
                if (e.to_user_id === adminId && !e.is_read) {
                    unreadCount++;
                    updateNotificationBadge(unreadCount);
                }
            });
        
        // Function to fetch updated unread count (as fallback)
        function fetchUnreadCount() {
            fetch('/admin/api/chat/unread-count', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.count !== undefined) {
                    updateNotificationBadge(data.count);
                }
            })
            .catch(error => {
                console.error('Error fetching unread count:', error);
            });
        }

        // Also poll periodically as a fallback (every 30 seconds)
        // This ensures the count stays accurate even if WebSocket connection drops
        setInterval(fetchUnreadCount, 30000);
    </script>
    
    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>

