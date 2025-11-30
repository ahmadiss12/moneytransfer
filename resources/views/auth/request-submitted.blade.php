<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registration Request Sent - Money Transfer</title>
    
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
            <!-- Success Icon -->
            <div style="text-align: center; margin-bottom: 2rem;">
                <div style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);">
                    <svg style="width: 48px; height: 48px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <!-- Welcome Message -->
            <div class="welcome-container">
                <h2 class="welcome-title">Registration Request Sent</h2>
                <p class="welcome-subtitle" style="color: #6b7280; margin-top: 1rem;">
                    Your account request has been submitted. The admin will review it soon.
                </p>
                <p class="welcome-subtitle" style="color: #6b7280; margin-top: 0.5rem; font-size: 0.9rem;">
                    You will be notified once your request is approved.
                </p>
            </div>

            <!-- Action Buttons -->
            <div style="margin-top: 2rem; display: flex; flex-direction: column; gap: 1rem;">
                <a href="{{ route('login') }}" class="btn-primary" style="text-align: center; text-decoration: none; display: block;">
                    Back to Login
                </a>
                <a href="/" class="forgot-password-link" style="text-align: center; display: block; margin-top: 0.5rem;">
                    Go to Homepage
                </a>
            </div>
        </div>
    </div>
</body>
</html>

