<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Reset Code - Money Transfer</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/css/auth.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <!-- Background Gradient Orbs -->
    <div class="background-container">
        <div class="gradient-orb gradient-orb-1"></div>
        <div class="gradient-orb gradient-orb-2"></div>
        <div class="gradient-orb gradient-orb-3"></div>
        
        <!-- Geometric shapes -->
        <div class="geometric-shape geometric-shape-1"></div>
        <div class="geometric-shape geometric-shape-2"></div>
        <div class="geometric-shape geometric-shape-3"></div>
        
        <!-- Subtle grid pattern -->
        <div class="grid-pattern"></div>
        
        <!-- Animated Background Currency Symbols -->
        <div class="currency-symbol dollar-bounce currency-symbol-1">$</div>
        <div class="currency-symbol currency-symbol-2">€</div>
        <div class="currency-symbol currency-symbol-3">£</div>
        <div class="currency-symbol currency-symbol-4">¥</div>
        <div class="currency-symbol dollar-bounce currency-symbol-5">$</div>
        <div class="currency-symbol currency-symbol-6">€</div>
        <div class="currency-symbol currency-symbol-7">£</div>
        <div class="currency-symbol currency-symbol-8">¥</div>
        
        <!-- Additional floating dots -->
        <div class="floating-dot floating-dot-1"></div>
        <div class="floating-dot floating-dot-2"></div>
        <div class="floating-dot floating-dot-3"></div>
        <div class="floating-dot floating-dot-4"></div>
    </div>

    <div class="main-container">
        <!-- Logo/Brand -->
        <div class="logo-container">
            <a href="/" class="logo-link">
                <div class="logo-icon">
                    <svg class="logo-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="brand-title">Money Transfer</h1>
            </a>
        </div>

        <div class="login-card">
            <!-- Validation Error Alert -->
            @if ($errors->any())
                <div class="alert alert-error" style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: start; gap: 12px;">
                    <svg style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div style="flex: 1;">
                        <div style="font-weight: 600; margin-bottom: 8px;">
                            @if ($errors->has('code') && str_contains($errors->first('code'), 'expired'))
                                Code Expired
                            @elseif ($errors->has('code'))
                                Invalid Code
                            @else
                                Please fix the following errors:
                            @endif
                        </div>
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
                    {{ session('success') }}
                </div>
            @endif

            <!-- Welcome Message -->
            <div class="welcome-container">
                <h2 class="welcome-title">Verify Reset Code</h2>
                <p class="welcome-subtitle">Enter the 6-digit code sent to <strong>{{ $email }}</strong></p>
            </div>

            <form method="POST" action="{{ route('password.verify-code') }}" id="verifyCodeForm">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">

                <!-- Code -->
                <div class="form-group">
                    <label for="code" class="form-label">Verification Code</label>
                    <input 
                        id="code" 
                        class="form-input" 
                        type="text" 
                        name="code" 
                        value="{{ old('code') }}" 
                        required 
                        autofocus
                        maxlength="6"
                        pattern="[0-9]{6}"
                        placeholder="000000"
                        style="text-align: center; font-size: 24px; letter-spacing: 8px; font-weight: 600;"
                    />
                    <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Enter the 6-digit code from your email</small>
                    @error('code')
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
                        <span id="buttonText">Verify Code</span>
                        <svg id="loadingSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Resend Code Form -->
            <form method="POST" action="{{ route('password.send-code') }}" id="resendCodeForm" style="margin-top: 20px;">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <div class="form-group-large">
                    <button 
                        type="submit" 
                        id="resendButton"
                        class="btn-secondary"
                        style="width: 100%; background-color: #f3f4f6; color: #374151; border: 1px solid #d1d5db;"
                    >
                        <span id="resendButtonText">Resend Code</span>
                        <svg id="resendSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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
                        <a href="{{ route('password.request') }}" class="create-account-link">
                            Use a different email
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-scroll to error alert if present
        document.addEventListener('DOMContentLoaded', function() {
            const errorAlert = document.querySelector('.alert-error');
            if (errorAlert) {
                errorAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                errorAlert.style.opacity = '0';
                errorAlert.style.transition = 'opacity 0.3s ease-in';
                setTimeout(() => {
                    errorAlert.style.opacity = '1';
                }, 10);
            }

            // Auto-focus code input and format
            const codeInput = document.getElementById('code');
            codeInput.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/\D/g, '').slice(0, 6);
            });
        });

        document.getElementById('verifyCodeForm').addEventListener('submit', function(e) {
            const button = document.getElementById('verifyButton');
            const buttonText = document.getElementById('buttonText');
            const spinner = document.getElementById('loadingSpinner');
            
            button.disabled = true;
            buttonText.textContent = 'Verifying...';
            spinner.classList.add('show');
        });

        document.getElementById('resendCodeForm').addEventListener('submit', function(e) {
            const button = document.getElementById('resendButton');
            const buttonText = document.getElementById('resendButtonText');
            const spinner = document.getElementById('resendSpinner');
            
            button.disabled = true;
            buttonText.textContent = 'Resending...';
            spinner.classList.add('show');
        });
    </script>
</body>
</html>

