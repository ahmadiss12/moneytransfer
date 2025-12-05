<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Agent Dashboard - Money Transfer</title>
    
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
                <a href="{{ route('agent.dashboard') }}" class="nav-item active">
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
                <a href="{{ route('agent.transactions.index') }}" class="nav-item">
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
                <a href="{{ route('agent.history') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>History</span>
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
                    <h2 class="text-2xl font-bold text-gray-900 leading-tight">Agent Dashboard</h2>
                    <p class="text-sm text-gray-600 mt-0.5">
                        @if($agent && $agent->store_name)
                            {{ $agent->store_name }}
                        @else
                            Welcome back, {{ Auth::check() && Auth::user()->name ? Auth::user()->name : 'Agent' }}!
                        @endif
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <!-- Currency Selector -->
                    <select id="currency-select" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="USD" {{ ($stats['currency'] ?? 'USD') === 'USD' ? 'selected' : '' }}>USD</option>
                        <option value="LBP" {{ ($stats['currency'] ?? 'USD') === 'LBP' ? 'selected' : '' }}>LBP</option>
                    </select>
                    <button class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <div class="w-9 h-9 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold text-sm">
                        {{ Auth::check() && Auth::user()->name ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'A' }}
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
                $showApprovalBanner = $profileCompleted && $user && $user->status === 'pending_approval';
            @endphp
            @if ($showApprovalBanner)
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border-2 border-blue-400 rounded-lg p-4 mb-6 flex items-center gap-3 shadow-sm">
                    <svg class="w-6 h-6 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-base font-semibold text-blue-900 mb-0.5">Waiting for Admin Approval</h3>
                        <p class="text-sm text-blue-800">Your profile has been submitted successfully. Please wait for admin approval to access all features.</p>
                    </div>
                </div>
            @endif

            <!-- Status Banner -->
            @if(isset($pendingRequest) && $pendingRequest)
                    <div class="status-banner status-banner-warning">
                        <svg class="status-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div class="status-content">
                            <p class="status-title">Account Pending Approval</p>
                            <p class="status-text">Your agent account is awaiting admin approval. You'll be notified once approved.</p>
                        </div>
                    </div>
            @elseif($agent && isset($agent->is_suspended) && $agent->is_suspended)
                    <div class="status-banner status-banner-error">
                        <svg class="status-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="status-content">
                            <p class="status-title">Account Suspended</p>
                            <p class="status-text">{{ $agent->suspension_reason ?? 'Your account has been suspended. Please contact support.' }}</p>
                        </div>
                    </div>
                @else
                    <div class="status-banner status-banner-success">
                        <svg class="status-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="status-content">
                            <p class="status-title">Account Active</p>
                            <p class="status-text">Your store is open and ready to process transfers.</p>
                        </div>
                    </div>
            @endif
        

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-600 mb-1">Total Transactions</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_transfers'] }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-600 mb-1">Pending</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_transfers'] }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-600 mb-1">Completed</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['completed_transfers'] }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-600 mb-1">Total Commission</p>
                        <p class="text-2xl font-bold text-gray-900">${{ number_format($stats['total_commission'], 2) }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-600 mb-1">Account Balance</p>
                        <p class="text-2xl font-bold text-gray-900" id="balance-display">
                            @if(($stats['currency'] ?? 'USD') === 'LBP')
                                {{ number_format($stats['account_balance'], 0) }} LBP
                            @else
                                ${{ number_format($stats['account_balance'], 2) }}
                            @endif
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm p-5 border border-gray-100 flex items-center gap-4 h-full">
                    <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-600 mb-1">Today's Transfers</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['today_transfers'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Currency Exchange -->
            <div class="content-card" style="margin-bottom: 2rem;">
                <div class="card-header">
                    <h3 class="card-title">Currency Exchange</h3>
                </div>
                <div class="card-content">
                    <div class="alert alert-info" style="margin-bottom: 1.5rem;">
                        <strong>Exchange Rate:</strong> 1 USD = 90,000 LBP
                    </div>
                    <form id="exchange-form" class="filters-form">
                        <div class="filters-grid">
                            <div class="filter-group">
                                <label for="exchange_from" class="filter-label">From Currency</label>
                                <select name="from_currency" id="exchange_from" class="filter-input" required>
                                    <option value="USD">USD</option>
                                    <option value="LBP">LBP</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <label for="exchange_amount" class="filter-label">Amount</label>
                                <input type="number" name="amount" id="exchange_amount" step="0.01" min="0.01" class="filter-input" placeholder="0.00" required>
                            </div>
                            <div class="filter-group">
                                <label for="exchange_to" class="filter-label">To Currency</label>
                                <select name="to_currency" id="exchange_to" class="filter-input" required>
                                    <option value="LBP">LBP</option>
                                    <option value="USD">USD</option>
                                </select>
                            </div>
                            <div class="filter-group">
                                <button type="submit" class="filter-btn" id="exchange-btn">Exchange</button>
                            </div>
                        </div>
                        <div id="exchange-result" style="margin-top: 1rem; display: none;"></div>
                    </form>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="content-grid">
                <!-- Recent Transfers -->
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Transactions</h3>
                        <a href="{{ route('agent.transactions.index') }}" class="card-link">View All</a>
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
                                            </p>
                                            <p class="transfer-date">{{ $transfer->created_at ? $transfer->created_at->format('M d, Y H:i') : 'N/A' }}</p>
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
                                <p>No transactions yet</p>
                                <p class="empty-text-small">Transactions will appear here once customers start using your store.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Quick Actions</h3>
                    </div>
                    <div class="card-content">
                        <div class="quick-actions">
                            <a href="{{ route('agent.transactions.create') }}" class="action-btn">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </div>
                                <span>Create Transaction</span>
                            </a>
                            <a href="{{ route('agent.transactions.index') }}" class="action-btn">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <span>View Transactions</span>
                            </a>
                            <a href="{{ route('agent.commissions.index') }}" class="action-btn">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <span>View Commissions</span>
                            </a>
                            <a href="{{ route('agent.store-settings.edit') }}" class="action-btn">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </div>
                                <span>Store Settings</span>
                            </a>
                            <a href="{{ route('agent.profile.edit') }}" class="action-btn">
                                <div class="action-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <span>Profile</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        // Currency selector
        const currencySelect = document.getElementById('currency-select');
        const balanceDisplay = document.getElementById('balance-display');
        const currentBalance = {{ $stats['account_balance'] }};
        const currentCurrency = '{{ $stats['currency'] ?? 'USD' }}';
        
        if (currencySelect) {
            currencySelect.addEventListener('change', function() {
                const selectedCurrency = this.value;
                
                // Update currency preference via AJAX
                fetch('{{ route('agent.currency.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        currency: selectedCurrency
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update balance display
                        if (selectedCurrency === 'LBP') {
                            balanceDisplay.textContent = new Intl.NumberFormat('en-US').format(data.balance) + ' LBP';
                        } else {
                            balanceDisplay.textContent = '$' + parseFloat(data.balance).toFixed(2);
                        }
                        
                        // Reload page to update all currency displays
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    }
                })
                .catch(error => {
                    console.error('Error updating currency:', error);
                    alert('Failed to update currency. Please try again.');
                });
            });
        }
        
        // Currency Exchange Form
        const exchangeForm = document.getElementById('exchange-form');
        const exchangeResult = document.getElementById('exchange-result');
        const exchangeBtn = document.getElementById('exchange-btn');
        const exchangeFrom = document.getElementById('exchange_from');
        const exchangeTo = document.getElementById('exchange_to');
        
        // Update "To" currency when "From" changes
        if (exchangeFrom && exchangeTo) {
            exchangeFrom.addEventListener('change', function() {
                exchangeTo.value = this.value === 'USD' ? 'LBP' : 'USD';
            });
            
            exchangeTo.addEventListener('change', function() {
                exchangeFrom.value = this.value === 'USD' ? 'LBP' : 'USD';
            });
        }
        
        if (exchangeForm) {
            exchangeForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const data = {
                    from_currency: formData.get('from_currency'),
                    to_currency: formData.get('to_currency'),
                    amount: parseFloat(formData.get('amount'))
                };
                
                if (!data.amount || data.amount <= 0) {
                    alert('Please enter a valid amount');
                    return;
                }
                
                exchangeBtn.disabled = true;
                exchangeBtn.textContent = 'Exchanging...';
                exchangeResult.style.display = 'none';
                
                fetch('{{ route('agent.exchange') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    exchangeBtn.disabled = false;
                    exchangeBtn.textContent = 'Exchange';
                    
                    if (result.success) {
                        const toAmountFormatted = result.to_currency === 'LBP' 
                            ? parseFloat(result.to_amount).toFixed(0) 
                            : parseFloat(result.to_amount).toFixed(2);
                        const fromAmountFormatted = result.from_currency === 'LBP'
                            ? parseFloat(result.from_amount).toFixed(0)
                            : parseFloat(result.from_amount).toFixed(2);
                        
                        // Ensure rate is a number
                        const rate = parseFloat(result.rate) || 0;
                        const rateFormatted = rate > 1 ? rate.toFixed(0) : rate.toFixed(6);
                        
                        exchangeResult.innerHTML = `
                            <div class="alert alert-success">
                                <strong>Exchange Successful!</strong><br>
                                ${fromAmountFormatted} ${result.from_currency} = ${toAmountFormatted} ${result.to_currency}<br>
                                <small>Rate: 1 ${result.from_currency} = ${rateFormatted} ${result.to_currency}</small><br>
                                <strong>New Balances:</strong><br>
                                USD: $${parseFloat(result.usd_balance).toFixed(2)}<br>
                                LBP: ${parseFloat(result.lbp_balance).toFixed(0)} LBP
                            </div>
                        `;
                        exchangeResult.style.display = 'block';
                        exchangeForm.reset();
                        
                        // Reload page after 2 seconds to update balances
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    } else {
                        exchangeResult.innerHTML = `<div class="alert alert-error">${result.message}</div>`;
                        exchangeResult.style.display = 'block';
                    }
                })
                .catch(error => {
                    exchangeBtn.disabled = false;
                    exchangeBtn.textContent = 'Exchange';
                    console.error('Error exchanging currency:', error);
                    exchangeResult.innerHTML = `<div class="alert alert-error">An error occurred. Please try again.</div>`;
                    exchangeResult.style.display = 'block';
                });
            });
        }
    </script>
    
    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>

