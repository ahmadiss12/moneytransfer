<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Money Transfer')</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <script src="{{ asset('js/script.js') }}"></script>
    
    <style>
        /* Spotlight Mouse Follow Effect */
        .spotlight {
            position: fixed;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 182, 122, 0.1) 0%, transparent 70%);
            pointer-events: none;
            z-index: 1;
            transform: translate(-50%, -50%);
            transition: opacity 0.3s ease;
            opacity: 0;
        }
        
        body:hover .spotlight {
            opacity: 1;
        }

        /* Card Container */
        .card-container {
            width: 100%;
            max-width: 28rem;
            position: relative;
            z-index: 2;
        }

        .card-container.wide {
            max-width: 42rem;
        }

        .card-container.medium {
            max-width: 35rem;
        }

        .card-container.large {
            max-width: 48rem;
        }

        /* Login Card Styles */
        .card-container .login-card {
            animation: fadeInUp 0.6s ease-out;
            width: 100%;
            padding: 2.5rem 2rem;
            background: white;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border-radius: 1.5rem;
            border: 1px solid rgba(229, 231, 235, 0.8);
            backdrop-filter: blur(10px);
            position: relative;
            z-index: 2;
        }
    </style>
    
    @stack('styles')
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

        <!-- Card Container - Content goes here -->
        <div class="card-container @yield('card-size', '')">
            @yield('content')
        </div>
    </div>

    <!-- Spotlight Mouse Follow Effect -->
    <div id="spotlight" class="spotlight"></div>

    <script>
        // Spotlight mouse follow effect
        document.addEventListener('mousemove', function(e) {
            const spotlight = document.getElementById('spotlight');
            if (spotlight) {
                spotlight.style.left = e.clientX + 'px';
                spotlight.style.top = e.clientY + 'px';
            }
        });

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

            // Animate form elements with delay
            const formElements = document.querySelectorAll('.form-group, .form-group-large, .welcome-container');
            formElements.forEach((element, index) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, 100 + (index * 50));
            });
        });
    </script>

    @stack('scripts')
    
    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>

