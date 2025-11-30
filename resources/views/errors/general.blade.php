@extends('layouts.auth-animated')

@section('title', 'Error - Money Transfer')

@section('content')
<div class="login-card" style="text-align: center;">
    <div style="margin-bottom: 20px;">
        <svg style="width: 64px; height: 64px; color: #dc2626; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
        </svg>
    </div>

    <div class="welcome-container">
        <h2 class="welcome-title">Something went wrong</h2>
        <p class="welcome-subtitle">{{ $message ?? 'An unexpected error occurred. Please try again later.' }}</p>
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
