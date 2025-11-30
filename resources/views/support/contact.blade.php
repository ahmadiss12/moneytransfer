@extends('layouts.auth-animated')

@section('title', 'Contact Us - Money Transfer')

@section('card-size', 'medium')

@section('content')
<div class="login-card" style="max-width: 600px;">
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
    @if (session('success'))
        <div class="alert alert-success" style="background-color: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <div style="display: flex; align-items: start; gap: 12px;">
                <svg style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div style="flex: 1;">
                    {{ session('success') }}
                </div>
            </div>
        </div>
    @endif

    <!-- Welcome Message -->
    <div class="welcome-container">
        <h2 class="welcome-title">Contact Us</h2>
        <p class="welcome-subtitle">We're here to help. Send us a message and we'll get back to you soon.</p>
    </div>

    <form method="POST" action="{{ route('support.submit') }}" id="contactForm">
        @csrf

        <!-- Full Name -->
        <div class="form-group">
            <label for="name" class="form-label">Full Name</label>
            <input 
                id="name" 
                class="form-input" 
                type="text" 
                name="name" 
                value="{{ old('name') }}" 
                required 
                autofocus
                placeholder="John Doe"
            />
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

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
                autocomplete="email"
                placeholder="you@example.com"
            />
            @error('email')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Phone -->
        <div class="form-group">
            <label for="phone" class="form-label">Phone Number</label>
            <input 
                id="phone" 
                class="form-input" 
                type="text" 
                name="phone" 
                value="{{ old('phone') }}" 
                required 
                placeholder="+961 3 123 456"
            />
            @error('phone')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Message -->
        <div class="form-group">
            <label for="message" class="form-label">Message</label>
            <textarea 
                id="message" 
                class="form-input" 
                name="message" 
                required 
                rows="6"
                maxlength="2000"
                placeholder="Tell us how we can help you..."
            >{{ old('message') }}</textarea>
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">
                <span id="charCount">0</span> / 2000 characters
            </small>
            @error('message')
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
                <span id="buttonText">Send Message</span>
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
                <a href="{{ route('login') }}" class="create-account-link">
                    Back to Login
                </a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Character counter for message textarea
        const messageTextarea = document.getElementById('message');
        const charCount = document.getElementById('charCount');
        
        if (messageTextarea && charCount) {
            charCount.textContent = messageTextarea.value.length;
            
            messageTextarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
            });
        }
    });

    document.getElementById('contactForm').addEventListener('submit', function(e) {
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
