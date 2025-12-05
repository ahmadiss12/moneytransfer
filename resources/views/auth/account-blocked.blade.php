@extends('layouts.auth-animated')

@section('title', 'Account Blocked - Money Transfer')

@section('content')
<div class="login-card" style="text-align: center;">
    <!-- Blocked Icon -->
    <div style="margin-bottom: 20px;">
        <svg style="width: 64px; height: 64px; color: #ef4444; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
    </div>

    <div class="welcome-container">
        <h2 class="welcome-title">Account Blocked</h2>
        <p class="welcome-subtitle">
            Your account has been {{ ucfirst(auth()->user()->status ?? 'blocked') }}.
        </p>
        <p style="color: #6b7280; font-size: 14px; margin-top: 15px;">
            Please contact support if you believe this is an error.
        </p>
    </div>

    @if(session('error'))
        <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
            {{ session('error') }}
        </div>
    @endif

    <div class="additional-links">
        <div class="link-section">
            <p class="link-text">
                <a href="{{ route('logout') }}" class="create-account-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
            </p>
        </div>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>
@endsection

