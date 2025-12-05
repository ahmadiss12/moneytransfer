@extends('layouts.auth-animated')

@section('title', 'Pending Approval - Money Transfer')

@section('content')
<div class="login-card" style="text-align: center;">
    <!-- Pending Icon -->
    <div style="margin-bottom: 20px;">
        <svg style="width: 64px; height: 64px; color: #f59e0b; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
    </div>

    <div class="welcome-container">
        <h2 class="welcome-title">Pending Approval</h2>
        <p class="welcome-subtitle">
            Your account is pending approval. The admin will review your documents soon.
        </p>
        <p style="color: #6b7280; font-size: 14px; margin-top: 15px;">
            You will receive an email notification once your account has been reviewed.
        </p>
    </div>

    @if(session('success'))
        <div style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('info'))
        <div style="background: #dbeafe; color: #1e40af; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1.5rem;">
            {{ session('info') }}
        </div>
    @endif

    <div class="additional-links">
        <div class="link-section">
            <p class="link-text">
                @auth
                    <a href="{{ route('logout') }}" class="create-account-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('login') }}" class="create-account-link">
                        Go to Login
                    </a>
                @endauth
            </p>
        </div>
    </div>
</div>
@endsection
