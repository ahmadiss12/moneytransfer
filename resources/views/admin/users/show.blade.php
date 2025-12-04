<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Details - Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <script src="{{ asset('js/script.js') }}"></script>
    <style>
        .info-section {
            background: white;
            padding: 1.5rem;
            border-radius: 0.5rem;
            border: 1px solid #e5e7eb;
            margin-bottom: 1.5rem;
        }
        .info-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #374151;
        }
        .info-value {
            color: #6b7280;
        }
    </style>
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
                <a href="{{ route('admin.users.index') }}" class="nav-item active">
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
        <main class="main-content">
            <header class="dashboard-header">
                <div class="header-left">
                    <a href="{{ route('admin.users.index') }}" style="text-decoration: none; color: #3b82f6; margin-bottom: 0.5rem; display: inline-block;">← Back to Users</a>
                    <h2 class="page-title">User Details</h2>
                    <p class="page-subtitle">{{ $user->first_name }} {{ $user->last_name }}</p>
                </div>
            </header>

            @if(session('success'))
                <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">{{ session('error') }}</div>
            @endif

            <!-- Personal Information -->
            <div class="info-section">
                <h3 style="margin: 0 0 1rem 0; font-size: 1.25rem; font-weight: 600;">Personal Information</h3>
                <div class="info-row">
                    <div class="info-label">Name</div>
                    <div class="info-value">{{ $user->first_name }} {{ $user->last_name }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $user->email ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Phone</div>
                    <div class="info-value">{{ $user->phone }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Gender</div>
                    <div class="info-value">{{ ucfirst($user->gender ?? 'N/A') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date of Birth</div>
                    <div class="info-value">{{ $user->dob ? $user->dob->format('Y-m-d') : 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">City</div>
                    <div class="info-value">{{ $user->city ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Country</div>
                    <div class="info-value">{{ $user->country ?? 'N/A' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Address</div>
                    <div class="info-value">{{ $user->address ?? 'N/A' }}</div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="info-section">
                <h3 style="margin: 0 0 1rem 0; font-size: 1.25rem; font-weight: 600;">Account Information</h3>
                <div class="info-row">
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span style="padding: 0.25rem 0.75rem; border-radius: 0.25rem; font-size: 0.875rem; font-weight: 500; 
                              background: {{ $user->status === 'active' ? '#d1fae5' : '#fee2e2' }}; 
                              color: {{ $user->status === 'active' ? '#065f46' : '#991b1b' }};">
                            {{ ucfirst($user->status) }}
                        </span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-label">Balance (USD)</div>
                    <div class="info-value">${{ number_format($user->balance ?? 0, 2) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Balance (LBP)</div>
                    <div class="info-value">{{ number_format($user->balance_lbp ?? 0, 2) }} LBP</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Preferred Currency</div>
                    <div class="info-value">{{ $user->preferred_currency ?? 'USD' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email Verified</div>
                    <div class="info-value">{{ $user->email_verified_at ? 'Yes (' . $user->email_verified_at->format('M d, Y') . ')' : 'No' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Joined</div>
                    <div class="info-value">{{ $user->created_at->format('M d, Y H:i') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Last Login</div>
                    <div class="info-value">{{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never' }}</div>
                </div>
            </div>

            <!-- ID Information -->
            @if($user->id_type)
            <div class="info-section">
                <h3 style="margin: 0 0 1rem 0; font-size: 1.25rem; font-weight: 600;">ID Information</h3>
                <div class="info-row">
                    <div class="info-label">ID Type</div>
                    <div class="info-value">{{ ucfirst(str_replace('_', ' ', $user->id_type)) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">ID Number</div>
                    <div class="info-value">{{ $user->id_number ?? 'N/A' }}</div>
                </div>
                @if($user->id_front_path)
                <div class="info-row">
                    <div class="info-label">ID Front</div>
                    <div class="info-value">
                        <img src="{{ route('secure.file', $user->id_front_path) }}" alt="ID Front" style="max-width: 300px; max-height: 200px; border: 1px solid #e5e7eb; border-radius: 0.5rem;">
                    </div>
                </div>
                @endif
                @if($user->id_back_path)
                <div class="info-row">
                    <div class="info-label">ID Back</div>
                    <div class="info-value">
                        <img src="{{ route('secure.file', $user->id_back_path) }}" alt="ID Back" style="max-width: 300px; max-height: 200px; border: 1px solid #e5e7eb; border-radius: 0.5rem;">
                    </div>
                </div>
                @endif
                @if($user->selfie_path)
                <div class="info-row">
                    <div class="info-label">Selfie</div>
                    <div class="info-value">
                        <img src="{{ route('secure.file', $user->selfie_path) }}" alt="Selfie" style="max-width: 300px; max-height: 200px; border: 1px solid #e5e7eb; border-radius: 0.5rem;">
                    </div>
                </div>
                @endif
            </div>
            @endif

            <!-- Actions -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem; padding: 1.5rem; background: white; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
                @if($user->status === 'active')
                    <form method="POST" action="{{ route('admin.users.deactivate', $user->id) }}" style="flex: 1;">
                        @csrf
                        <button type="submit" onclick="return confirm('Are you sure you want to deactivate this user?');" 
                                style="width: 100%; padding: 0.75rem 1.5rem; background: #f59e0b; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer;">
                            Deactivate User
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.users.activate', $user->id) }}" style="flex: 1;">
                        @csrf
                        <button type="submit" style="width: 100%; padding: 0.75rem 1.5rem; background: #10b981; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer;">
                            Activate User
                        </button>
                    </form>
                @endif
                <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" style="flex: 1;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');" 
                            style="width: 100%; padding: 0.75rem 1.5rem; background: #ef4444; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer;">
                        Delete User
                    </button>
                </form>
            </div>
        </main>
    </div>

    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>

