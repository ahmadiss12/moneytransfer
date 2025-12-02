@extends('layouts.auth-animated')

@section('title', 'Forgot Password - Money Transfer')

@section('content')
<div class="login-card">
    <!-- Validation Error Alert -->
    @if ($errors->any())
        <div class="alert alert-error" style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: start; gap: 12px;">
            <svg style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div style="flex: 1;">
                <div style="font-weight: 600; margin-bottom: 8px;">Please fix the following errors:</div>
                <ul style="margin: 0; padding-left: 20px; list-style-type: disc;">
                    @foreach ($errors->all() as $error)
                        <li style="margin-bottom: 4px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Success Message -->
    @if (session('status'))
        <div class="alert alert-success" style="background-color: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('status') }}
        </div>
    @endif

    <!-- Welcome Message -->
    <div class="welcome-container">
        <h2 class="welcome-title">Forgot Password</h2>
        <p class="welcome-subtitle">Enter your email to receive a reset code</p>
    </div>

    <form method="POST" action="{{ route('password.send-code') }}" id="forgotPasswordForm">
        @csrf

        <!-- Email -->
        <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <input 
                id="email" 
                class="form-input" 
                type="email" 
                name="email" 
                value="{{ old('email') }}" 
                required 
                autofocus
                autocomplete="email"
                placeholder="you@example.com"
            />
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="form-group-large">
            <button 
                type="submit" 
                id="submitButton"
                class="btn-primary"
            >
                <span id="buttonText">Send Reset Code</span>
                <svg id="loadingSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>
    </form>

    <!-- Additional Links -->
    <div class="additional-links">
        <div class="link-section">
            <p class="link-text">
                Remember your password?
                <a href="{{ route('login') }}" class="create-account-link">
                    Sign in
                </a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('forgotPasswordForm').addEventListener('submit', function(e) {
        const button = document.getElementById('submitButton');
        const buttonText = document.getElementById('buttonText');
        const spinner = document.getElementById('loadingSpinner');
        
        button.disabled = true;
        buttonText.textContent = 'Sending...';
        spinner.classList.add('show');
    });
</script>
@endpush
@endsection
