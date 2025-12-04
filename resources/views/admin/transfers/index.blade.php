<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Transfers Management - Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <script src="{{ asset('js/script.js') }}"></script>
</head>
<body class="antialiased">
    <div class="dashboard-container">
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
                <a href="{{ route('admin.dashboard') }}" class="nav-item">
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
                <a href="{{ route('admin.transfers.index') }}" class="nav-item active">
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
        <main class="main-content">
            <header class="dashboard-header">
                <div class="header-left">
                    <a href="{{ route('admin.dashboard') }}" style="text-decoration: none; color: #3b82f6; margin-bottom: 0.5rem; display: inline-block;">← Back to Dashboard</a>
                    <h2 class="page-title">Transfers Management</h2>
                    <p class="page-subtitle">View and manage all money transfers</p>
                </div>
            </header>

            <!-- Stats Summary -->
            <div class="stats-grid" style="margin-bottom: 2rem;">
                <a href="{{ route('admin.transfers.index', array_merge(request()->except('status'), ['status' => ''])) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-content">
                        <p class="stat-label">Total Transfers</p>
                        <p class="stat-value">{{ $stats['total'] }}</p>
                    </div>
                </a>
                <a href="{{ route('admin.transfers.index', array_merge(request()->except('status'), ['status' => 'pending'])) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-content">
                        <p class="stat-label">Pending</p>
                        <p class="stat-value">{{ $stats['pending'] }}</p>
                    </div>
                </a>
                <a href="{{ route('admin.transfers.index', array_merge(request()->except('status'), ['status' => 'completed'])) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-content">
                        <p class="stat-label">Completed</p>
                        <p class="stat-value">{{ $stats['completed'] }}</p>
                    </div>
                </a>
                <a href="{{ route('admin.transfers.index', array_merge(request()->except('status'), ['status' => 'completed'])) }}" class="stat-card" style="text-decoration: none; color: inherit; cursor: pointer;">
                    <div class="stat-content">
                        <p class="stat-label">Total Revenue</p>
                        <p class="stat-value">${{ number_format($stats['total_revenue'], 2) }}</p>
                    </div>
                </a>
            </div>

            <!-- Search and Filters -->
            <div class="content-card" style="margin-bottom: 1.5rem;">
                <form method="GET" action="{{ route('admin.transfers.index') }}" style="display: grid; grid-template-columns: 2fr 1fr 1fr auto auto; gap: 1rem; align-items: end;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Tracking #, name, phone..." 
                               style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">From Date</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">To Date</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;">
                    </div>
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <button type="submit" style="padding: 0.75rem 1.5rem; background: #3b82f6; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer; white-space: nowrap;">Search</button>
                    <a href="{{ route('admin.transfers.index') }}" style="padding: 0.75rem 1.5rem; background: #6b7280; color: white; border: none; border-radius: 0.5rem; font-weight: 600; text-decoration: none; display: inline-block; white-space: nowrap;">Reset</a>
                </form>
            </div>

            <!-- Transfers Table -->
            <div class="content-card">
                <div class="card-content">
                    @if($transfers->count() > 0)
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse;">
                                <thead>
                                    <tr style="border-bottom: 2px solid #e5e7eb;">
                                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Tracking #</th>
                                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Sender</th>
                                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Receiver</th>
                                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Amount</th>
                                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Fee</th>
                                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Status</th>
                                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Date</th>
                                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($transfers as $transfer)
                                        <tr style="border-bottom: 1px solid #f3f4f6;">
                                            <td style="padding: 1rem; font-family: monospace;">{{ $transfer->tracking_number }}</td>
                                            <td style="padding: 1rem;">{{ $transfer->sender ? $transfer->sender->first_name . ' ' . $transfer->sender->last_name : $transfer->sender_name }}</td>
                                            <td style="padding: 1rem;">{{ $transfer->beneficiary ? $transfer->beneficiary->first_name . ' ' . $transfer->beneficiary->last_name : $transfer->receiver_name }}</td>
                                            <td style="padding: 1rem;">{{ number_format($transfer->send_amount, 2) }} {{ $transfer->source_currency }}</td>
                                            <td style="padding: 1rem;">${{ number_format($transfer->fee_amount, 2) }}</td>
                                            <td style="padding: 1rem;">
                                                <span class="status-badge status-{{ $transfer->status }}">{{ ucfirst($transfer->status) }}</span>
                                            </td>
                                            <td style="padding: 1rem;">{{ $transfer->created_at->format('M d, Y H:i') }}</td>
                                            <td style="padding: 1rem;">
                                                <a href="{{ route('admin.transfers.show', encryptId($transfer->id)) }}" style="padding: 0.5rem 1rem; background: #3b82f6; color: white; border: none; border-radius: 0.25rem; text-decoration: none; font-size: 0.875rem;">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div style="margin-top: 2rem;">{{ $transfers->links() }}</div>
                    @else
                        <div class="empty-state">
                            <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p>No transfers found</p>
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

