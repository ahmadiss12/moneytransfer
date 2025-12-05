@extends('layouts.auth-animated')

@section('title', 'Account Inactive - Money Transfer')

@section('content')
<div class="login-card" style="text-align: center;">
    <!-- Inactive Icon -->
    <div style="margin-bottom: 20px;">
        <svg style="width: 64px; height: 64px; color: #f59e0b; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>
        </svg>
    </div>

    <div class="welcome-container">
        <h2 class="welcome-title">Account Inactive</h2>
        <p class="welcome-subtitle">
            Your account is currently inactive.
        </p>
        <p style="color: #6b7280; font-size: 14px; margin-top: 15px;">
            Please contact support to reactivate your account.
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

