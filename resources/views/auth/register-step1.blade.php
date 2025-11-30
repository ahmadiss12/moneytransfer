@extends('layouts.auth-animated')

@section('title', 'Register - Money Transfer')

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

    <!-- Welcome Message -->
    <div class="welcome-container">
        <h2 class="welcome-title">Create Account</h2>
        <p class="welcome-subtitle">Start your money transfer journey</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" id="registerForm">
        @csrf

        <!-- First Name -->
        <div class="form-group">
            <label for="first_name" class="form-label">First Name</label>
            <input 
                id="first_name" 
                class="form-input" 
                type="text" 
                name="first_name" 
                value="{{ old('first_name') }}" 
                required 
                autofocus 
                placeholder="John"
            />
            @error('first_name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Last Name -->
        <div class="form-group">
            <label for="last_name" class="form-label">Last Name</label>
            <input 
                id="last_name" 
                class="form-input" 
                type="text" 
                name="last_name" 
                value="{{ old('last_name') }}" 
                required 
                placeholder="Doe"
            />
            @error('last_name')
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
            <label for="phone_number" class="form-label">Phone Number</label>
            <input 
                id="phone_number" 
                class="form-input" 
                type="text" 
                name="phone_number" 
                value="{{ old('phone_number') }}" 
                required 
                placeholder="+961 3 123 456"
                pattern="\+961[0-9\s]+"
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Must start with +961</small>
            @error('phone_number')
                <div class="error-message">{{ $message }}</div>
            @enderror
            @error('phone')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input 
                id="password" 
                class="form-input"
                type="password"
                name="password"
                required 
                autocomplete="new-password"
                placeholder="••••••••"
            />
            @error('password')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <input 
                id="password_confirmation" 
                class="form-input"
                type="password"
                name="password_confirmation"
                required 
                autocomplete="new-password"
                placeholder="••••••••"
            />
        </div>

        <!-- Account Type -->
        <div class="form-group">
            <label class="form-label">Account Type</label>
            <div style="display: flex; gap: 20px; margin-top: 8px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input 
                        type="radio" 
                        name="account_type" 
                        value="user" 
                        {{ old('account_type', 'user') === 'user' ? 'checked' : '' }}
                        required
                        style="margin-right: 8px;"
                    >
                    <span>User</span>
                </label>
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input 
                        type="radio" 
                        name="account_type" 
                        value="agent" 
                        {{ old('account_type') === 'agent' ? 'checked' : '' }}
                        required
                        style="margin-right: 8px;"
                    >
                    <span>Agent</span>
                </label>
            </div>
            @error('account_type')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="form-group-large">
            <button 
                type="submit" 
                id="registerButton"
                class="btn-primary"
            >
                <span id="buttonText">Create Account</span>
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
                Already have an account?
                <a href="{{ route('login') }}" class="create-account-link">
                    Sign in
                </a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const button = document.getElementById('registerButton');
        const buttonText = document.getElementById('buttonText');
        const spinner = document.getElementById('loadingSpinner');
        
        button.disabled = true;
        buttonText.textContent = 'Creating account...';
        spinner.classList.add('show');
    });
</script>
@endpush
@endsection
