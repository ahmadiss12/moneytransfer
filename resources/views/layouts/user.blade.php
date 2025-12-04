<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Money Transfer')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body class="antialiased">
    <div class="dashboard-container">
        @include('user.partials.sidebar')

        <main class="main-content">
            <header class="dashboard-header">
                <div class="header-left">
                    <h2 class="page-title">@yield('page-title', 'Dashboard')</h2>
                    <p class="page-subtitle">@yield('page-subtitle', 'Manage your transfers with ease.')</p>
                </div>
                <div class="header-right">
                    <button class="notification-btn">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span class="notification-badge">3</span>
                    </button>
                    <div class="user-menu">
                        <div class="user-avatar">
                            {{ Auth::check() && Auth::user()->name ? strtoupper(substr(Auth::user()->name, 0, 1)) : 'U' }}
                        </div>
                    </div>
                </div>
            </header>

            @yield('content')
        </main>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>

