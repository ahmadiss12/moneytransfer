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

            <form id="registerForm" method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data">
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

                    <!-- Gender -->
                    <div class="form-group">
                        <label class="form-label">Gender</label>
                        <div style="display: flex; gap: 1rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="radio" name="gender" value="male" required>
                                <span>Male</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="radio" name="gender" value="female" required>
                                <span>Female</span>
                            </label>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address <span class="optional-text">(Optional)</span></label>
                        <input 
                            id="email" 
                            class="form-input" 
                            type="email" 
                            name="email" 
                            placeholder="john@example.com"
                        />
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group">
                        <label for="phone_number" class="form-label">Phone Number</label>
                        <div class="phone-input-container">
                            <span class="country-code-prefix">+961</span>
                            <input 
                                id="phone_number" 
                                class="form-input phone-input" 
                                type="text" 
                                name="phone_number" 
                                required 
                                placeholder="3 123 456"
                                pattern="[0-9\s]{6,10}"
                                maxlength="10"
                            />
                        </div>
                        <input type="hidden" name="phone_full" id="phone_full" value="">
                        <small class="phone-format-hint">Phone number must start with +961</small>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group">
                        <label for="dob" class="form-label">Date of Birth</label>
                        <input 
                            id="dob" 
                            class="form-input" 
                            type="date" 
                            name="dob" 
                            required 
                            max="{{ now()->subYears(18)->format('Y-m-d') }}"
                        />
                        <small>Must be 18 years or older</small>
                    </div>

                    <!-- Country (hidden, auto-filled) -->
                    <input type="hidden" name="country" value="Lebanon">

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
                            class="form-input agent-required" 
                            type="text" 
                            name="store_name" 
                            placeholder="My Money Transfer Store"
                            required
                        />
                        <small>Public name of your agent location</small>
                    </div>

                    <!-- First Name -->
                    <div class="form-group">
                        <label for="agent_first_name" class="form-label">First Name</label>
                        <input 
                            id="agent_first_name" 
                            class="form-input agent-required" 
                            type="text" 
                            name="agent_first_name" 
                            placeholder="John"
                            required
                        />
                        <small>Owner's first name</small>
                    </div>

                    <!-- Last Name -->
                    <div class="form-group">
                        <label for="agent_last_name" class="form-label">Last Name</label>
                        <input 
                            id="agent_last_name" 
                            class="form-input agent-required" 
                            type="text" 
                            name="agent_last_name" 
                            placeholder="Doe"
                            required
                        />
                        <small>Owner's last name</small>
                    </div>

                    <!-- Gender -->
                    <div class="form-group">
                        <label class="form-label">Gender</label>
                        <div style="display: flex; gap: 1rem;">
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="radio" name="gender" value="male" class="agent-required" required>
                                <span>Male</span>
                            </label>
                            <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                                <input type="radio" name="gender" value="female" class="agent-required" required>
                                <span>Female</span>
                            </label>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="agent_email" class="form-label">Email Address <span class="optional-text">(Optional)</span></label>
                        <input 
                            id="agent_email" 
                            class="form-input" 
                            type="email" 
                            name="agent_email" 
                            placeholder="john@example.com"
                        />
                    </div>

                    <!-- Phone Number -->
                    <div class="form-group form-group-full-width">
                        <label for="agent_phone_number" class="form-label">Phone Number</label>
                        <div class="phone-input-container">
                            <span class="country-code-prefix">+961</span>
                            <input 
                                id="agent_phone_number" 
                                class="form-input phone-input agent-required" 
                                type="text" 
                                name="agent_phone_number" 
                                placeholder="3 123 456"
                                pattern="[0-9\s]{6,10}"
                                maxlength="10"
                                required
                            />
                        </div>
                        <input type="hidden" name="agent_phone_full" id="agent_phone_full" value="">
                        <small class="phone-format-hint">Phone number must start with +961</small>
                    </div>

                    <!-- Date of Birth -->
                    <div class="form-group">
                        <label for="agent_dob" class="form-label">Date of Birth</label>
                        <input 
                            id="agent_dob" 
                            class="form-input agent-required" 
                            type="date" 
                            name="agent_dob" 
                            required 
                            max="{{ now()->subYears(18)->format('Y-m-d') }}"
                        />
                        <small>Must be 18 years or older</small>
                    </div>

                    <!-- Address -->
                    <div class="form-group form-group-full-width">
                        <label for="agent_address" class="form-label">Business Address</label>
                        <input 
                            id="agent_address" 
                            class="form-input agent-required" 
                            type="text" 
                            name="address" 
                            placeholder="123 Main Street"
                            required
                        />
                    </div>

                    <!-- City -->
                    <div class="form-group">
                        <label for="agent_city" class="form-label">City</label>
                        <input 
                            id="agent_city" 
                            class="form-input agent-required" 
                            type="text" 
                            name="agent_city" 
                            placeholder="Beirut"
                            required
                        />
                    </div>

                    <!-- Country (hidden, auto-filled, always Lebanon) -->
                    <input type="hidden" name="agent_country" value="Lebanon">

                    <!-- Location Coordinates -->
                    <div class="form-group form-group-full-width">
                        <label class="form-label">Store Location (for map)</label>
                        <div class="coordinate-container">
                            <div class="coordinate-field">
                                <label for="latitude" class="form-label coordinate-label">Latitude</label>
                                <input 
                                    id="latitude" 
                                    class="form-input agent-required" 
                                    type="number" 
                                    step="any"
                                    name="latitude" 
                                    placeholder="33.8547"
                                    required
                                />
                            </div>
                            <div class="coordinate-field">
                                <label for="longitude" class="form-label coordinate-label">Longitude</label>
                                <input 
                                    id="longitude" 
                                    class="form-input agent-required" 
                                    type="number" 
                                    step="any"
                                    name="longitude" 
                                    placeholder="35.8623"
                                    required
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
                                    class="form-input agent-required" 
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
                                    class="form-input agent-required" 
                                    type="time" 
                                    name="working_hours_end" 
                                    value="18:00"
                                    required
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Commission Rate (readonly, always 2.5%) -->
                    <div class="form-group form-group-full-width">
                        <label for="commission_rate_display" class="form-label">Commission Rate</label>
                        <input 
                            id="commission_rate_display" 
                            class="form-input" 
                            type="text" 
                            value="2.5%"
                            readonly
                            style="background-color: #f3f4f6; cursor: not-allowed;"
                        />
                        <input type="hidden" name="commission_rate" value="2.5">
                        <small>Fixed commission rate for all agents</small>
                    </div>

                    <!-- Owner ID Document Type -->
                    <div class="form-group form-group-full-width">
                        <label for="owner_id_type" class="form-label">Owner ID Document Type</label>
                        <select 
                            id="owner_id_type" 
                            class="form-input select-input agent-required" 
                            name="owner_id_type"
                            required
                            onchange="toggleOwnerIdDocumentFields()"
                        >
                            <option value="">Select Document Type</option>
                            <option value="national_id">National ID</option>
                            <option value="passport">Passport</option>
                        </select>
                    </div>

                    <!-- Owner ID Document Number -->
                    <div class="form-group form-group-full-width">
                        <label for="owner_id_number" class="form-label">Owner Document Number</label>
                        <input 
                            id="owner_id_number" 
                            class="form-input agent-required" 
                            type="text" 
                            name="owner_id_number" 
                            placeholder="Enter document number"
                            required
                        />
                    </div>

                    <!-- Owner ID Front Image -->
                    <div class="form-group form-group-full-width">
                        <label for="owner_id_front_image" class="form-label">Owner ID Front Image</label>
                        <input 
                            id="owner_id_front_image" 
                            class="form-input agent-required" 
                            type="file" 
                            name="owner_id_front_image" 
                            accept="image/*"
                            required
                        />
                        <small id="ownerIdFrontHint">Upload front of owner's ID document</small>
                    </div>

                    <!-- Owner ID Back Image (only for Lebanese ID) -->
                    <div class="form-group form-group-full-width" id="ownerIdBackImageGroup" style="display: none;">
                        <label for="owner_id_back_image" class="form-label">Owner ID Back Image</label>
                        <input 
                            id="owner_id_back_image" 
                            class="form-input agent-required" 
                            type="file" 
                            name="owner_id_back_image" 
                            accept="image/*"
                        />
                        <small>Upload back of owner's National ID</small>
                    </div>

                    <!-- Selfie Image -->
                    <div class="form-group form-group-full-width">
                        <label for="agent_selfie_image" class="form-label">Selfie Photo</label>
                        <input 
                            id="agent_selfie_image" 
                            class="form-input agent-required" 
                            type="file" 
                            name="agent_selfie_image" 
                            accept="image/*"
                            required
                        />
                        <small>Take a clear selfie for face verification</small>
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="agent_password" class="form-label">Password</label>
                        <input 
                            id="agent_password" 
                            class="form-input agent-required" 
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
                            class="form-input agent-required" 
                            type="password" 
                            name="agent_password_confirmation" 
                            placeholder="••••••••"
                            required
                        />
                    </div>
                </div>
                </div>
                <!-- End Scrollable Form Container -->

                <!-- KYC Verification Section (User Account Only) -->
                <div class="kyc-section" id="userKycSection">
                    <h3>Identity Verification (KYC)</h3>
                    
                    <!-- ID Document Type -->
                    <div class="form-group">
                        <label for="id_document_type" class="form-label">ID Document Type</label>
                        <select 
                            id="id_document_type" 
                            class="form-input select-input user-required" 
                            name="id_document_type"
                            required
                            onchange="toggleIdDocumentFields()"
                        >
                            <option value="">Select Document Type</option>
                            <option value="national_id">National ID</option>
                            <option value="passport">Passport</option>
                        </select>
                    </div>

                    <!-- ID Document Number -->
                    <div class="form-group">
                        <label for="id_document_number" class="form-label">Document Number</label>
                        <input 
                            id="id_document_number" 
                            class="form-input user-required" 
                            type="text" 
                            name="id_document_number" 
                            placeholder="Enter document number"
                            required
                        />
                    </div>

                    <!-- ID Front Image -->
                    <div class="form-group">
                        <label for="id_front_image" class="form-label">ID Front Image</label>
                        <input 
                            id="id_front_image" 
                            class="form-input user-required" 
                            type="file" 
                            name="id_front_image" 
                            accept="image/*"
                            required
                        />
                        <small id="idFrontHint">Upload front of your ID document</small>
                    </div>

                    <!-- ID Back Image (only for Lebanese ID) -->
                    <div class="form-group" id="idBackImageGroup" style="display: none;">
                        <label for="id_back_image" class="form-label">ID Back Image</label>
                        <input 
                            id="id_back_image" 
                            class="form-input user-required" 
                            type="file" 
                            name="id_back_image" 
                            accept="image/*"
                        />
                        <small>Upload back of your National ID</small>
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
                
                // Remove required from all agent-required fields and all agent form fields
                document.querySelectorAll('.agent-required').forEach(field => {
                    field.removeAttribute('required');
                    if (field.type !== 'hidden') {
                        field.setAttribute('disabled', 'disabled');
                    }
                });
                // Also remove required from all fields in agent form
                if (agentForm) {
                    agentForm.querySelectorAll('input[required], select[required]').forEach(field => {
                        field.removeAttribute('required');
                    });
                }
                
                // Add required to all user-required fields and enable them
                document.querySelectorAll('.user-required').forEach(field => {
                    field.setAttribute('required', 'required');
                    field.removeAttribute('disabled');
                });
                
                // Enable user form fields
                userForm.querySelectorAll('input, select, textarea').forEach(field => {
                    if (field.type !== 'hidden' && !field.classList.contains('agent-required')) {
                        field.removeAttribute('disabled');
                    }
                });
                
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
                
                // Remove required from all user-required fields and all user form fields
                document.querySelectorAll('.user-required').forEach(field => {
                    field.removeAttribute('required');
                    if (field.type !== 'hidden') {
                        field.setAttribute('disabled', 'disabled');
                    }
                });
                // Also remove required from all fields in user form and KYC section
                if (userForm) {
                    userForm.querySelectorAll('input[required], select[required]').forEach(field => {
                        field.removeAttribute('required');
                    });
                }
                if (kycSection) {
                    kycSection.querySelectorAll('input[required], select[required]').forEach(field => {
                        field.removeAttribute('required');
                    });
                }
                
                // Add required to all agent-required fields and enable them
                document.querySelectorAll('.agent-required').forEach(field => {
                    // Only add required if it's not a radio button (radio buttons need required on the group)
                    if (field.type !== 'radio') {
                        field.setAttribute('required', 'required');
                    }
                    field.removeAttribute('disabled');
                    field.removeAttribute('hidden');
                    if (field.type !== 'hidden') {
                        field.style.display = '';
                    }
                });
                
                // Handle radio buttons separately - add required to at least one
                const genderRadios = agentForm.querySelectorAll('input[name="gender"]');
                genderRadios.forEach(radio => {
                    radio.setAttribute('required', 'required');
                    radio.removeAttribute('disabled');
                });
                
                // Enable agent form fields
                agentForm.querySelectorAll('input, select, textarea').forEach(field => {
                    if (field.type !== 'hidden' && !field.classList.contains('user-required')) {
                        field.removeAttribute('disabled');
                    }
                });
            }
        }

        // Toggle ID document fields based on document type (User Account)
        function toggleIdDocumentFields() {
            const idType = document.getElementById('id_document_type').value;
            const backImageGroup = document.getElementById('idBackImageGroup');
            const backImageInput = document.getElementById('id_back_image');
            const frontHint = document.getElementById('idFrontHint');
            
            if (idType === 'national_id') {
                // Show back image field and make it required
                if (backImageGroup) {
                    backImageGroup.style.display = 'block';
                }
                if (backImageInput) {
                    backImageInput.setAttribute('required', 'required');
                }
                if (frontHint) {
                    frontHint.textContent = 'Upload front of your National ID';
                }
            } else if (idType === 'passport') {
                // Hide back image field and remove required
                if (backImageGroup) {
                    backImageGroup.style.display = 'none';
                }
                if (backImageInput) {
                    backImageInput.removeAttribute('required');
                    backImageInput.value = '';
                }
                if (frontHint) {
                    frontHint.textContent = 'Upload your passport image';
                }
            }
        }

        // Toggle Owner ID document fields based on document type (Agent Account)
        function toggleOwnerIdDocumentFields() {
            const ownerIdType = document.getElementById('owner_id_type').value;
            const backImageGroup = document.getElementById('ownerIdBackImageGroup');
            const backImageInput = document.getElementById('owner_id_back_image');
            const frontHint = document.getElementById('ownerIdFrontHint');
            
            if (ownerIdType === 'national_id') {
                // Show back image field and make it required
                if (backImageGroup) {
                    backImageGroup.style.display = 'block';
                }
                if (backImageInput) {
                    backImageInput.setAttribute('required', 'required');
                }
                if (frontHint) {
                    frontHint.textContent = 'Upload front of owner\'s National ID';
                }
            } else if (ownerIdType === 'passport') {
                // Hide back image field and remove required
                if (backImageGroup) {
                    backImageGroup.style.display = 'none';
                }
                if (backImageInput) {
                    backImageInput.removeAttribute('required');
                    backImageInput.value = '';
                }
                if (frontHint) {
                    frontHint.textContent = 'Upload owner\'s passport image';
                }
            }
        }

        // Handle phone number with +961 prefix
        function handlePhoneNumber() {
            // User phone number
            const phoneInput = document.getElementById('phone_number');
            const phoneFullInput = document.getElementById('phone_full');
            
            if (phoneInput && phoneFullInput) {
                phoneInput.addEventListener('input', function() {
                    const phoneValue = phoneInput.value.trim();
                    // Combine +961 with the phone number
                    phoneFullInput.value = '+961' + phoneValue.replace(/^\+961/, '');
                });
            }
            
            // Agent phone number
            const agentPhoneInput = document.getElementById('agent_phone_number');
            const agentPhoneFullInput = document.getElementById('agent_phone_full');
            
            if (agentPhoneInput && agentPhoneFullInput) {
                agentPhoneInput.addEventListener('input', function() {
                    const phoneValue = agentPhoneInput.value.trim();
                    // Combine +961 with the phone number
                    agentPhoneFullInput.value = '+961' + phoneValue.replace(/^\+961/, '');
                });
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial state to user
            selectAccountType('user');
            
            // Initialize phone number handler
            handlePhoneNumber();
            
            // Form submission handler
            const registerForm = document.getElementById('registerForm');
            if (registerForm) {
                registerForm.addEventListener('submit', function(e) {
                    const button = document.getElementById('registerButton');
                    const buttonText = document.getElementById('registerButtonText');
                    const spinner = document.getElementById('registerSpinner');
                    const accountType = document.getElementById('account_type').value;
                    
                    // Update phone number with full value before submit (user account)
                    const phoneInput = document.getElementById('phone_number');
                    const phoneFullInput = document.getElementById('phone_full');
                    if (phoneInput && phoneFullInput) {
                        const phoneValue = phoneInput.value.trim();
                        phoneFullInput.value = '+961' + phoneValue.replace(/^\+961/, '');
                        // Update the phone_number field with full value
                        phoneInput.value = phoneFullInput.value;
                    }
                    
                    // Update agent phone number with full value before submit
                    const agentPhoneInput = document.getElementById('agent_phone_number');
                    const agentPhoneFullInput = document.getElementById('agent_phone_full');
                    if (agentPhoneInput && agentPhoneFullInput) {
                        const agentPhoneValue = agentPhoneInput.value.trim();
                        agentPhoneFullInput.value = '+961' + agentPhoneValue.replace(/^\+961/, '');
                        // Update the agent_phone_number field with full value
                        agentPhoneInput.value = agentPhoneFullInput.value;
                    }
                    
                    // Validate account type is set
                    if (!accountType || (accountType !== 'user' && accountType !== 'agent')) {
                        e.preventDefault();
                        alert('Please select an account type.');
                        return false;
                    }
                    
                    // Ensure visible form fields are enabled before submission
                    // (Disabled fields are not submitted, so we need visible fields enabled)
                    const accountTypeValue = document.getElementById('account_type').value;
                    if (accountTypeValue === 'agent') {
                        // Enable all agent-required fields
                        document.querySelectorAll('.agent-required').forEach(field => {
                            field.removeAttribute('disabled');
                        });
                        // Ensure all agent form fields are enabled
                        const agentForm = document.getElementById('agentFormFields');
                        if (agentForm) {
                            agentForm.querySelectorAll('input, select, textarea').forEach(field => {
                                if (field.type !== 'hidden' && !field.classList.contains('user-required')) {
                                    field.removeAttribute('disabled');
                                }
                            });
                        }
                    } else {
                        // Enable all user-required fields
                        document.querySelectorAll('.user-required').forEach(field => {
                            field.removeAttribute('disabled');
                        });
                        // Ensure all user form fields are enabled
                        const userForm = document.getElementById('userFormFields');
                        if (userForm) {
                            userForm.querySelectorAll('input, select, textarea').forEach(field => {
                                if (field.type !== 'hidden' && !field.classList.contains('agent-required')) {
                                    field.removeAttribute('disabled');
                                }
                            });
                        }
                        // Also enable KYC section fields
                        const kycSection = document.querySelector('.kyc-section');
                        if (kycSection) {
                            kycSection.querySelectorAll('input, select, textarea').forEach(field => {
                                if (field.type !== 'hidden') {
                                    field.removeAttribute('disabled');
                                }
                            });
                        }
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
