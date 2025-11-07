<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account - Money Transfer</title>
    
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

        <div class="login-card register-card">
            <!-- Welcome Message -->
            <div class="welcome-container compact">
                <h2 class="welcome-title">Create Your Account</h2>
                <p class="welcome-subtitle">Choose your account type and complete your registration</p>
            </div>

            <!-- Account Type Selection -->
            <div class="account-type-container compact">
                <label class="form-label account-type-label">Account Type</label>
                <div class="account-type-buttons">
                    <button 
                        type="button" 
                        id="userTypeBtn"
                        class="account-type-btn active"
                        onclick="selectAccountType('user')"
                    >
                        <div class="account-type-icon">👤</div>
                        <div class="account-type-title">User Account</div>
                        <div class="account-type-subtitle">For personal transfers</div>
                    </button>
                    <button 
                        type="button" 
                        id="agentTypeBtn"
                        class="account-type-btn"
                        onclick="selectAccountType('agent')"
                    >
                        <div class="account-type-icon">🏪</div>
                        <div class="account-type-title">Agent Store</div>
                        <div class="account-type-subtitle">Open a money transfer store</div>
                    </button>
                </div>
            </div>

            <form id="registerForm" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf
                <input type="hidden" name="account_type" id="account_type" value="user">

                <!-- Scrollable Form Container -->
                <div class="register-form-container">

                <!-- User Form Fields -->
                <div id="userFormFields" class="register-form-two-column">
                    <!-- First Name -->
                    <div class="form-group">
                        <label for="first_name" class="form-label">First Name</label>
                        <input 
                            id="first_name" 
                            class="form-input" 
                            type="text" 
                            name="first_name" 
                            required 
                            autofocus 
                            placeholder="John"
                        />
                    </div>

                    <!-- Last Name -->
                    <div class="form-group">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input 
                            id="last_name" 
                            class="form-input" 
                            type="text" 
                            name="last_name" 
                            required 
                            placeholder="Doe"
                        />
        </div>

        <!-- Email Address -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <input 
                            id="email" 
                            class="form-input" 
                            type="email" 
                            name="email" 
                            required 
                            placeholder="john@example.com"
                        />
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <div class="phone-input-container">
                            <select class="country-code-select" disabled>
                                <option value="+961" selected>🇱🇧 +961</option>
                            </select>
                            <input 
                                id="phone_number" 
                                class="form-input phone-input" 
                                type="tel" 
                                name="phone_number" 
                                required 
                                placeholder="3 123 456"
                                pattern="[0-9\s]{6,10}"
                                maxlength="10"
                            />
                        </div>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group">
                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                        <input 
                            id="date_of_birth" 
                            class="form-input" 
                            type="date" 
                            name="date_of_birth" 
                            required 
                            max="{{ date('Y-m-d', strtotime('-18 years')) }}"
                        />
                        <small>Must be 18 years or older</small>
                    </div>

                    <!-- Country -->
                    <div class="form-group">
                        <label for="country" class="form-label">Country</label>
                        <select 
                            id="country" 
                            class="form-input select-input" 
                            name="country"
                            required
                        >
                            <option value="">Select Country</option>
                            <option value="Lebanon" selected>Lebanon</option>
                            <option value="United States">United States</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="Canada">Canada</option>
                            <option value="France">France</option>
                            <option value="Germany">Germany</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                        </select>
                    </div>

                    <!-- City -->
                    <div class="form-group">
                        <label for="city" class="form-label">City</label>
                        <input 
                            id="city" 
                            class="form-input" 
                            type="text" 
                            name="city" 
                            required 
                            placeholder="Beirut"
                        />
                    </div>

                    <!-- Address -->
                    <div class="form-group form-group-full-width">
                        <label for="address" class="form-label">Address <span class="optional-text">(Optional)</span></label>
                        <input 
                            id="address" 
                            class="form-input" 
                            type="text" 
                            name="address" 
                            placeholder="123 Main Street"
                        />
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
                            placeholder="••••••••"
                        />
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
                            placeholder="••••••••"
                        />
                    </div>
                </div>

                <!-- Agent Form Fields -->
                <div id="agentFormFields" class="hidden-form register-form-two-column">
                    <!-- Store Name -->
                    <div class="form-group form-group-full-width">
                        <label for="store_name" class="form-label">Store Name</label>
                        <input 
                            id="store_name" 
                            class="form-input" 
                            type="text" 
                            name="store_name" 
                            placeholder="My Money Transfer Store"
                            required
                        />
                        <small>Public name of your agent location</small>
                    </div>

                    <!-- Owner Full Name -->
                    <div class="form-group">
                        <label for="owner_full_name" class="form-label">Owner Full Name</label>
                        <input 
                            id="owner_full_name" 
                            class="form-input" 
                            type="text" 
                            name="owner_full_name" 
                            placeholder="John Doe"
                            required
                        />
                        <small>Legal representative name</small>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="agent_email" class="form-label">Email Address</label>
                        <input 
                            id="agent_email" 
                            class="form-input" 
                            type="email" 
                            name="agent_email" 
                            placeholder="john@example.com"
                            required
                        />
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group form-group-full-width">
                        <label for="agent_phone_number" class="form-label">Phone Number</label>
                        <div class="phone-input-container">
                            <select class="country-code-select" disabled>
                                <option value="+961" selected>🇱🇧 +961</option>
                            </select>
                            <input 
                                id="agent_phone_number" 
                                class="form-input phone-input" 
                                type="tel" 
                                name="agent_phone_number" 
                                placeholder="3 123 456"
                                pattern="[0-9\s]{6,10}"
                                maxlength="10"
                                required
                            />
                        </div>
                    </div>

                    <!-- Business Registration Number -->
                    <div class="form-group form-group-full-width">
                        <label for="business_registration_number" class="form-label">Business Registration Number</label>
                        <input 
                            id="business_registration_number" 
                            class="form-input" 
                            type="text" 
                            name="business_registration_number" 
                            placeholder="Enter official license ID"
                            required
                        />
                        <small>Official business license or registration number</small>
                    </div>

                    <!-- Address -->
                    <div class="form-group form-group-full-width">
                        <label for="agent_address" class="form-label">Business Address</label>
                        <input 
                            id="agent_address" 
                            class="form-input" 
                            type="text" 
                            name="agent_address" 
                            placeholder="123 Main Street"
                            required
                        />
                    </div>

                    <!-- City -->
                    <div class="form-group">
                        <label for="agent_city" class="form-label">City</label>
                        <input 
                            id="agent_city" 
                            class="form-input" 
                            type="text" 
                            name="agent_city" 
                            placeholder="Beirut"
                            required
                        />
                    </div>

                    <!-- Country -->
                    <div class="form-group">
                        <label for="agent_country" class="form-label">Country</label>
                        <select 
                            id="agent_country" 
                            class="form-input select-input" 
                            name="agent_country"
                            required
                        >
                            <option value="">Select Country</option>
                            <option value="Lebanon" selected>Lebanon</option>
                            <option value="United States">United States</option>
                            <option value="United Kingdom">United Kingdom</option>
                            <option value="Canada">Canada</option>
                            <option value="France">France</option>
                            <option value="Germany">Germany</option>
                            <option value="United Arab Emirates">United Arab Emirates</option>
                            <option value="Saudi Arabia">Saudi Arabia</option>
                        </select>
                    </div>

                    <!-- Location Coordinates -->
                    <div class="form-group form-group-full-width">
                        <label class="form-label">Store Location (for map)</label>
                        <div class="coordinate-container">
                            <div class="coordinate-field">
                                <label for="latitude" class="form-label coordinate-label">Latitude</label>
                                <input 
                                    id="latitude" 
                                    class="form-input" 
                                    type="number" 
                                    step="any"
                                    name="latitude" 
                                    placeholder="33.8547"
                                />
                            </div>
                            <div class="coordinate-field">
                                <label for="longitude" class="form-label coordinate-label">Longitude</label>
                                <input 
                                    id="longitude" 
                                    class="form-input" 
                                    type="number" 
                                    step="any"
                                    name="longitude" 
                                    placeholder="35.8623"
                                />
                            </div>
                        </div>
                        <small>Used for "find nearby agents" feature. You can get coordinates from Google Maps.</small>
                    </div>

                    <!-- Working Hours -->
                    <div class="form-group">
                        <label class="form-label">Working Hours</label>
                        <div class="working-hours-container">
                            <div class="working-hours-field">
                                <label for="working_hours_start" class="form-label working-hours-label">Start Time</label>
                                <input 
                                    id="working_hours_start" 
                                    class="form-input" 
                                    type="time" 
                                    name="working_hours_start" 
                                    value="09:00"
                                    required
                                />
                            </div>
                            <div class="working-hours-field">
                                <label for="working_hours_end" class="form-label working-hours-label">End Time</label>
                                <input 
                                    id="working_hours_end" 
                                    class="form-input" 
                                    type="time" 
                                    name="working_hours_end" 
                                    value="18:00"
                                    required
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Commission Rate -->
                    <div class="form-group">
                        <label for="commission_rate" class="form-label">Commission Rate (%)</label>
                        <input 
                            id="commission_rate" 
                            class="form-input" 
                            type="number" 
                            step="0.01"
                            min="0"
                            max="100"
                            name="commission_rate" 
                            placeholder="2.50"
                            value="2.50"
                            required
                        />
                        <small>Default commission rate percentage</small>
                    </div>

                    <!-- Owner ID Image -->
                    <div class="form-group form-group-full-width">
                        <label for="owner_id_image" class="form-label">Owner ID Document</label>
                        <input 
                            id="owner_id_image" 
                            class="form-input" 
                            type="file" 
                            name="owner_id_image" 
                            accept="image/*"
                            required
                        />
                        <small>Upload owner's ID document (front and back)</small>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="agent_password" class="form-label">Password</label>
                        <input 
                            id="agent_password" 
                            class="form-input" 
                            type="password" 
                            name="agent_password" 
                            placeholder="••••••••"
                            required
                        />
        </div>

        <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="agent_password_confirmation" class="form-label">Confirm Password</label>
                        <input 
                            id="agent_password_confirmation" 
                            class="form-input" 
                            type="password" 
                            name="agent_password_confirmation" 
                            placeholder="••••••••"
                            required
                        />
                    </div>
                </div>
                </div>
                <!-- End Scrollable Form Container -->

                <!-- KYC Verification Section -->
                <div class="kyc-section">
                    <h3>Identity Verification (KYC)</h3>
                    
                    <!-- ID Document Type -->
                    <div class="form-group">
                        <label for="id_document_type" class="form-label">ID Document Type</label>
                        <select 
                            id="id_document_type" 
                            class="form-input select-input" 
                            name="id_document_type"
                            required
                        >
                            <option value="">Select Document Type</option>
                            <option value="ID">National ID</option>
                            <option value="passport">Passport</option>
                        </select>
                    </div>

                    <!-- ID Document Number -->
                    <div class="form-group">
                        <label for="id_document_number" class="form-label">ID Document Number</label>
                        <input 
                            id="id_document_number" 
                            class="form-input" 
                            type="text" 
                            name="id_document_number" 
                            required 
                            placeholder="Enter document number"
                        />
                    </div>

                    <!-- ID Document Image -->
                    <div class="form-group">
                        <label for="id_document_image" class="form-label">ID Document Image</label>
                        <input 
                            id="id_document_image" 
                            class="form-input" 
                            type="file" 
                            name="id_document_image" 
                            accept="image/*"
                            required
                        />
                        <small>Upload front and back of your ID document</small>
                    </div>

                    <!-- Selfie Image -->
                    <div class="form-group-large">
                        <label for="selfie_image" class="form-label">Selfie Photo</label>
                        <input 
                            id="selfie_image" 
                            class="form-input" 
                            type="file" 
                            name="selfie_image" 
                            accept="image/*"
                            required
                        />
                        <small>Take a clear selfie for face verification</small>
                    </div>
        </div>

                <!-- Terms & Conditions -->
                <div class="terms-container">
                    <label class="terms-label">
                        <input 
                            type="checkbox" 
                            class="terms-checkbox"
                            required
                        >
                        <span class="terms-text">
                            I agree to the 
                            <a href="#" class="terms-link">Terms of Service</a> 
                            and 
                            <a href="#" class="terms-link">Privacy Policy</a>
                        </span>
                    </label>
        </div>

                <!-- Submit Button -->
                <div class="form-group-large">
                    <button 
                        type="submit" 
                        id="registerButton"
                        class="btn-primary"
                    >
                        <span id="registerButtonText">Create Account</span>
                        <svg id="registerSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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
        function selectAccountType(type) {
            const userBtn = document.getElementById('userTypeBtn');
            const agentBtn = document.getElementById('agentTypeBtn');
            const userForm = document.getElementById('userFormFields');
            const agentForm = document.getElementById('agentFormFields');
            const accountTypeInput = document.getElementById('account_type');
            const kycSection = document.querySelector('.kyc-section');
            
            if (!userBtn || !agentBtn || !userForm || !agentForm || !accountTypeInput) {
                console.error('Required form elements not found');
                return;
            }
            
            if (type === 'user') {
                // User account selected
                userBtn.classList.add('active');
                agentBtn.classList.remove('active');
                
                // Show user form, hide agent form
                userForm.classList.remove('hidden-form');
                userForm.style.display = 'grid';
                agentForm.classList.add('hidden-form');
                agentForm.style.display = 'none';
                
                // Show KYC section for user accounts
                if (kycSection) {
                    kycSection.style.display = 'block';
                    kycSection.classList.remove('hidden-form');
                }
                
                // Set account type value
                accountTypeInput.value = 'user';
                
                // Remove required from agent fields
                agentForm.querySelectorAll('input[required], select[required]').forEach(field => {
                    field.removeAttribute('required');
                });
                
                // Add required to user fields (except optional ones)
                userForm.querySelectorAll('input, select').forEach(field => {
                    if (field.name && field.name !== 'address' && field.type !== 'file' && field.type !== 'submit' && field.type !== 'button') {
                        if (field.name === 'first_name' || field.name === 'last_name' || field.name === 'email' || 
                            field.name === 'phone_number' || field.name === 'date_of_birth' || field.name === 'country' || 
                            field.name === 'city' || field.name === 'password' || field.name === 'password_confirmation') {
                            field.setAttribute('required', 'required');
                        }
                    }
                });
                
                // Add required to KYC fields
                if (kycSection) {
                    kycSection.querySelectorAll('input[required], select[required]').forEach(field => {
                        field.setAttribute('required', 'required');
                    });
                }
                
            } else if (type === 'agent') {
                // Agent account selected
                agentBtn.classList.add('active');
                userBtn.classList.remove('active');
                
                // Show agent form, hide user form
                agentForm.classList.remove('hidden-form');
                agentForm.style.display = 'grid';
                userForm.classList.add('hidden-form');
                userForm.style.display = 'none';
                
                // Hide KYC section for agent accounts (they have their own document upload)
                if (kycSection) {
                    kycSection.style.display = 'none';
                    kycSection.classList.add('hidden-form');
                }
                
                // Set account type value
                accountTypeInput.value = 'agent';
                
                // Remove required from user fields (including KYC)
                userForm.querySelectorAll('input[required], select[required]').forEach(field => {
                    field.removeAttribute('required');
                });
                if (kycSection) {
                    kycSection.querySelectorAll('input[required], select[required]').forEach(field => {
                        field.removeAttribute('required');
                    });
                }
                
                // Add required to agent fields (except optional ones)
                agentForm.querySelectorAll('input, select').forEach(field => {
                    if (field.name && field.type !== 'file' && field.type !== 'submit' && field.type !== 'button') {
                        if (field.name === 'store_name' || field.name === 'owner_full_name' || field.name === 'agent_email' || 
                            field.name === 'agent_phone_number' || field.name === 'business_registration_number' || 
                            field.name === 'agent_address' || field.name === 'agent_city' || field.name === 'agent_country' ||
                            field.name === 'working_hours_start' || field.name === 'working_hours_end' || 
                            field.name === 'commission_rate' || field.name === 'owner_id_image' ||
                            field.name === 'agent_password' || field.name === 'agent_password_confirmation') {
                            field.setAttribute('required', 'required');
                        }
                    }
                });
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial state to user
            selectAccountType('user');
            
            // Form submission handler
            const registerForm = document.getElementById('registerForm');
            if (registerForm) {
                registerForm.addEventListener('submit', function(e) {
                    const button = document.getElementById('registerButton');
                    const buttonText = document.getElementById('registerButtonText');
                    const spinner = document.getElementById('registerSpinner');
                    const accountType = document.getElementById('account_type').value;
                    
                    // Validate account type is set
                    if (!accountType || (accountType !== 'user' && accountType !== 'agent')) {
                        e.preventDefault();
                        alert('Please select an account type.');
                        return false;
                    }
                    
                    if (button) {
                        button.disabled = true;
                    }
                    if (buttonText) {
                        buttonText.textContent = 'Creating Account...';
                    }
                    if (spinner) {
                        spinner.classList.add('show');
                    }
                });
            }
        });
    </script>
</body>
</html>
