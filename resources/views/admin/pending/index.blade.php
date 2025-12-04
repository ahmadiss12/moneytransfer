<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pending Approvals - Admin Dashboard</title>
    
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
                <a href="{{ route('admin.dashboard') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.pending.index', ['type' => 'all']) }}" class="nav-item active">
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
                <a href="{{ route('admin.dashboard') }}" style="text-decoration: none; color: #3b82f6; margin-bottom: 0.5rem; display: inline-block;">← Back to Dashboard</a>
                    <h2 class="page-title">Pending Approvals</h2>
                    <p class="page-subtitle">Review and approve pending user and agent registrations</p>
                </div>
            </header>

            <!-- Filter Tabs -->
            <div style="margin-bottom: 2rem; display: flex; gap: 1rem; border-bottom: 2px solid #e5e7eb;">
                <a href="{{ route('admin.pending.index', ['type' => 'all']) }}" 
                   style="padding: 0.75rem 1.5rem; text-decoration: none; color: {{ $type === 'all' ? '#3b82f6' : '#6b7280' }}; border-bottom: 2px solid {{ $type === 'all' ? '#3b82f6' : 'transparent' }}; margin-bottom: -2px;">
                    All ({{ \App\Models\UserRequest::whereNotIn('status', ['approved', 'rejected'])->count() }})
                </a>
                <a href="{{ route('admin.pending.index', ['type' => 'user']) }}" 
                   style="padding: 0.75rem 1.5rem; text-decoration: none; color: {{ $type === 'user' ? '#3b82f6' : '#6b7280' }}; border-bottom: 2px solid {{ $type === 'user' ? '#3b82f6' : 'transparent' }}; margin-bottom: -2px;">
                    Users ({{ \App\Models\UserRequest::where('account_type', 'user')->whereNotIn('status', ['approved', 'rejected'])->count() }})
                </a>
                <a href="{{ route('admin.pending.index', ['type' => 'agent']) }}" 
                   style="padding: 0.75rem 1.5rem; text-decoration: none; color: {{ $type === 'agent' ? '#3b82f6' : '#6b7280' }}; border-bottom: 2px solid {{ $type === 'agent' ? '#3b82f6' : 'transparent' }}; margin-bottom: -2px;">
                    Agents ({{ \App\Models\UserRequest::where('account_type', 'agent')->whereNotIn('status', ['approved', 'rejected'])->count() }})
                </a>
            </div>

            <!-- Success/Error Messages -->
            @if(session('success'))
                <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Pending Requests List -->
            <div class="content-card">
                <div class="card-content">
                    @if($pendingRequests->count() > 0)
                        <div style="display: grid; gap: 1rem;">
                            @foreach($pendingRequests as $request)
                                <a href="{{ route('admin.pending.show', $request->id) }}" 
                                   style="display: block; padding: 1.5rem; background: white; border: 1px solid #e5e7eb; border-radius: 0.5rem; text-decoration: none; color: inherit; transition: all 0.2s;">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <div style="display: flex; gap: 1rem; align-items: center;">
                                            <div style="width: 48px; height: 48px; border-radius: 50%; background: #3b82f6; color: white; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                                                {{ strtoupper(substr($request->account_type === 'agent' ? ($request->store_name ?? 'A') : ($request->first_name ?? 'U'), 0, 1)) }}
                                            </div>
                                            <div>
                                                <h3 style="margin: 0; font-size: 1.125rem; font-weight: 600;">
                                                    @if($request->account_type === 'agent')
                                                        {{ $request->store_name ?? 'N/A' }}
                                                    @else
                                                        {{ $request->first_name }} {{ $request->last_name }}
                                                    @endif
                                                </h3>
                                                <p style="margin: 0.25rem 0 0 0; color: #6b7280; font-size: 0.875rem;">
                                                    @if($request->account_type === 'agent')
                                                        {{ $request->first_name }} {{ $request->last_name }} • {{ $request->city ?? 'N/A' }}
                                                    @else
                                                        {{ $request->email }} • {{ $request->city ?? 'N/A' }}
                                                    @endif
                                                </p>
                                                <p style="margin: 0.25rem 0 0 0; color: #9ca3af; font-size: 0.75rem;">
                                                    Applied: {{ $request->created_at->format('M d, Y H:i') }}
                                                </p>
                                                @if(isset($request->validation) && !$request->validation['is_complete'])
                                                    <p style="margin: 0.5rem 0 0 0; color: #ef4444; font-size: 0.75rem; font-weight: 500;">
                                                        ⚠️ Missing: {{ count($request->validation['missing_fields']) }} field(s)
                                                    </p>
                                                @elseif(isset($request->validation) && $request->validation['is_complete'])
                                                    <p style="margin: 0.5rem 0 0 0; color: #10b981; font-size: 0.75rem; font-weight: 500;">
                                                        ✓ Ready for approval
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 1rem;">
                                            <span style="padding: 0.5rem 1rem; background: #fef3c7; color: #92400e; border-radius: 0.25rem; font-size: 0.875rem; font-weight: 500;">
                                                {{ ucfirst($request->account_type) }}
                                            </span>
                                            @php
                                                $statusColors = [
                                                    'email_pending' => ['bg' => '#fee2e2', 'color' => '#991b1b', 'label' => 'Email Pending'],
                                                    'kyc_pending' => ['bg' => '#fef3c7', 'color' => '#92400e', 'label' => 'KYC Pending'],
                                                    'pending_admin_approval' => ['bg' => '#dbeafe', 'color' => '#1e40af', 'label' => 'Ready for Approval'],
                                                ];
                                                $statusInfo = $statusColors[$request->status] ?? ['bg' => '#f3f4f6', 'color' => '#6b7280', 'label' => ucfirst(str_replace('_', ' ', $request->status))];
                                            @endphp
                                            <span style="padding: 0.5rem 1rem; background: {{ $statusInfo['bg'] }}; color: {{ $statusInfo['color'] }}; border-radius: 0.25rem; font-size: 0.75rem; font-weight: 500;">
                                                {{ $statusInfo['label'] }}
                                            </span>
                                            <svg style="width: 20px; height: 20px; color: #9ca3af;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        <div style="margin-top: 2rem;">
                            {{ $pendingRequests->links() }}
                        </div>
                    @else
                        <div class="empty-state">
                            <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p>No pending approvals</p>
                            <p class="empty-text-small">All requests have been reviewed.</p>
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

