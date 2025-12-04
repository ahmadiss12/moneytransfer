<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Review Request - Admin Dashboard</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <script src="{{ asset('js/script.js') }}"></script>
    <style>
        .validation-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            border-radius: 0.25rem;
            margin-bottom: 0.5rem;
        }
        .validation-indicator.valid {
            background: #d1fae5;
            color: #065f46;
        }
        .validation-indicator.invalid {
            background: #fee2e2;
            color: #991b1b;
        }
        .validation-check {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .validation-check.valid {
            background: #10b981;
            color: white;
        }
        .validation-check.invalid {
            background: #ef4444;
            color: white;
        }
        .document-image {
            max-width: 100%;
            max-height: 400px;
            border: 2px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-top: 0.5rem;
        }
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
        .status-banner {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .status-banner.complete {
            background: #d1fae5;
            color: #065f46;
            border: 2px solid #10b981;
        }
        .status-banner.incomplete {
            background: #fee2e2;
            color: #991b1b;
            border: 2px solid #ef4444;
        }
    </style>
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
                    <a href="{{ route('admin.pending.index', ['type' => $userRequest->account_type]) }}" style="text-decoration: none; color: #3b82f6; margin-bottom: 0.5rem; display: inline-block;">
                        ← Back to Pending Approvals
                    </a>
                    <h2 class="page-title">Review {{ ucfirst($userRequest->account_type) }} Request</h2>
                    <p class="page-subtitle">{{ $userRequest->account_type === 'agent' ? $userRequest->store_name : $userRequest->first_name . ' ' . $userRequest->last_name }}</p>
                </div>
            </header>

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

            <!-- Status Information -->
    <!-- 
            <div style="background: #fef3c7; color: #92400e; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem; border: 1px solid #fbbf24;">
                <strong>Current Status:</strong> 
                @if($userRequest->status === 'email_pending')
                    <span style="text-transform: uppercase; font-weight: 600;">Email Pending</span> - User has not verified their email yet.
                @elseif($userRequest->status === 'kyc_pending')
                    <span style="text-transform: uppercase; font-weight: 600;">KYC Pending</span> - User has verified email but not completed KYC information.
                @elseif($userRequest->status === 'pending_admin_approval')
                    <span style="text-transform: uppercase; font-weight: 600;">Pending Admin Approval</span> - Ready for admin review and approval.
                @else
                    <span style="text-transform: uppercase; font-weight: 600;">{{ ucfirst(str_replace('_', ' ', $userRequest->status)) }}</span>
                @endif
            </div>
    -->
            <!-- Validation Status Banner -->
            <div class="status-banner {{ $validation['is_complete'] ? 'complete' : 'incomplete' }}">
                <div class="validation-check {{ $validation['is_complete'] ? 'valid' : 'invalid' }}">
                    @if($validation['is_complete'])
                        <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    @else
                        <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    @endif
                </div>
                <div>
                    @if($validation['is_complete'])
                        <strong>All Required Information Complete</strong>
                        <p style="margin: 0.25rem 0 0 0; font-size: 0.875rem;">
                            This request is ready for approval. You can approve it to move it to the {{ $userRequest->account_type === 'agent' ? 'agents' : 'users' }} table.
                        </p>
                    @else
                        <strong>Missing Required Information</strong>
                        <p style="margin: 0.25rem 0 0 0; font-size: 0.875rem;">The following fields are missing: {{ implode(', ', $validation['missing_fields']) }}. Please wait until all required information is provided before approving.</p>
                    @endif
                </div>
            </div>

            <!-- Personal Information -->
            <div class="info-section">
                <h3 style="margin: 0 0 1rem 0; font-size: 1.25rem; font-weight: 600;">Personal Information</h3>
                
                <div class="info-row">
                    <div class="info-label">First Name</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->first_name) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->first_name) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->first_name))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->first_name ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Last Name</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->last_name) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->last_name) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->last_name))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->last_name ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->email) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->email) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->email))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->email ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Phone</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->phone) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->phone) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->phone))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->phone ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Gender</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->gender) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->gender) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->gender))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ ucfirst($userRequest->gender ?? 'Missing') }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Date of Birth</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->dob) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->dob) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->dob))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->dob ? $userRequest->dob->format('Y-m-d') : 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">City</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->city) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->city) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->city))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->city ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Country</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->country) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->country) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->country))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->country ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Address</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->address) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->address) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->address))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->address ?? 'Missing' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- ID Information -->
            <div class="info-section">
                <h3 style="margin: 0 0 1rem 0; font-size: 1.25rem; font-weight: 600;">ID Information</h3>
                
                <div class="info-row">
                    <div class="info-label">ID Type</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->id_type) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->id_type) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->id_type))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ ucfirst(str_replace('_', ' ', $userRequest->id_type ?? 'Missing')) }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">ID Number</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->id_number) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->id_number) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->id_number))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->id_number ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">ID Front Photo</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->id_front_path) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->id_front_path) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->id_front_path))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ !empty($userRequest->id_front_path) ? 'Uploaded' : 'Missing' }}
                        </div>
                        @if($userRequest->id_front_path)
                            <img src="{{ route('secure.file', $userRequest->id_front_path) }}" alt="ID Front" class="document-image">
                        @endif
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">ID Back Photo</div>
                    <div class="info-value">
                        @if($userRequest->id_type === 'national_id')
                            <div class="validation-indicator {{ !empty($userRequest->id_back_path) ? 'valid' : 'invalid' }}">
                                <div class="validation-check {{ !empty($userRequest->id_back_path) ? 'valid' : 'invalid' }}">
                                    @if(!empty($userRequest->id_back_path))
                                        <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    @endif
                                </div>
                                {{ !empty($userRequest->id_back_path) ? 'Uploaded' : 'Missing (Required for National ID)' }}
                            </div>
                        @else
                            <div class="validation-indicator {{ !empty($userRequest->id_back_path) ? 'valid' : 'valid' }}">
                                <div class="validation-check valid">
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                                {{ !empty($userRequest->id_back_path) ? 'Uploaded' : 'Optional (Not required for Passport)' }}
                            </div>
                        @endif
                        @if($userRequest->id_back_path)
                            <img src="{{ route('secure.file', $userRequest->id_back_path) }}" alt="ID Back" class="document-image">
                        @endif
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Selfie Photo</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->selfie_path) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->selfie_path) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->selfie_path))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ !empty($userRequest->selfie_path) ? 'Uploaded' : 'Missing' }}
                        </div>
                        @if($userRequest->selfie_path)
                            <img src="{{ route('secure.file', $userRequest->selfie_path) }}" alt="Selfie" class="document-image">
                        @endif
                    </div>
                </div>
            </div>

            @if($userRequest->account_type === 'agent')
            <!-- Agent Information -->
            <div class="info-section">
                <h3 style="margin: 0 0 1rem 0; font-size: 1.25rem; font-weight: 600;">Agent Information</h3>
                
                <div class="info-row">
                    <div class="info-label">Store Name</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->store_name) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->store_name) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->store_name))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->store_name ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Latitude</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->latitude) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->latitude) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->latitude))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->latitude ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Longitude</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->longitude) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->longitude) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->longitude))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->longitude ?? 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Working Hours Start</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->working_hours_start) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->working_hours_start) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->working_hours_start))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->working_hours_start ? \Carbon\Carbon::parse($userRequest->working_hours_start)->format('H:i') : 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Working Hours End</div>
                    <div class="info-value">
                        <div class="validation-indicator {{ !empty($userRequest->working_hours_end) ? 'valid' : 'invalid' }}">
                            <div class="validation-check {{ !empty($userRequest->working_hours_end) ? 'valid' : 'invalid' }}">
                                @if(!empty($userRequest->working_hours_end))
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                @else
                                    <svg style="width: 12px; height: 12px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                @endif
                            </div>
                            {{ $userRequest->working_hours_end ? \Carbon\Carbon::parse($userRequest->working_hours_end)->format('H:i') : 'Missing' }}
                        </div>
                    </div>
                </div>

                <div class="info-row">
                    <div class="info-label">Commission Rate</div>
                    <div class="info-value">
                        {{ $userRequest->commission_rate ?? '2.50' }}%
                    </div>
                </div>
            </div>
            @endif

            <!-- Action Buttons -->
            <div style="display: flex; gap: 1rem; margin-top: 2rem; padding: 1.5rem; background: white; border-radius: 0.5rem; border: 1px solid #e5e7eb;">
                @if(!in_array($userRequest->status, ['approved', 'rejected']))
                <form method="POST" action="{{ route('admin.pending.approve', $userRequest->id) }}" style="flex: 1;">
                    @csrf
                    @php
                        $canApprove = $validation['is_complete'];
                    @endphp
                    <button type="submit" 
                            style="width: 100%; padding: 0.75rem 1.5rem; background: {{ $canApprove ? '#10b981' : '#9ca3af' }}; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: {{ $canApprove ? 'pointer' : 'not-allowed' }};"
                            {{ !$canApprove ? 'disabled' : '' }}
                            title="{{ !$canApprove ? 'Missing required information' : 'Approve and move to ' . ($userRequest->account_type === 'agent' ? 'agents' : 'users') . ' table' }}">
                        Approve {{ ucfirst($userRequest->account_type) }}
                    </button>
                    @if(!$canApprove)
                        <p style="margin: 0.5rem 0 0 0; font-size: 0.75rem; color: #ef4444; text-align: center;">
                            Missing required information - cannot approve
                        </p>
                    @else
                        <p style="margin: 0.5rem 0 0 0; font-size: 0.75rem; color: #6b7280; text-align: center;">
                            Will be moved to {{ $userRequest->account_type === 'agent' ? 'agents' : 'users' }} table
                        </p>
                    @endif
                </form>
                <form method="POST" action="{{ route('admin.pending.reject', $userRequest->id) }}" style="flex: 1;">
                    @csrf
                    <input type="text" name="rejection_reason" placeholder="Rejection reason (optional)" 
                           style="width: 100%; padding: 0.5rem; margin-bottom: 0.5rem; border: 1px solid #d1d5db; border-radius: 0.25rem;">
                    <button type="submit" 
                            style="width: 100%; padding: 0.75rem 1.5rem; background: #ef4444; color: white; border: none; border-radius: 0.5rem; font-weight: 600; cursor: pointer;"
                            onclick="return confirm('Are you sure you want to reject and delete this request? This action cannot be undone.');">
                        Reject & Delete
                    </button>
                    <p style="margin: 0.5rem 0 0 0; font-size: 0.75rem; color: #6b7280; text-align: center;">
                        Will be removed from pending list
                    </p>
                </form>
                @else
                <div style="flex: 1; padding: 1rem; background: #f3f4f6; border-radius: 0.5rem; text-align: center;">
                    <p style="margin: 0; color: #6b7280;">This request has already been processed.</p>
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

