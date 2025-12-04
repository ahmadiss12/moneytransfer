@extends('layouts.auth-animated')

@section('title', 'Verify WhatsApp - Money Transfer')

@section('content')
<div class="login-card">
    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success" style="background-color: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Alert -->
    @if ($errors->any())
        <div class="alert alert-error" style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <div style="font-weight: 600; margin-bottom: 8px;">Please fix the following errors:</div>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Welcome Message -->
    <div class="welcome-container">
        <h2 class="welcome-title">Verify WhatsApp</h2>
        <p class="welcome-subtitle">Enter the 6-digit code sent to your WhatsApp</p>
        <p style="color: #6b7280; font-size: 14px; margin-top: 8px;">
            Phone: {{ $user->phone }}
        </p>
    </div>

    <!-- Verify OTP Form -->
    <form method="POST" action="{{ route('verify.whatsapp.store') }}" id="verifyForm">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user->id }}">

        <!-- OTP Input -->
        <div class="form-group">
            <label for="otp" class="form-label">Verification Code</label>
            <input 
                id="otp" 
                class="form-input" 
                type="text" 
                name="otp" 
                value="{{ old('otp') }}" 
                required 
                autofocus 
                maxlength="6"
                pattern="[0-9]{6}"
                placeholder="000000"
                style="text-align: center; font-size: 24px; letter-spacing: 8px; font-weight: 600;"
            />
            @error('otp')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="form-group-large">
            <button 
                type="submit" 
                id="verifyButton"
                class="btn-primary"
            >
                <span id="buttonText">Verify</span>
                <svg id="loadingSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>
    </form>

    <!-- Resend OTP Form -->
    <form method="POST" action="{{ route('verify.whatsapp.resend') }}" id="resendForm" style="margin-top: 20px;">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <div style="text-align: center;">
            <p style="color: #6b7280; font-size: 14px; margin-bottom: 12px;">
                Didn't receive the code?
            </p>
            <button 
                type="submit" 
                class="btn-secondary"
                style="background: transparent; color: #3b82f6; border: 1px solid #3b82f6; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 14px;"
            >
                Resend Code
            </button>
        </div>
    </form>

    <!-- Additional Links -->
    <div class="additional-links" style="margin-top: 30px;">
        <div class="link-section">
            <p class="link-text">
                Already verified?
                <a href="{{ route('login') }}" class="create-account-link">
                    Sign in
                </a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-focus and format OTP input
    const otpInput = document.getElementById('otp');
    otpInput.addEventListener('input', function(e) {
        // Only allow numbers
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    // Submit form on Enter
    otpInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('verifyForm').submit();
        }
    });

    document.getElementById('verifyForm').addEventListener('submit', function(e) {
        const button = document.getElementById('verifyButton');
        const buttonText = document.getElementById('buttonText');
        const spinner = document.getElementById('loadingSpinner');
        
        button.disabled = true;
        buttonText.textContent = 'Verifying...';
        spinner.classList.add('show');
    });
</script>
@endpush
@endsection

