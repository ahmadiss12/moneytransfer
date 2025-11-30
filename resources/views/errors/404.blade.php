@extends('layouts.auth-animated')

@section('title', '404 - Page Not Found')

@section('content')
<div class="login-card" style="text-align: center;">
    <div style="margin-bottom: 20px;">
        <svg style="width: 64px; height: 64px; color: #dc2626; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
    </div>

    <div class="welcome-container">
        <h2 class="welcome-title">404 - Page Not Found</h2>
        <p class="welcome-subtitle">The page you're looking for doesn't exist or has been moved.</p>
    </div>

    <div class="additional-links">
        <div class="link-section">
            <p class="link-text">
                <a href="{{ route('login') }}" class="create-account-link">
                    Go to Login
                </a>
            </p>
        </div>
    </div>
</div>
@endsection

