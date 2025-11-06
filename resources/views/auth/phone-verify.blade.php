<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Phone - Money Transfer</title>
    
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
        <!-- Bouncing Dollar Signs Behind Form -->
        <div class="bouncing-dollars-container">
            <div class="bouncing-dollar bouncing-dollar-1">$</div>
            <div class="bouncing-dollar reverse bouncing-dollar-2">$</div>
            <div class="bouncing-dollar bouncing-dollar-3">$</div>
            <div class="bouncing-dollar reverse bouncing-dollar-4">$</div>
            <div class="bouncing-dollar bouncing-dollar-5">$</div>
            <div class="bouncing-dollar reverse bouncing-dollar-6">$</div>
            <div class="bouncing-dollar bouncing-dollar-7">$</div>
            <div class="bouncing-dollar reverse bouncing-dollar-8">$</div>
            <div class="bouncing-dollar bouncing-dollar-9">$</div>
            <div class="bouncing-dollar reverse bouncing-dollar-10">$</div>
            <div class="bouncing-dollar bouncing-dollar-11">$</div>
            <div class="bouncing-dollar reverse bouncing-dollar-12">$</div>
        </div>
        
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
            <!-- Welcome Message -->
            <div class="welcome-container">
                <h2 class="welcome-title">Verify Your Phone Number</h2>
                <p class="welcome-subtitle">Enter your Lebanese phone number to receive a verification code</p>
            </div>

            <form id="phoneForm">
                @csrf

                <!-- Phone Number -->
                <div class="form-group-large">
                    <label for="phone" class="form-label">Phone Number</label>
                    <div class="phone-input-container">
                        <select id="countryCode" class="country-code-select" disabled>
                            <option value="+961" selected>🇱🇧 +961</option>
                        </select>
                        <input 
                            id="phone" 
                            class="form-input phone-input" 
                            type="tel" 
                            name="phone" 
                            required 
                            autofocus 
                            placeholder="3 123 456"
                            pattern="[0-9\s]{6,10}"
                            maxlength="10"
                        />
                    </div>
                    <p class="phone-format-hint">Format: 3 123 456 (Lebanese mobile number)</p>
                </div>

                <!-- Submit Button -->
                <div class="form-group-large">
                    <button 
                        type="button" 
                        id="sendCodeButton"
                        class="btn-primary"
                        onclick="sendVerificationCode()"
                    >
                        <span id="buttonText">Send Verification Code</span>
                        <svg id="loadingSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Verification Code Form (Hidden Initially) -->
            <form id="verifyCodeForm" class="hidden-form">
                @csrf

                <!-- Verification Code -->
                <div class="verification-code-container">
                    <label for="verification_code" class="form-label">Verification Code</label>
                    <input 
                        id="verification_code" 
                        class="form-input verification-code-input" 
                        type="text" 
                        name="verification_code" 
                        required 
                        autofocus 
                        placeholder="Enter 6-digit code"
                        maxlength="6"
                    />
                    <p class="verification-code-hint">
                        We sent a code to <span id="phoneDisplay"></span>
                    </p>
                </div>

                <!-- Resend Code -->
                <div class="resend-code-container">
                    <p class="resend-code-text">
                        Didn't receive the code? 
                        <a href="#" onclick="resendCode(); return false;" class="forgot-password-link">Resend</a>
                    </p>
                </div>

                <!-- Verify Button -->
                <div class="form-group-large">
                    <button 
                        type="button" 
                        id="verifyButton"
                        class="btn-primary"
                        onclick="verifyCode()"
                    >
                        <span id="verifyButtonText">Verify Code</span>
                        <svg id="verifySpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Back to Login -->
            <div class="additional-links">
                <p class="link-text">
                    Already have an account? 
                    <a href="{{ route('login') }}" class="forgot-password-link">Sign in</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        function sendVerificationCode() {
            const phoneInput = document.getElementById('phone');
            const countryCode = document.getElementById('countryCode').value;
            const button = document.getElementById('sendCodeButton');
            const buttonText = document.getElementById('buttonText');
            const spinner = document.getElementById('loadingSpinner');
            
            if (!phoneInput.value.trim()) {
                alert('Please enter your phone number');
                return;
            }
            
            button.disabled = true;
            buttonText.textContent = 'Sending...';
            spinner.classList.add('show');
            
            // Simulate sending code (frontend only)
            setTimeout(() => {
                document.getElementById('phoneForm').style.display = 'none';
                document.getElementById('verifyCodeForm').classList.remove('hidden-form');
                const fullPhone = countryCode + ' ' + phoneInput.value;
                document.getElementById('phoneDisplay').textContent = fullPhone;
                button.disabled = false;
                buttonText.textContent = 'Send Verification Code';
                spinner.classList.remove('show');
            }, 1500);
        }
        
        function verifyCode() {
            const codeInput = document.getElementById('verification_code');
            const button = document.getElementById('verifyButton');
            const buttonText = document.getElementById('verifyButtonText');
            const spinner = document.getElementById('verifySpinner');
            
            if (!codeInput.value || codeInput.value.length !== 6) {
                alert('Please enter a valid 6-digit code');
                return;
            }
            
            button.disabled = true;
            buttonText.textContent = 'Verifying...';
            spinner.classList.add('show');
            
            // Simulate verification (frontend only)
            setTimeout(() => {
                // Redirect to registration page
                window.location.href = '{{ route("register") }}';
            }, 1500);
        }
        
        function resendCode() {
            alert('Verification code resent!');
        }
    </script>
</body>
</html>
