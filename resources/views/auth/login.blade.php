@extends('layouts.auth-animated')

@section('title', 'Login - Money Transfer')

@section('content')
<div class="login-card">
    <!-- Session Status -->
    @if (session('status'))
        <div class="session-status">
            {{ session('status') }}
        </div>
    @endif

    <!-- Error Message -->
    @if (session('error'))
        <div class="alert alert-error" style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: start; gap: 12px;">
            <svg style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div style="flex: 1;">
                {{ session('error') }}
            </div>
        </div>
    @endif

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
        <h2 class="welcome-title">Welcome Back</h2>
        <p class="welcome-subtitle">Sign in to manage your money transfers</p>
    </div>

    <form method="POST" action="{{ route('login') }}" id="loginForm">
        @csrf

        <!-- Email Address -->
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
                autocomplete="username"
                placeholder="you@example.com"
            />
            @if ($errors->has('email'))
                <div class="error-message">
                    {{ $errors->first('email') }}
                </div>
            @endif
        </div>

        <!-- Password -->
        <div class="form-group-large">
            <label for="password" class="form-label">Password</label>
            <input 
                id="password" 
                class="form-input"
                type="password"
                name="password"
                required 
                autocomplete="current-password"
                placeholder="••••••••"
            />
            @if ($errors->has('password'))
                <div class="error-message">
                    {{ $errors->first('password') }}
                </div>
            @endif
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="remember-forgot-container">
            <label for="remember_me" class="remember-me-label">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    class="remember-me-checkbox"
                    name="remember"
                >
                <span class="remember-me-text">Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" class="forgot-password-link">
                Forgot password?
            </a>
        </div>

        <!-- Submit Button -->
        <div class="form-group-large">
            <button 
                type="submit" 
                id="signInButton"
                class="btn-primary"
            >
                <span id="buttonText">Sign In</span>
                <svg id="loadingSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>
    </form>

    <!-- Divider -->
    <div class="divider-container" style="margin: 24px 0; display: flex; align-items: center; gap: 12px;">
        <div style="flex: 1; height: 1px; background-color: #e5e7eb;"></div>
        <span style="color: #6b7280; font-size: 14px;">or</span>
        <div style="flex: 1; height: 1px; background-color: #e5e7eb;"></div>
    </div>

    <!-- Social Login Buttons -->
    <div class="form-group-large" style="display: flex; flex-direction: column; gap: 12px;">
        <!-- Google Login Button -->
        <a 
            href="{{ route('google.login') }}" 
            class="google-login-button"
            style="display: flex; align-items: center; justify-content: center; gap: 12px; width: 100%; padding: 12px 24px; background-color: #ffffff; color: #374151; border: 1px solid #d1d5db; border-radius: 8px; font-size: 16px; font-weight: 600; text-decoration: none; transition: all 0.2s; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);"
            onmouseover="this.style.backgroundColor='#f9fafb'; this.style.borderColor='#9ca3af';" 
            onmouseout="this.style.backgroundColor='#ffffff'; this.style.borderColor='#d1d5db';"
        >
            <svg width="20" height="20" viewBox="0 0 24 24" style="flex-shrink: 0;">
                <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            <span>Continue with Google</span>
        </a>

        <!-- GitHub Login Button -->
        <a 
            href="{{ route('github.login') }}" 
            class="github-login-button"
            style="display: flex; align-items: center; justify-content: center; gap: 12px; width: 100%; padding: 12px 24px; background-color: #24292e; color: #ffffff; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; text-decoration: none; transition: background-color 0.2s;"
            onmouseover="this.style.backgroundColor='#1a1e22'" 
            onmouseout="this.style.backgroundColor='#24292e'"
        >
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24" style="flex-shrink: 0;">
                <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
            </svg>
            <span>Continue with GitHub</span>
        </a>
    </div>

    <!-- Additional Links -->
    <div class="additional-links">
        <!-- Create Account -->
        <div class="link-section">
            <p class="link-text">
                Don't have an account?
                <a href="{{ route('register') }}" class="create-account-link">
                    Create account
                </a>
            </p>
        </div>

        <!-- Contact Us -->
        <div class="link-section">
            <p class="link-text">
                Need help?
                <a href="{{ route('support.form') }}" class="contact-link">
                    Contact us
                </a>
                for any problems
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const button = document.getElementById('signInButton');
        const buttonText = document.getElementById('buttonText');
        const spinner = document.getElementById('loadingSpinner');
        
        button.disabled = true;
        buttonText.textContent = 'Signing in...';
        spinner.classList.add('show');
    });
</script>
@endpush
@endsection
