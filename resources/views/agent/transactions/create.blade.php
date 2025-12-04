<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Transaction - Agent Dashboard</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/chatbot.css') }}">
    <script src="{{ asset('js/script.js') }}"></script>
</head>
<body class="antialiased">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon">
                    <svg class="logo-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h1 class="brand-title">Money Transfer</h1>
            </div>
            
            <nav class="sidebar-nav">
                <a href="{{ route('agent.dashboard') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('agent.chat.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    <span>Chat</span>
                </a>
                <a href="{{ route('agent.transactions.index') }}" class="nav-item active">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Transactions</span>
                </a>
                <a href="{{ route('agent.commissions.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Commissions</span>
                </a>
                <a href="{{ route('agent.store-settings.edit') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span>Store Settings</span>
                </a>
                <a href="{{ route('agent.profile.edit') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span>Profile</span>
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="dashboard-header">
                <div class="header-left">
                    <a href="{{ route('agent.transactions.index') }}" class="back-link">
                        <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Back to Transactions
                    </a>
                    <h2 class="page-title">Create New Transaction</h2>
                    <p class="page-subtitle">Enter transaction details to create a new money transfer</p>
                </div>
            </header>

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('agent.transactions.store') }}" enctype="multipart/form-data" class="profile-form">
                @csrf

                <!-- Sender Information -->
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Sender Information</h3>
                    </div>
                    <div class="card-content">
                        <div class="alert alert-info" style="margin-bottom: 1.5rem;">
                            <strong>Note:</strong> Enter the sender's phone number. If they have an account, it will be found automatically. ID verification is required for all senders.
                        </div>
                        <div class="form-group">
                            <label for="sender_phone" class="form-label">Sender Phone Number *</label>
                            <input 
                                type="text" 
                                name="sender_phone" 
                                id="sender_phone" 
                                value="{{ old('sender_phone') }}" 
                                required 
                                class="form-input"
                                placeholder="Enter phone number (e.g., +1234567890)"
                                autocomplete="off"
                            >
                            @error('sender_phone')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                            <small class="form-help">Enter the phone number of the sender. The system will check if they have an account.</small>
                        </div>
                        <div id="sender-info" style="display: none; margin-top: 1rem; padding: 1rem; background: #F0FDF4; border: 1px solid #6EE7B7; border-radius: 8px;">
                            <p style="margin: 0; font-weight: 500; color: #065F46;" id="sender-details"></p>
                        </div>
                        
                        <!-- Hidden field for sender account status -->
                        <input type="hidden" name="sender_has_account" id="sender_has_account" value="0">
                        <input type="hidden" name="sender_id" id="sender_id" value="">
                        
                        <!-- Fields for sender without account (name only) -->
                        <div id="sender-no-account-fields" style="display: none; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #E5E7EB;">
                            <div class="form-group">
                                <label for="sender_name" class="form-label">Sender Full Name *</label>
                                <input 
                                    type="text" 
                                    name="sender_name" 
                                    id="sender_name" 
                                    value="{{ old('sender_name') }}" 
                                    class="form-input"
                                    placeholder="Enter sender's full name"
                                >
                                @error('sender_name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- ID Document fields (required for all senders) -->
                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #E5E7EB;">
                            <h4 style="margin-bottom: 1rem; font-size: 1rem; font-weight: 600;">ID Verification (Required for all senders)</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="sender_id_front" class="form-label">ID Document (Front) *</label>
                                    <input 
                                        type="file" 
                                        name="sender_id_front" 
                                        id="sender_id_front" 
                                        accept="image/jpeg,image/jpg,image/png,application/pdf"
                                        class="form-input"
                                        required
                                    >
                                    @error('sender_id_front')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                    <small class="form-help">Upload front side of ID (JPG, PNG, or PDF, max 5MB)</small>
                                </div>
                                <div class="form-group">
                                    <label for="sender_id_back" class="form-label">ID Document (Back) *</label>
                                    <input 
                                        type="file" 
                                        name="sender_id_back" 
                                        id="sender_id_back" 
                                        accept="image/jpeg,image/jpg,image/png,application/pdf"
                                        class="form-input"
                                        required
                                    >
                                    @error('sender_id_back')
                                        <span class="form-error">{{ $message }}</span>
                                    @enderror
                                    <small class="form-help">Upload back side of ID (JPG, PNG, or PDF, max 5MB)</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Receiver/Beneficiary Information -->
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Receiver/Beneficiary Information</h3>
                    </div>
                    <div class="card-content">
                        <div class="alert alert-info" style="margin-bottom: 1.5rem;">
                            <strong>Note:</strong> Enter the receiver's phone number. If they have an account, money will be sent to their account. If not, they can collect from any agent using their phone number.
                        </div>
                        <div class="form-group">
                            <label for="receiver_phone" class="form-label">Receiver Phone Number *</label>
                            <input 
                                type="text" 
                                name="receiver_phone" 
                                id="receiver_phone" 
                                value="{{ old('receiver_phone') }}" 
                                required 
                                class="form-input"
                                placeholder="Enter phone number (e.g., +1234567890)"
                                autocomplete="off"
                            >
                            @error('receiver_phone')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                            <small class="form-help">Enter the phone number of the receiver. The system will check if they have an account.</small>
                        </div>
                        <div id="receiver-info" style="display: none; margin-top: 1rem; padding: 1rem; background: #F0FDF4; border: 1px solid #6EE7B7; border-radius: 8px;">
                            <p style="margin: 0; font-weight: 500; color: #065F46;" id="receiver-details"></p>
                        </div>
                        
                        <!-- Hidden field for receiver account status -->
                        <input type="hidden" name="receiver_has_account" id="receiver_has_account" value="0">
                        <input type="hidden" name="receiver_id" id="receiver_id" value="">
                        
                        <!-- Fields for receiver without account (name only) -->
                        <div id="receiver-no-account-fields" style="display: none; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #E5E7EB;">
                            <div class="form-group">
                                <label for="receiver_name" class="form-label">Receiver Full Name *</label>
                                <input 
                                    type="text" 
                                    name="receiver_name" 
                                    id="receiver_name" 
                                    value="{{ old('receiver_name') }}" 
                                    class="form-input"
                                    placeholder="Enter receiver's full name"
                                >
                                @error('receiver_name')
                                    <span class="form-error">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Legacy beneficiary fields (hidden, for compatibility) -->
                        <input type="hidden" name="beneficiary_first_name" id="beneficiary_first_name" value="Receiver">
                        <input type="hidden" name="beneficiary_last_name" id="beneficiary_last_name" value="User">
                        <input type="hidden" name="beneficiary_email" id="beneficiary_email" value="">
                        <input type="hidden" name="beneficiary_phone" id="beneficiary_phone" value="">
                        <div class="form-group" style="margin-top: 1.5rem;">
                            <label for="beneficiary_country" class="form-label">Country *</label>
                            <input type="text" name="beneficiary_country" id="beneficiary_country" value="{{ old('beneficiary_country') }}" required class="form-input" placeholder="e.g., USA, UK, Canada">
                            @error('beneficiary_country')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Transfer Details -->
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Transfer Details</h3>
                    </div>
                    <div class="card-content">
                        <!-- Hidden fields - use preferred currency and e_wallet -->
                        <input type="hidden" name="source_currency" id="source_currency" value="{{ Auth::user()->preferred_currency ?? 'USD' }}">
                        <input type="hidden" name="destination_currency" id="destination_currency" value="{{ Auth::user()->preferred_currency ?? 'USD' }}">
                        <input type="hidden" name="payment_method" value="e_wallet">
                        
                        <div class="form-group">
                            <label for="send_amount" class="form-label">Send Amount (<span id="currency-label">{{ Auth::user()->preferred_currency ?? 'USD' }}</span>) *</label>
                            <input type="number" name="send_amount" id="send_amount" step="0.01" min="0.01" value="{{ old('send_amount') }}" required class="form-input" placeholder="0.00">
                            @error('send_amount')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="payout_method" class="form-label">Payout Method *</label>
                            <select name="payout_method" id="payout_method" required class="form-input">
                                <option value="">Select method</option>
                                <option value="cash_pickup" {{ old('payout_method') == 'cash_pickup' ? 'selected' : '' }}>Cash Pickup</option>
                                <option value="mobile_wallet" {{ old('payout_method') == 'mobile_wallet' ? 'selected' : '' }}>Mobile Wallet</option>
                                <option value="bank_deposit" {{ old('payout_method') == 'bank_deposit' ? 'selected' : '' }}>Bank Deposit</option>
                            </select>
                            @error('payout_method')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-input" placeholder="Optional transaction description">{{ old('description') }}</textarea>
                            @error('description')
                                <span class="form-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Create Transaction</button>
                    <a href="{{ route('agent.transactions.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </main>
    </div>
    
    <script>
        // Real-time user validation by phone
        const senderPhoneInput = document.getElementById('sender_phone');
        const senderInfo = document.getElementById('sender-info');
        const senderDetails = document.getElementById('sender-details');
        const senderHasAccountInput = document.getElementById('sender_has_account');
        const senderIdInput = document.getElementById('sender_id');
        const senderNoAccountFields = document.getElementById('sender-no-account-fields');
        const senderNameInput = document.getElementById('sender_name');
        const senderIdFrontInput = document.getElementById('sender_id_front');
        const senderIdBackInput = document.getElementById('sender_id_back');
        let searchTimeout;
        
        senderPhoneInput.addEventListener('input', function() {
            const phone = this.value.trim();
            
            // Clear previous timeout
            clearTimeout(searchTimeout);
            
                    // Hide info box while typing
                    senderInfo.style.display = 'none';
                    senderNoAccountFields.style.display = 'none';
                    
                    // Reset fields
                    senderHasAccountInput.value = '0';
                    senderIdInput.value = '';
                    senderNameInput.required = false;
                    
                    // ID documents are always required
                    senderIdFrontInput.required = true;
                    senderIdBackInput.required = true;
            
            // Only search if phone looks valid (at least 7 digits)
            if (phone && phone.replace(/[^0-9]/g, '').length >= 7) {
                // Debounce: wait 500ms after user stops typing
                searchTimeout = setTimeout(function() {
                    searchUser(phone);
                }, 500);
            }
        });
        
        function searchUser(phone) {
            fetch('{{ route('agent.transactions.search-user') }}?phone=' + encodeURIComponent(phone), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.found && data.hasAccount) {
                    // User found with account
                    senderDetails.innerHTML = '<strong>✓ ' + data.message + '</strong>';
                    senderInfo.style.display = 'block';
                    senderInfo.style.background = '#D1FAE5';
                    senderInfo.style.borderColor = '#6EE7B7';
                    senderDetails.style.color = '#065F46';
                    
                    // Set account fields
                    senderHasAccountInput.value = '1';
                    senderIdInput.value = data.user.id;
                    
                    // Hide no-account fields (name only)
                    senderNoAccountFields.style.display = 'none';
                    senderNameInput.required = false;
                    
                    // ID documents are always required
                    senderIdFrontInput.required = true;
                    senderIdBackInput.required = true;
                } else {
                    // User not found - show no-account fields
                    senderDetails.innerHTML = '<strong>ℹ ' + data.message + '</strong>';
                    senderInfo.style.display = 'block';
                    senderInfo.style.background = '#FEF3C7';
                    senderInfo.style.borderColor = '#FCD34D';
                    senderDetails.style.color = '#92400E';
                    
                    // Set no-account fields
                    senderHasAccountInput.value = '0';
                    senderIdInput.value = '';
                    
                    // Show and require no-account fields (name)
                    senderNoAccountFields.style.display = 'block';
                    senderNameInput.required = true;
                    
                    // ID documents are always required
                    senderIdFrontInput.required = true;
                    senderIdBackInput.required = true;
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
        
        // Real-time receiver validation by phone
        const receiverPhoneInput = document.getElementById('receiver_phone');
        const receiverInfo = document.getElementById('receiver-info');
        const receiverDetails = document.getElementById('receiver-details');
        const receiverHasAccountInput = document.getElementById('receiver_has_account');
        const receiverIdInput = document.getElementById('receiver_id');
        const receiverNoAccountFields = document.getElementById('receiver-no-account-fields');
        const receiverNameInput = document.getElementById('receiver_name');
        const payoutMethodSelect = document.getElementById('payout_method');
        let receiverSearchTimeout;
        
        if (receiverPhoneInput) {
            receiverPhoneInput.addEventListener('input', function() {
                const phone = this.value.trim();
                
                clearTimeout(receiverSearchTimeout);
                
                if (receiverInfo) receiverInfo.style.display = 'none';
                if (receiverNoAccountFields) receiverNoAccountFields.style.display = 'none';
                
                if (receiverHasAccountInput) receiverHasAccountInput.value = '0';
                if (receiverIdInput) receiverIdInput.value = '';
                if (receiverNameInput) receiverNameInput.required = false;
                
                if (phone && phone.replace(/[^0-9]/g, '').length >= 7) {
                    receiverSearchTimeout = setTimeout(function() {
                        searchReceiver(phone);
                    }, 500);
                }
            });
        }
        
        function searchReceiver(phone) {
            fetch('{{ route('agent.transactions.search-receiver') }}?phone=' + encodeURIComponent(phone), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (!receiverInfo || !receiverDetails) return;
                
                if (data.found && data.hasAccount) {
                    receiverDetails.innerHTML = '<strong>✓ ' + data.message + '</strong><br>Money will be sent to their account.';
                    receiverInfo.style.display = 'block';
                    receiverInfo.style.background = '#D1FAE5';
                    receiverInfo.style.borderColor = '#6EE7B7';
                    receiverDetails.style.color = '#065F46';
                    
                    if (receiverHasAccountInput) receiverHasAccountInput.value = '1';
                    if (receiverIdInput) receiverIdInput.value = data.user.id;
                    if (receiverNoAccountFields) receiverNoAccountFields.style.display = 'none';
                    if (receiverNameInput) receiverNameInput.required = false;
                    
                    // Set payout method to mobile_wallet when receiver has account
                    if (payoutMethodSelect) {
                        payoutMethodSelect.innerHTML = '<option value="mobile_wallet" selected>Mobile Wallet</option>';
                        payoutMethodSelect.value = 'mobile_wallet';
                    }
                } else {
                    receiverDetails.innerHTML = '<strong>ℹ ' + data.message + '</strong><br>They can collect from any agent using their phone number.';
                    receiverInfo.style.display = 'block';
                    receiverInfo.style.background = '#FEF3C7';
                    receiverInfo.style.borderColor = '#FCD34D';
                    receiverDetails.style.color = '#92400E';
                    
                    if (receiverHasAccountInput) receiverHasAccountInput.value = '0';
                    if (receiverIdInput) receiverIdInput.value = '';
                    if (receiverNoAccountFields) receiverNoAccountFields.style.display = 'block';
                    if (receiverNameInput) receiverNameInput.required = true;
                    
                    // Set payout method to cash_pickup when receiver doesn't have account
                    if (payoutMethodSelect) {
                        payoutMethodSelect.innerHTML = '<option value="cash_pickup" selected>Cash Pickup</option>';
                        payoutMethodSelect.value = 'cash_pickup';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
        
        // Initialize form on page load - set defaults for receiver without account
        document.addEventListener('DOMContentLoaded', function() {
            // Set payout to cash_pickup by default (will change to mobile_wallet if receiver has account)
            if (payoutMethodSelect && !payoutMethodSelect.value) {
                payoutMethodSelect.value = 'cash_pickup';
            }
        });
    </script>

    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>

