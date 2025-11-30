@extends('layouts.auth-animated')

@section('title', 'Verify Your Email - Money Transfer')

@section('content')
<div class="login-card" style="text-align: center;">
    @if ($errors->has('expired'))
        <div class="alert alert-error" style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            {{ $errors->first('expired') }}
        </div>
    @else
        <!-- Success Icon -->
        <div style="margin-bottom: 20px;">
            <svg style="width: 64px; height: 64px; color: #10b981; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
        </div>
    @endif

    <div class="welcome-container">
        <h2 class="welcome-title">Check Your Email</h2>
        <p class="welcome-subtitle">
            @if ($errors->has('expired'))
                Your verification link has expired. Please register again.
            @else
                We've sent a verification link to your email address. Click the link in the email to verify your account.
            @endif
        </p>
    </div>

    <div class="additional-links">
        <div class="link-section">
            <p class="link-text">
                <a href="{{ route('register') }}" class="create-account-link">
                    Back to Registration
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
