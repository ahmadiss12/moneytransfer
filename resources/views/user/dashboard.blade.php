<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Money Transfer</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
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
                <a href="{{ route('dashboard') }}" class="nav-item active">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="nav-item" onclick="openTransferModal(); return false;">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>New Transfer</span>
                </a>
                <a href="{{ route('beneficiaries.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span>Beneficiaries</span>
                </a>
                <a href="{{ route('transactions.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Transactions</span>
                </a>
                <a href="{{ route('exchange.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                    <span>Exchange</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Profile</span>
                </a>
                 <a href="{{ route('agents.map') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2a10 10 0 100 20 10 10 0 000-20z"></path>
                    </svg>
                    <span>Map</span>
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
            <header class="flex items-center justify-between mb-6">
                <div class="flex flex-col">
                    <h2 class="text-2xl font-bold text-gray-900 leading-tight">Dashboard</h2>
                    <p class="text-sm text-gray-600 mt-0.5">Welcome back, {{ Auth::check() && Auth::user()->name ? Auth::user()->name : 'User' }}!</p>
                </div>

                <div class="header-right">
                    <div class="notification-wrapper" style="position: relative;">
                        <button class="notification-btn" id="notificationBtn" type="button" style="background: none; border: none; cursor: pointer; position: relative;">
                            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                            @php
                                $unreadNotifications = Auth::check() ? Auth::user()->unreadNotifications : collect();
                                $moneyReceivedNotifications = $unreadNotifications->filter(function($notification) {
                                    return isset($notification->data['type']) && $notification->data['type'] === 'money_received';
                                });
                                $unreadCount = $moneyReceivedNotifications->count();
                            @endphp
                            <span class="notification-badge" id="notificationBadge" style="position: absolute; top: -8px; right: -8px; background: #ef4444; color: white; border-radius: 50%; width: 20px; height: 20px; display: {{ $unreadCount > 0 ? 'flex' : 'none' }}; align-items: center; justify-content: center; font-size: 12px; font-weight: 600;">
                                {{ $unreadCount }}
                            </span>
                        </button>
                        <div class="notification-dropdown" id="notificationDropdown" style="display: none; position: absolute; top: 100%; right: 0; margin-top: 8px; background: white; border: 1px solid #E5E7EB; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); min-width: 320px; max-width: 400px; max-height: 500px; overflow-y: auto; z-index: 1000;">
                            <div style="padding: 1rem; border-bottom: 1px solid #E5E7EB;">
                                <h3 style="margin: 0; font-size: 1rem; font-weight: 600; color: #111827;">Notifications</h3>
                            </div>
                            <div id="notificationList" style="padding: 0.5rem;">
                                <!-- Database Notifications -->
                                @if($moneyReceivedNotifications->count() > 0)
                                    @foreach($moneyReceivedNotifications->take(10) as $notification)
                                            <div class="notification-item" style="padding: 0.75rem; border-bottom: 1px solid #F3F4F6; cursor: pointer; transition: background-color 0.2s;" 
                                                 onmouseover="this.style.backgroundColor='#F9FAFB'" 
                                                 onmouseout="this.style.backgroundColor='transparent'"
                                                 onclick="markNotificationAsRead({{ $notification->id }}, '{{ $notification->data['transfer_id'] ?? '' }}')"
                                                 data-notification-id="{{ $notification->id }}">
                                                <div style="display: flex; align-items: start; gap: 0.75rem;">
                                                    <div style="flex-shrink: 0; width: 40px; height: 40px; border-radius: 50%; background: #3B82F620; display: flex; align-items: center; justify-content: center;">
                                                        <svg width="20" height="20" fill="none" stroke="#3B82F6" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    </div>
                                                    <div style="flex: 1; min-width: 0;">
                                                        <p style="margin: 0; font-size: 0.875rem; font-weight: 600; color: #111827;">Money Received</p>
                                                        <p style="margin: 0.25rem 0 0 0; font-size: 0.8125rem; color: #6B7280; line-height: 1.4;">{{ $notification->data['message'] ?? 'You received money.' }}</p>
                                                        <p style="margin: 0.25rem 0 0 0; font-size: 0.75rem; color: #9CA3AF;">{{ $notification->created_at->diffForHumans() }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                    @endforeach
                                @endif
                                <!-- Real-time notifications will be added here dynamically -->
                            </div>
                            <div style="padding: 0.75rem; border-top: 1px solid #E5E7EB; text-align: center;">
                                <a href="{{ route('transactions.index') }}" style="color: #10B981; text-decoration: none; font-size: 0.875rem; font-weight: 500;">View All Transactions</a>
                            </div>
                        </div>
                    </div>
                    <div class="user-menu">
                        <div class="user-avatar">
                            {{ Auth::check() && Auth::user()->name ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'U' }}
                        </div>
                    </div>
                </div>
            </header>


            <!-- Balance Box -->
            <div class="balance-box">
                <div class="balance-box-content">
                    <div class="balance-display-section">
                        <div class="balance-amount-wrapper">
                            <span class="balance-amount" id="balanceAmount">
                                @if(isset($balance))
                                    ${{ number_format($balance, 2) }}
                                @else
                                    $0.00
                                @endif
                            </span>
                            <button class="eye-toggle-btn" id="eyeToggle" onclick="toggleEye()" type="button" aria-label="Toggle balance visibility">
                                <svg id="eyeIcon" class="eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="currency-toggle">
                            <button class="currency-pill" id="lbpPill" onclick="switchCurrency('LBP')">
                                LBP
                            </button>
                            <button class="currency-pill active" id="usdPill" onclick="switchCurrency('USD')">
                                USD
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Completion Banner -->
            @if (!$profileCompleted)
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
                    <a href="{{ route('complete-profile') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap flex-shrink-0">
                        Complete Profile
                    </a>
                </div>
            @endif

            <!-- Admin Approval Pending Banner -->
            @php
                $user = Auth::user();
                $showApprovalBanner = $user && $user->status === 'pending_approval';
            @endphp
            @if ($showApprovalBanner)
                <div class="bg-gradient-to-r from-amber-50 to-yellow-50 border-2 border-amber-400 rounded-lg p-4 mb-6 flex items-center gap-3 shadow-sm">
                    <svg class="w-6 h-6 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base font-semibold text-amber-900 mb-0.5">Account Pending Approval</h3>
                        <p class="text-sm text-amber-800">Your account is pending admin approval. You can browse your dashboard but actions (transfers, transactions, etc.) are disabled until your account is approved.</p>
                    </div>
                </div>
            @endif


            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Total Sent</p>
                        <p class="stat-value" id="summary-sent">0</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Wallet Balance</p>
                        <p class="stat-value" id="summary-received">0</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Pending</p>
                        <p class="stat-value" id="summary-pending">0</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="stat-content">
                        <p class="stat-label">Beneficiaries</p>
                        <p class="stat-value" id="summary-beneficiaries">{{ $beneficiaries_count ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="content-grid grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Transfers -->
                <div class="content-card lg:col-span-2">
                    <div class="card-header">
                        <h3 class="card-title">Recent Transfers</h3>
                        <a href="#" class="card-link">View All</a>
                    </div>
                    <div class="card-content">
                        @if($recentTransfers->count() > 0)
                            <div class="transfers-list">
                                @foreach($recentTransfers as $transfer)
                                    <div class="transfer-item">
                                        <div class="transfer-icon">
                                            @if($transfer->sender_id === Auth::id())
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                                </svg>
                                            @else
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                                </svg>
                                            @endif
                                        </div>
                                        <div class="transfer-details">
                                            <p class="transfer-amount">
                                                {{ Auth::check() && $transfer->sender_id === Auth::id() ? '-' : '+' }}{{ number_format($transfer->display_amount ?? ($transfer->send_amount ?? $transfer->amount ?? 0), 2) }} {{ $transfer->currency ?? $transfer->source_currency }}
                                            </p>
                                            <p class="transfer-info">
                                                @php
                                                    $isSender = Auth::check() && $transfer->sender_id === Auth::id();
                                                    
                                                    // Determine receiver name based on transfer type
                                                    if ($isSender) {
                                                        // User is sender - show receiver name
                                                        if ($transfer->receiver) {
                                                            // RULE 1: Wallet to Wallet - use receiver relationship
                                                            $displayName = trim(($transfer->receiver->first_name ?? '') . ' ' . ($transfer->receiver->last_name ?? ''));
                                                        } else {
                                                            // Cash Out - check if user is receiver or someone else
                                                            if ($transfer->receiver_first_name && $transfer->receiver_last_name) {
                                                                // RULE 3: Cash Out - Someone else is receiver
                                                                $displayName = trim($transfer->receiver_first_name . ' ' . $transfer->receiver_last_name);
                                                            } else {
                                                                // RULE 2: Cash Out - I'm the receiver
                                                                $displayName = trim((Auth::user()->first_name ?? '') . ' ' . (Auth::user()->last_name ?? ''));
                                                            }
                                                        }
                                                        
                                                        // Fallback if name is empty
                                                        if (empty($displayName)) {
                                                            $displayName = 'Unknown Receiver';
                                                        }
                                                        
                                                        echo 'To: ' . $displayName;
                                                    } else {
                                                        // User is receiver - show sender name
                                                        if ($transfer->sender) {
                                                            $displayName = trim(($transfer->sender->first_name ?? '') . ' ' . ($transfer->sender->last_name ?? ''));
                                                            if (empty($displayName)) {
                                                                $displayName = 'Unknown Sender';
                                                            }
                                                            echo 'From: ' . $displayName;
                                                        } else {
                                                            echo 'From: Unknown Sender';
                                                        }
                                                    }
                                                @endphp
                                            </p>
                                            <p class="transfer-date">{{ $transfer->created_at->format('M d, Y') }}</p>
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
                                <a href="#" class="btn-primary" onclick="openTransferModal(); return false;">Create First Transfer</a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="content-card lg:col-span-1">
                    <div class="card-header">
                        <h3 class="card-title">Quick Actions</h3>
                    </div>
                    <div class="card-content">
                        <div class="quick-actions">
                            <a href="#" class="action-btn" onclick="openTransferModal(); return false;">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </div>
                                <span>New Transfer</span>
                            </a>
                            <a href="{{ route('beneficiaries.create') }}" class="action-btn">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                    </svg>
                                </div>
                                <span>Add Beneficiary</span>
                            </a>
                            <a href="{{ route('transactions.index') }}" class="action-btn">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <span>View History</span>
                            </a>
                            <a href="{{ route('exchange.index') }}" class="action-btn">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                </div>
                                <span>Exchange</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Beneficiaries -->
                <div class="content-card lg:col-span-3">
                    <div class="card-header">
                        <h3 class="card-title">Recent Beneficiaries</h3>
                        <a href="{{ route('beneficiaries.index') }}" class="card-link">View All</a>
                    </div>
                    <div class="card-content">
                        @if($recentBeneficiaries->count() > 0)
                            <div class="beneficiaries-list">
                                @foreach($recentBeneficiaries as $beneficiary)
                                    <div class="beneficiary-item">
                                        <div class="beneficiary-avatar">
                                            {{ strtoupper(substr($beneficiary->first_name, 0, 1) . substr($beneficiary->last_name, 0, 1)) }}
                                        </div>
                                        <div class="beneficiary-details">
                                            <p class="beneficiary-name">{{ $beneficiary->first_name }} {{ $beneficiary->last_name }}</p>
                                            <p class="beneficiary-info">{{ $beneficiary->phone }}</p>
                                        </div>
                                        <a href="#" class="transfer-to-btn">Transfer</a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="empty-state">
                                <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                <p>No beneficiaries yet</p>
                                <a href="{{ route('beneficiaries.create') }}" class="btn-primary">Add Beneficiary</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>


    <!-- Transfer Modal -->
    <div id="transferModal" class="modal-overlay" style="display: none;">
        <div class="modal-container">
            <div class="modal-header">
                <h2 class="modal-title">New Transfer</h2>
                <button class="modal-close" onclick="closeTransferModal()">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <div id="transferAlert" class="transfer-alert" style="display:none;"></div>
                <div id="transferConfirmOverlay" class="transfer-confirm-overlay" style="display:none;">
                    <div class="transfer-confirm-card">
                        <h3>Send transfer?</h3>
                        <p>Are you sure you want to send this transfer?</p>
                        <div class="transfer-confirm-actions">
                            <button type="button" class="btn-secondary" onclick="hideTransferConfirm()">Cancel</button>
                            <button type="button" class="btn-primary" onclick="confirmWalletTransfer()">Confirm</button>
                        </div>
                    </div>
                </div>
                <div id="ltnAlertOverlay" class="transfer-confirm-overlay" style="display:none;">
                    <div class="transfer-confirm-card">
                        <h3>Cash Out Created</h3>
                        <p id="ltnAlertMessage" style="font-weight: 600; color: #111827; margin-bottom: 1rem;">Your LTN code is: <span id="ltnCodeDisplay" style="font-family: monospace; font-size: 1.1rem; color: #00b67a;">-</span></p>
                        <div class="transfer-confirm-actions">
                            <button type="button" class="btn-primary" id="copyLtnBtn" style="width: 100%;">Copy LTN</button>
                        </div>
                    </div>
                </div>
                <!-- Transfer Type Selection -->
                <div id="transferTypeSelection" class="transfer-type-selection">
                    <div class="transfer-type-card" onclick="selectTransferType('wallet_to_wallet')">
                        <div class="transfer-type-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <h3>Wallet to Wallet</h3>
                        <p>Transfer money to another user's wallet</p>
                    </div>
                    <div class="transfer-type-card" onclick="selectTransferType('cash_out')">
                        <div class="transfer-type-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3>Cash Out</h3>
                        <p>Request cash withdrawal with LTN code</p>
                    </div>
                </div>

                <!-- Wallet to Wallet Form -->
                <div id="walletToWalletForm" class="transfer-form" style="display: none;">
                    @php($transferBeneficiaries = $beneficiariesForTransfer ?? collect())
                    <form id="walletToWalletFormElement" onsubmit="submitWalletToWallet(event)">
                        <div class="form-group">
                            <label class="form-label">Choose Beneficiary</label>
                            <div class="beneficiary-select-wrapper" id="beneficiarySelectWrapper">
                                <div class="beneficiary-search-inline">
                                    <svg width="16" height="16" fill="none" stroke="#9CA3AF" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                                    </svg>
                                    <input type="text" id="beneficiarySearchInput" placeholder="Search beneficiary...">
                                </div>
                                <select name="beneficiary_select" class="form-input" id="beneficiarySelect">
                                    <option value="">Select beneficiary</option>
                                    @foreach($transferBeneficiaries as $beneficiary)
                                        <option
                                            value="{{ $beneficiary->phone }}"
                                            data-name="{{ $beneficiary->full_name }}"
                                            data-search="{{ strtolower(trim($beneficiary->full_name . ' ' . ($beneficiary->nickname ?? '') . ' ' . $beneficiary->phone)) }}"
                                        >
                                            {{ $beneficiary->full_name }} – {{ $beneficiary->phone }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <small id="beneficiarySelectionHint" class="helper-text"></small>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Receiver Mobile Number</label>
                            <input type="text" name="receiver_phone" id="walletReceiverPhone" class="form-input" placeholder="Enter phone number" required>
                        </div>
                        <div class="form-group mt-4">
                            <label for="receiver_name" class="form-label">Receiver Name</label>
                            <input type="text" id="receiver_name" name="receiver_name" class="form-input" placeholder="Receiver name" readonly>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Amount</label>
                            <input type="number" name="amount" step="0.01" min="0.01" class="form-input" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Currency</label>
                            <select name="currency" class="form-input" required>
                                <option value="">Select Currency</option>
                                <option value="USD">USD</option>
                                <option value="LBP">LBP</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Note (Optional)</label>
                            <textarea name="note" class="form-input" rows="3" placeholder="Add a note..."></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn-secondary" onclick="backToTypeSelection()">Back</button>
                            <button type="submit" class="btn-primary">Send</button>
                        </div>
                    </form>
                </div>

                <!-- Cash Out Form -->
                <div id="cashOutForm" class="transfer-form" style="display: none;">
                    <form id="cashOutFormElement" onsubmit="submitCashOut(event)">
                        <div class="form-group">
                            <label class="form-label">Receiver</label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="receiver_type" value="me" onchange="toggleReceiverFields()" required>
                                    <span>I'm the receiver</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="receiver_type" value="other" onchange="toggleReceiverFields()" required>
                                    <span>Someone else is the receiver</span>
                                </label>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Amount</label>
                            <input type="number" name="amount" step="0.01" min="0.01" class="form-input" placeholder="0.00" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Currency</label>
                            <select name="currency" class="form-input" required>
                                <option value="">Select Currency</option>
                                <option value="USD">USD</option>
                                <option value="LBP">LBP</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Fees</label>
                            <input type="text" id="feesDisplay" class="form-input" readonly value="0.00">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Receiver First Name</label>
                            <input type="text" name="receiver_first_name" id="receiver_first_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Receiver Last Name</label>
                            <input type="text" name="receiver_last_name" id="receiver_last_name" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Receiver Phone Number</label>
                            <input type="text" name="receiver_phone" id="receiver_phone" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Note (Optional)</label>
                            <textarea name="note" class="form-input" rows="3" placeholder="Add a note..."></textarea>
                        </div>
                        <div class="form-actions">
                            <button type="button" class="btn-secondary" onclick="backToTypeSelection()">Back</button>
                            <button type="submit" class="btn-primary">Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        const transferAlertEl = document.getElementById('transferAlert');
        const transferConfirmOverlay = document.getElementById('transferConfirmOverlay');
        let walletFormRef = null;

        function showTransferAlert(type, message) {
            if (!transferAlertEl) return;
            transferAlertEl.textContent = message;
            transferAlertEl.classList.remove('transfer-alert-success', 'transfer-alert-error');
            transferAlertEl.classList.add(type === 'success' ? 'transfer-alert-success' : 'transfer-alert-error');
            transferAlertEl.style.display = 'block';
        }

        function clearTransferAlert() {
            if (!transferAlertEl) return;
            transferAlertEl.style.display = 'none';
            transferAlertEl.textContent = '';
            transferAlertEl.classList.remove('transfer-alert-success', 'transfer-alert-error');
        }

        function openTransferModal() {
            document.getElementById('transferModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
            clearTransferAlert();
        }

        function closeTransferModal() {
            document.getElementById('transferModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            resetForms();
            walletFormRef = null;
            if (transferConfirmOverlay) {
                transferConfirmOverlay.style.display = 'none';
            }
        }

        function selectTransferType(type) {
            document.getElementById('transferTypeSelection').style.display = 'none';
            if (type === 'wallet_to_wallet') {
                document.getElementById('walletToWalletForm').style.display = 'block';
            } else {
                document.getElementById('cashOutForm').style.display = 'block';
            }
        }

        function backToTypeSelection() {
            document.getElementById('walletToWalletForm').style.display = 'none';
            document.getElementById('cashOutForm').style.display = 'none';
            document.getElementById('transferTypeSelection').style.display = 'flex';
        }

        function resetForms() {
            backToTypeSelection();
            document.getElementById('walletToWalletFormElement').reset();
            document.getElementById('cashOutFormElement').reset();
            toggleReceiverFields();
            // Reset fees display
            const feesDisplay = document.getElementById('feesDisplay');
            if (feesDisplay) {
                feesDisplay.value = '0.00';
            }
        }

        // Close modal when clicking outside
        document.getElementById('transferModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeTransferModal();
            }
        });

        // Cash Out receiver type toggle
        function toggleReceiverFields() {
            const receiverType = document.querySelector('input[name="receiver_type"]:checked')?.value;
            const firstNameField = document.getElementById('receiver_first_name');
            const lastNameField = document.getElementById('receiver_last_name');
            const phoneField = document.getElementById('receiver_phone');

            if (receiverType === 'me') {
                // Autofill with current user data
                firstNameField.value = '{{ Auth::user()->first_name ?? "" }}';
                lastNameField.value = '{{ Auth::user()->last_name ?? "" }}';
                phoneField.value = '{{ Auth::user()->phone ?? "" }}';
                // Use readonly instead of disabled so fields submit with form
                firstNameField.readOnly = true;
                lastNameField.readOnly = true;
                phoneField.readOnly = true;
                firstNameField.classList.add('readonly');
                lastNameField.classList.add('readonly');
                phoneField.classList.add('readonly');
            } else {
                firstNameField.value = '';
                lastNameField.value = '';
                phoneField.value = '';
                firstNameField.readOnly = false;
                lastNameField.readOnly = false;
                phoneField.readOnly = false;
                firstNameField.classList.remove('readonly');
                lastNameField.classList.remove('readonly');
                phoneField.classList.remove('readonly');
            }
        }

        // Calculate fees for cash out - live calculation
        function updateFeesDisplay() {
            const amountInput = document.querySelector('#cashOutFormElement input[name="amount"]');
            const currencySelect = document.querySelector('#cashOutFormElement select[name="currency"]');
            const feesDisplay = document.getElementById('feesDisplay');
            
            if (!amountInput || !feesDisplay) return;
            
            const amount = parseFloat(amountInput.value) || 0;
            const fees = (amount * 0.01).toFixed(2);
            const currency = currencySelect?.value || 'USD';
            
            if (currency === 'LBP') {
                feesDisplay.value = fees > 0 ? `${parseFloat(fees).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})} LBP` : '0.00 LBP';
            } else {
                feesDisplay.value = fees > 0 ? `$${fees}` : '$0.00';
            }
        }
        
        const cashOutAmountInput = document.querySelector('#cashOutFormElement input[name="amount"]');
        const cashOutCurrencySelect = document.querySelector('#cashOutFormElement select[name="currency"]');
        
        if (cashOutAmountInput) {
            cashOutAmountInput.addEventListener('input', updateFeesDisplay);
        }
        if (cashOutCurrencySelect) {
            cashOutCurrencySelect.addEventListener('change', updateFeesDisplay);
        }

        // Beneficiary select search + auto-fill
        const beneficiarySelectWrapper = document.getElementById('beneficiarySelectWrapper');
        const beneficiarySearchInput = document.getElementById('beneficiarySearchInput');
        const beneficiarySelect = document.getElementById('beneficiarySelect');
        const beneficiaryHint = document.getElementById('beneficiarySelectionHint');
        const beneficiaryPhoneInput = document.getElementById('walletReceiverPhone');

        function filterBeneficiaryOptions() {
            if (!beneficiarySelect) return;
            const query = (beneficiarySearchInput?.value || '').toLowerCase().trim();
            Array.from(beneficiarySelect.options).forEach((option, index) => {
                if (index === 0) {
                    option.hidden = false;
                    return;
                }
                const haystack = (option.dataset.search || option.textContent.toLowerCase());
                option.hidden = !!query && !haystack.includes(query);
            });
        }

        function openBeneficiarySearch() {
            if (!beneficiarySelectWrapper) return;
            beneficiarySelectWrapper.classList.add('active');
            if (beneficiarySearchInput) {
                beneficiarySearchInput.value = '';
                filterBeneficiaryOptions();
                beneficiarySearchInput.focus();
            }
        }

        function closeBeneficiarySearch() {
            if (!beneficiarySelectWrapper) return;
            beneficiarySelectWrapper.classList.remove('active');
            if (beneficiarySearchInput) {
                beneficiarySearchInput.value = '';
                filterBeneficiaryOptions();
            }
        }

        if (beneficiarySelect) {
            beneficiarySelect.addEventListener('focus', openBeneficiarySearch);
            beneficiarySelect.addEventListener('click', openBeneficiarySearch);
        }

        beneficiarySearchInput?.addEventListener('input', filterBeneficiaryOptions);

        beneficiarySelect?.addEventListener('change', () => {
            const option = beneficiarySelect.options[beneficiarySelect.selectedIndex];
            if (option && option.value) {
                if (beneficiaryPhoneInput) {
                    beneficiaryPhoneInput.value = option.value;
                }
                if (beneficiaryHint) {
                    beneficiaryHint.textContent = `${option.dataset.name} – ${option.value}`;
                }
            } else if (beneficiaryHint) {
                beneficiaryHint.textContent = '';
            }
            closeBeneficiarySearch();
        });

        document.addEventListener('click', (event) => {
            if (beneficiarySelectWrapper && !beneficiarySelectWrapper.contains(event.target)) {
                closeBeneficiarySearch();
            }
        });

        beneficiarySearchInput?.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                event.preventDefault();
                closeBeneficiarySearch();
                beneficiarySelect?.blur();
            }
        });

        function showTransferConfirm(form) {
            walletFormRef = form;
            if (transferConfirmOverlay) {
                transferConfirmOverlay.style.display = 'flex';
            }
        }

        function hideTransferConfirm() {
            if (transferConfirmOverlay) {
                transferConfirmOverlay.style.display = 'none';
            }
        }

        // Wallet to Wallet submission (two-step confirm)
        function submitWalletToWallet(event) {
            event.preventDefault();
            const form = event.target;
            showTransferConfirm(form);
        }

        function confirmWalletTransfer() {
            if (!walletFormRef) {
                console.error('walletFormRef is null');
                showTransferAlert('error', 'Form reference is missing. Please try again.');
                return;
            }

            const form = walletFormRef;
            
            // Collect form data properly
            const formData = new FormData(form);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }

            // Validate required fields
            if (!data.receiver_phone || !data.amount || !data.currency) {
                showTransferAlert('error', 'Please fill in all required fields.');
                return;
            }

            // Hide confirmation overlay first
            hideTransferConfirm();

            // Find submit button - try multiple selectors
            const submitBtn = form.querySelector('button[type="submit"]') || 
                            form.querySelector('.btn-primary[type="button"]') ||
                            document.querySelector('#walletToWalletFormElement button.btn-primary');
            
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Sending...';
            }

            // Show loading alert
            showTransferAlert('success', 'Processing transfer...');

            console.log('Sending transfer data:', data);

            fetch('{{ route("transfers.wallet-to-wallet") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showTransferAlert('success', 'Transfer completed successfully.');
                    setTimeout(() => {
                        closeTransferModal();
                        location.reload();
                    }, 1200);
                } else {
                    showTransferAlert('error', data.message || 'Transfer failed. Please try again.');
                    if (submitBtn) {
                        submitBtn.disabled = false;
                        submitBtn.textContent = 'Send';
                    }
                }
            })
            .catch(error => {
                console.error('Transfer error:', error);
                showTransferAlert('error', 'An error occurred. Please try again.');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Send';
                }
            });
        }

        // Cash Out submission
        function submitCashOut(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);

            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';

            fetch('{{ route("transfers.cash-out") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(Object.fromEntries(formData))
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show LTN code in alert popup (not as banner)
                    const ltnCode = data.ltn || data.ltn_code || 'N/A';
                    showLtnAlert(ltnCode);
                    // Reset form but keep modal open
                    form.reset();
                    toggleReceiverFields();
                    // Reset fees display
                    const feesDisplay = document.getElementById('feesDisplay');
                    if (feesDisplay) {
                        feesDisplay.value = '0.00';
                    }
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Request';
                } else {
                    showTransferAlert('error', data.message || 'Transfer failed. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Request';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showTransferAlert('error', 'An error occurred. Please try again.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Request';
            });
        }

        // Show LTN alert popup
        function showLtnAlert(ltnCode) {
            const ltnOverlay = document.getElementById('ltnAlertOverlay');
            const ltnCodeDisplay = document.getElementById('ltnCodeDisplay');
            const copyBtn = document.getElementById('copyLtnBtn');
            
            if (ltnOverlay && ltnCodeDisplay) {
                ltnCodeDisplay.textContent = ltnCode;
                ltnOverlay.style.display = 'flex';
                document.body.style.overflow = 'hidden';
                
                // Copy to clipboard function
                if (copyBtn) {
                    copyBtn.onclick = function() {
                        navigator.clipboard.writeText(ltnCode).then(function() {
                            const originalText = copyBtn.textContent;
                            copyBtn.textContent = 'Copied!';
                            copyBtn.style.background = 'linear-gradient(135deg, #00b67a, #009966)';
                            setTimeout(function() {
                                copyBtn.textContent = originalText;
                                copyBtn.style.background = 'linear-gradient(135deg, #F87171, #DC2626)';
                            }, 2000);
                        }).catch(function(err) {
                            console.error('Failed to copy:', err);
                            alert('Failed to copy LTN code. Please copy manually: ' + ltnCode);
                        });
                    };
                }
            }
        }

        // Hide LTN alert
        function hideLtnAlert() {
            const ltnOverlay = document.getElementById('ltnAlertOverlay');
            if (ltnOverlay) {
                ltnOverlay.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        // Close LTN alert when clicking outside
        document.getElementById('ltnAlertOverlay')?.addEventListener('click', function(e) {
            if (e.target === this) {
                hideLtnAlert();
            }
        });
    </script>

    <style>
        /* Balance Box Styles */
        .balance-box {
            background: #fff;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border: 1px solid #E5E7EB;
        }

        .balance-box-content {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .balance-display-section {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            align-items: center;
        }

        .balance-amount-wrapper {
            display: flex;
            align-items: center;
            gap: 1rem;
            width: 100%;
            justify-content: center;
        }

        .balance-amount {
            font-size: 2.5rem;
            font-weight: 700;
            color: #111827;
            letter-spacing: -0.02em;
            transition: filter 0.3s ease, opacity 0.3s ease, transform 0.3s ease;
            opacity: 1;
            transform: translateY(0);
        }

        .balance-amount.blurred {
            filter: blur(8px);
            user-select: none;
        }

        .balance-amount.fade-out {
            opacity: 0;
            transform: translateY(-5px);
        }

        .balance-amount.fade-in {
            opacity: 1;
            transform: translateY(0);
        }

        .eye-toggle-btn {
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            color: #6B7280;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .eye-toggle-btn:hover {
            background: #F3F4F6;
            color: #111827;
        }

        .eye-icon {
            width: 24px;
            height: 24px;
        }

        .currency-toggle {
            display: flex;
            gap: 0.5rem;
            background: #F3F4F6;
            padding: 0.25rem;
            border-radius: 12px;
            position: relative;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .currency-pill {
            padding: 0.625rem 1.5rem;
            border: none;
            background: transparent;
            color: #6B7280;
            font-weight: 600;
            font-size: 0.9375rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            min-width: 80px;
        }

        .currency-pill.active {
            background: #fff;
            color: #00b67a;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .currency-pill:hover:not(.active) {
            color: #111827;
        }

        @media (max-width: 640px) {
            .balance-amount {
                font-size: 2rem;
            }

            .balance-amount-wrapper {
                flex-direction: column;
                gap: 0.75rem;
            }

            .currency-toggle {
                width: 100%;
                justify-content: center;
            }

            .currency-pill {
                flex: 1;
            }
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000 !important; /* Above chatbot (999) */
            padding: 1rem;
        }

        .modal-container {
            background: #fff;
            border-radius: 16px;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            position: relative;
            z-index: 2001 !important; /* Above modal overlay */
            overflow-y: auto;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #E5E7EB;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e1e1e;
            margin: 0;
        }

        .modal-close {
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            background: #f9fafb;
            color: #1e1e1e;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .transfer-alert {
            margin-bottom: 1rem;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .transfer-alert-success {
            background: #DCFCE7;
            border: 1px solid #BBF7D0;
            color: #166534;
        }
        .transfer-alert-error {
            background: #FEE2E2;
            border: 1px solid #FCA5A5;
            color: #B91C1C;
        }

        .transfer-confirm-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15,23,42,0.18);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2001 !important; /* Above modal overlay (2000) */
        }
        #ltnAlertOverlay {
            position: fixed;
            z-index: 2002 !important; /* Above confirm overlay */
        }
        .transfer-confirm-card {
            background: #fff;
            border-radius: 16px;
            padding: 1.5rem 1.75rem;
            box-shadow: 0 20px 40px rgba(15,23,42,0.25);
            max-width: 380px;
            width: 100%;
            text-align: left;
        }
        .transfer-confirm-card h3 {
            margin: 0 0 0.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #111827;
        }
        .transfer-confirm-card p {
            margin: 0 0 1.25rem;
            font-size: 0.9rem;
            color: #6B7280;
        }
        .transfer-confirm-actions {
            display: flex;
            gap: 0.75rem;
        }

        /* Transfer Type Selection */
        .transfer-type-selection {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .transfer-type-card {
            flex: 1;
            min-width: 200px;
            padding: 2rem;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .transfer-type-card:hover {
            border-color: #00b67a;
            background: #f0fdf4;
        }

        .transfer-type-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 1rem;
            background: #f0fdf4;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #00b67a;
        }

        .transfer-type-card h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1e1e1e;
            margin: 0 0 0.5rem;
        }

        .transfer-type-card p {
            font-size: 0.875rem;
            color: #6b7280;
            margin: 0;
        }

        /* Form Styles */
        .transfer-form {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1.5px solid #E5E7EB;
            border-radius: 8px;
            font-size: 0.9375rem;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #00b67a;
            box-shadow: 0 0 0 3px rgba(0, 182, 122, 0.1);
        }

        .form-input:disabled {
            background: #f9fafb;
            cursor: not-allowed;
        }
        .form-input.readonly {
            background: #f9fafb;
            cursor: not-allowed;
        }

        .radio-group {
            display: flex;
            gap: 1rem;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.9375rem;
            color: #374151;
        }

        .radio-label input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #00b67a;
        }

        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-primary {
            flex: 1;
            padding: 0.875rem 1rem;
            background: linear-gradient(135deg, #00b67a, #009966);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 182, 122, 0.3);
        }

        .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-secondary {
            flex: 1;
            padding: 0.875rem 1rem;
            background: #fff;
            color: #6b7280;
            border: 1.5px solid #E5E7EB;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: #f9fafb;
            border-color: #d1d5db;
        }
        .beneficiary-select-wrapper {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .beneficiary-select-wrapper select {
            position: relative;
            z-index: 1;
        }
        .beneficiary-search-inline {
            display: none;
            align-items: center;
            gap: 0.4rem;
            padding: 0.6rem 0.8rem;
            border: 1.5px solid #E5E7EB;
            border-radius: 10px;
            background: #F9FAFB;
            box-shadow: inset 0 1px 2px rgba(15,23,42,0.06);
        }
        .beneficiary-search-inline input {
            border: none;
            background: transparent;
            width: 100%;
            outline: none;
            font-size: 0.9rem;
        }
        .beneficiary-select-wrapper.active .beneficiary-search-inline {
            display: flex;
        }
        .helper-text {
            display: block;
            margin-top: 0.35rem;
            font-size: 0.8rem;
            color: #6b7280;
        }

        /* Fix overlapping elements - ensure Quick Actions is clickable */
        .content-card,
        .card-content,
        .quick-actions,
        .action-btn {
            position: relative !important;
            z-index: 20 !important;
        }

        .transfers-list,
        .transfer-item {
            position: relative !important;
            z-index: 1 !important;
        }

        /* Ensure content grid works properly */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 1024px) {
            .content-grid {
                grid-template-columns: 2fr 1fr;
            }
            .content-grid .content-card.lg\:col-span-3 {
                grid-column: 1 / -1;
            }
        }

        /* Ensure action buttons are always clickable */
        .action-btn {
            pointer-events: auto !important;
            cursor: pointer !important;
        }
    </style>

    <script>
        // Balance Box JavaScript
        window.usdBalance = {{ $balance ?? 0 }};
        window.lbpBalance = {{ $balance_lbp ?? 0 }};
        const usdBalance = window.usdBalance;
        const lbpBalance = window.lbpBalance;

        let showBalance = true;
        let activeCurrency = 'USD';

        // Summary data from backend
        const summary = {
            sent_usd: {{ $total_sent_usd ?? 0 }},
            sent_lbp: {{ $total_sent_lbp ?? 0 }},
            receiver_balance_usd: {{ $receiver_balance_usd ?? 0 }},
            receiver_balance_lbp: {{ $receiver_balance_lbp ?? 0 }},
            pending_usd: {{ $pending_usd_total ?? 0 }},
            pending_lbp: {{ $pending_lbp_total ?? 0 }},
            beneficiaries: {{ $beneficiaries_count ?? 0 }}
        };

        function toggleEye() {
            showBalance = !showBalance;
            const balanceAmount = document.getElementById('balanceAmount');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (showBalance) {
                balanceAmount.classList.remove('blurred');
                // Eye open icon
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            } else {
                balanceAmount.classList.add('blurred');
                // Eye off icon
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
            }
            
            renderBalance();
        }

        function switchCurrency(currency) {
            activeCurrency = currency;
            
            // Update pill buttons
            const usdPill = document.getElementById('usdPill');
            const lbpPill = document.getElementById('lbpPill');
            
            if (currency === 'USD') {
                usdPill.classList.add('active');
                lbpPill.classList.remove('active');
            } else {
                lbpPill.classList.add('active');
                usdPill.classList.remove('active');
            }
            
            // Animate balance update when switching currency
            renderBalance(true);
            renderSummary();
        }

        function animateBalanceUpdate(newValue) {
            const balanceAmount = document.getElementById('balanceAmount');
            
            // Store current blur state
            const isBlurred = balanceAmount.classList.contains('blurred');
            
            // Step 1: Fade out
            balanceAmount.classList.remove('fade-in');
            balanceAmount.classList.add('fade-out');
            
            setTimeout(() => {
                // Step 2: Update value
                balanceAmount.textContent = newValue;
                
                // Step 3: Reapply blur state if needed
                if (isBlurred) {
                    balanceAmount.classList.add('blurred');
                } else {
                    balanceAmount.classList.remove('blurred');
                }
                
                // Step 4: Fade in
                balanceAmount.classList.remove('fade-out');
                balanceAmount.classList.add('fade-in');
                
                // Remove fade-in class after animation completes
                setTimeout(() => {
                    balanceAmount.classList.remove('fade-in');
                }, 300);
            }, 200);
        }

        function renderBalance(animate = false) {
            const balanceAmount = document.getElementById('balanceAmount');
            let formattedBalance = '';
            
            if (activeCurrency === 'USD') {
                formattedBalance = '$' + number_format(usdBalance, 2);
            } else {
                formattedBalance = number_format(lbpBalance, 0) + ' LBP';
            }
            
            if (animate) {
                // Use animation for currency switch
                animateBalanceUpdate(formattedBalance);
            } else {
                // Direct update for initial load or eye toggle
                balanceAmount.textContent = formattedBalance;
                
                // Reapply blur if needed
                if (!showBalance) {
                    balanceAmount.classList.add('blurred');
                } else {
                    balanceAmount.classList.remove('blurred');
                }
            }
        }

        function number_format(number, decimals) {
            const num = parseFloat(number) || 0;
            return num.toLocaleString('en-US', {
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals
            });
        }

        function renderSummary() {
            const sentEl = document.getElementById('summary-sent');
            const receivedEl = document.getElementById('summary-received');
            const pendingEl = document.getElementById('summary-pending');
            const beneficiariesEl = document.getElementById('summary-beneficiaries');

            // Use current balance from window variables (updated in real-time) instead of static summary
            const currentBalanceUsd = window.usdBalance ?? summary.receiver_balance_usd ?? 0;
            const currentBalanceLbp = window.lbpBalance ?? summary.receiver_balance_lbp ?? 0;

            if (activeCurrency === 'USD') {
                // Format USD values
                sentEl.textContent = '$' + number_format(summary.sent_usd, 2);
                receivedEl.textContent = '$' + number_format(currentBalanceUsd, 2);
                pendingEl.textContent = '$' + number_format(summary.pending_usd, 2);
            } else {
                // Format LBP values (no decimals)
                sentEl.textContent = number_format(summary.sent_lbp, 0) + ' LBP';
                receivedEl.textContent = number_format(currentBalanceLbp, 0) + ' LBP';
                pendingEl.textContent = number_format(summary.pending_lbp, 0) + ' LBP';
            }

            // Beneficiaries count doesn't depend on currency
            beneficiariesEl.textContent = summary.beneficiaries;
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            renderBalance();
            renderSummary();
            
            // Phone lookup for receiver name
            const receiverPhoneInput = document.getElementById('walletReceiverPhone');
            const receiverNameInput = document.getElementById('receiver_name');
            
            if (receiverPhoneInput && receiverNameInput) {
                receiverPhoneInput.addEventListener('input', function () {
                    const phone = this.value.trim();
                    
                    // Reset name field
                    receiverNameInput.value = "";
                    
                    if (phone.length < 6) {
                        return; // Do nothing until minimum length
                    }
                    
                    fetch(`{{ route('lookup.user-by-phone') }}?phone=${encodeURIComponent(phone)}`)
                        .then(res => res.json())
                        .then(data => {
                            if (!data.found) {
                                receiverNameInput.value = "No user found";
                                return;
                            }
                            
                            const fullName = (data.first_name || '') + " " + (data.last_name || '');
                            receiverNameInput.value = fullName.trim() || "No user found";
                        })
                        .catch(err => {
                            console.error('Error looking up user:', err);
                            receiverNameInput.value = "";
                        });
                });
            }
        });
    </script>

    <!-- Laravel Echo and Pusher JS for WebSockets -->
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.min.js"></script>
    <script>
        // Initialize Laravel Echo with Reverb for real-time notifications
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

        // Notification state
        let notificationCount = {{ $unreadCount }};
        const notificationBadge = document.getElementById('notificationBadge');
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationDropdown = document.getElementById('notificationDropdown');
        const notificationList = document.getElementById('notificationList');
        
        // Update badge on page load
        updateNotificationBadge(notificationCount);
        
        // Function to mark notification as read
        function markNotificationAsRead(notificationId, transferId) {
            // Mark as read via AJAX
            fetch(`/notifications/${notificationId}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                // Remove notification from UI
                const notificationElement = document.querySelector(`[data-notification-id="${notificationId}"]`);
                if (notificationElement) {
                    notificationElement.remove();
                }
                
                // Update badge count
                notificationCount = Math.max(0, notificationCount - 1);
                updateNotificationBadge(notificationCount);
                
                // Redirect to transaction if transfer ID provided
                if (transferId && data.encrypted_id) {
                    window.location.href = '{{ route("transactions.show", ":id") }}'.replace(':id', data.encrypted_id);
                } else if (transferId) {
                    // Try to get encrypted ID
                    fetch(`/api/encrypt-id/${transferId}`, {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(encryptData => {
                        if (encryptData.encrypted_id) {
                            window.location.href = '{{ route("transactions.show", ":id") }}'.replace(':id', encryptData.encrypted_id);
                        }
                    });
                }
            })
            .catch(error => {
                console.error('Error marking notification as read:', error);
            });
        }

        // Function to update notification badge
        function updateNotificationBadge(count) {
            notificationCount = count;
            if (count > 0) {
                notificationBadge.textContent = count;
                notificationBadge.style.display = 'flex';
            } else {
                notificationBadge.style.display = 'none';
            }
        }

        // Function to format time
        function formatTime(timeString) {
            const date = new Date(timeString);
            const now = new Date();
            const diff = now - date;
            const minutes = Math.floor(diff / 60000);
            const hours = Math.floor(diff / 3600000);
            const days = Math.floor(diff / 86400000);

            if (minutes < 1) return 'Just now';
            if (minutes < 60) return minutes + 'm ago';
            if (hours < 24) return hours + 'h ago';
            if (days < 7) return days + 'd ago';
            return date.toLocaleDateString();
        }

        // Function to format currency
        function formatCurrency(amount, currency) {
            if (currency === 'USD') {
                return '$' + parseFloat(amount).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            } else {
                return parseFloat(amount).toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 0 }) + ' LBP';
            }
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

        // Function to add notification to UI
        function addNotificationToUI(title, message, time, transferId = null) {
            // Increment badge count
            notificationCount++;
            updateNotificationBadge(notificationCount);

            // Create notification item
            const notificationItem = document.createElement('div');
            notificationItem.className = 'notification-item';
            notificationItem.style.cssText = 'padding: 0.75rem; border-bottom: 1px solid #F3F4F6; cursor: pointer; transition: background-color 0.2s;';
            notificationItem.onmouseover = function() { this.style.backgroundColor = '#F9FAFB'; };
            notificationItem.onmouseout = function() { this.style.backgroundColor = 'transparent'; };
            
            if (transferId) {
                notificationItem.style.cursor = 'pointer';
                notificationItem.onclick = function() {
                    // Use encrypted_id from event if available, otherwise fetch it
                    const encryptedId = window.transferEncryptedIds && window.transferEncryptedIds[transferId];
                    if (encryptedId) {
                        window.location.href = '{{ route("transactions.show", ":id") }}'.replace(':id', encryptedId);
                    } else {
                        // Fetch encrypted ID from server
                        fetch(`/api/encrypt-id/${transferId}`, {
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.encrypted_id) {
                                // Cache it
                                if (!window.transferEncryptedIds) {
                                    window.transferEncryptedIds = {};
                                }
                                window.transferEncryptedIds[transferId] = data.encrypted_id;
                                window.location.href = '{{ route("transactions.show", ":id") }}'.replace(':id', data.encrypted_id);
                            } else {
                                console.error('Failed to encrypt ID');
                            }
                        })
                        .catch(err => {
                            console.error('Error encrypting ID:', err);
                        });
                    }
                };
            }

            // Determine icon color based on title
            let iconColor = '#10B981'; // Default green
            if (title.includes('Received')) {
                iconColor = '#3B82F6'; // Blue
            } else if (title.includes('Updated')) {
                iconColor = '#F59E0B'; // Yellow/Orange
            }

            notificationItem.innerHTML = `
                <div style="display: flex; align-items: start; gap: 0.75rem;">
                    <div style="flex-shrink: 0; width: 40px; height: 40px; border-radius: 50%; background: ${iconColor}20; display: flex; align-items: center; justify-content: center;">
                        <svg width="20" height="20" fill="none" stroke="${iconColor}" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <p style="margin: 0; font-size: 0.875rem; font-weight: 600; color: #111827;">${title}</p>
                        <p style="margin: 0.25rem 0 0 0; font-size: 0.8125rem; color: #6B7280; line-height: 1.4;">${message}</p>
                        <p style="margin: 0.25rem 0 0 0; font-size: 0.75rem; color: #9CA3AF;">${formatTime(time)}</p>
                    </div>
                </div>
            `;

            // Prepend to list (newest first)
            notificationList.insertBefore(notificationItem, notificationList.firstChild);

            // Show toast notification
            showTransferAlert('success', message);

            // Auto-hide dropdown after 5 seconds if open
            if (notificationDropdown.style.display === 'block') {
                setTimeout(() => {
                    if (notificationDropdown.style.display === 'block') {
                        notificationDropdown.style.display = 'none';
                    }
                }, 5000);
            }
        }

        // Toggle notification dropdown
        if (notificationBtn && notificationDropdown) {
            notificationBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (notificationDropdown.style.display === 'block') {
                    notificationDropdown.style.display = 'none';
                } else {
                    notificationDropdown.style.display = 'block';
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
                    notificationDropdown.style.display = 'none';
                }
            });
        }

        // Listen for real-time notifications
        const userId = {{ Auth::id() }};
        
        if (window.Echo && userId) {
            // Listen to user's private channel
            window.Echo.private('user.' + userId)
                .listen('.MoneySent', (e) => {
                    console.log('MoneySent notification received:', e);
                    addNotificationToUI(e.title, e.message, e.time);
                    
                    // Update balance in real-time
                    if (e.balance !== undefined || e.balance_lbp !== undefined) {
                        // Update global balance variables
                        if (e.balance !== undefined) {
                            window.usdBalance = e.balance;
                        }
                        if (e.balance_lbp !== undefined) {
                            window.lbpBalance = e.balance_lbp;
                        }
                        
                        // Re-render balance display and summary
                        renderBalance();
                        renderSummary();
                    }
                })
                .listen('.MoneyReceived', (e) => {
                    console.log('MoneyReceived notification received:', e);
                    
                    // Get transfer ID and encrypted ID for notification click
                    const transferId = e.transfer?.id || null;
                    const encryptedId = e.transfer?.encrypted_id || null;
                    
                    // Cache encrypted ID if available
                    if (transferId && encryptedId) {
                        if (!window.transferEncryptedIds) {
                            window.transferEncryptedIds = {};
                        }
                        window.transferEncryptedIds[transferId] = encryptedId;
                    }
                    
                    // Add notification to UI with transfer ID
                    addNotificationToUI(e.title, e.message, e.time, transferId);
                    
                    // Show prominent success notification for received money
                    showProminentNotification('Money Received!', e.message, 'success');
                    
                    // Update balance in real-time
                    if (e.balance !== undefined || e.balance_lbp !== undefined) {
                        // Update global balance variables
                        if (e.balance !== undefined) {
                            window.usdBalance = e.balance;
                        }
                        if (e.balance_lbp !== undefined) {
                            window.lbpBalance = e.balance_lbp;
                        }
                        
                        // Re-render balance display with animation
                        renderBalance(true);
                        
                        // Update summary stats
                        renderSummary();
                    }
                })
                .listen('.CashoutStatusUpdated', (e) => {
                    console.log('CashoutStatusUpdated notification received:', e);
                    addNotificationToUI(e.title, e.message, e.time, e.transfer_id);
                    
                    // Update balance if provided
                    if (e.balance !== undefined || e.balance_lbp !== undefined) {
                        if (e.balance !== undefined) {
                            window.usdBalance = e.balance;
                        }
                        if (e.balance_lbp !== undefined) {
                            window.lbpBalance = e.balance_lbp;
                        }
                        renderBalance();
                        renderSummary();
                    }
                });
        }
    </script>

    
    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>

</body>
</html>

