<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Search Pending Transfers - Agent Dashboard</title>
    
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
                <a href="{{ route('agent.transactions.index') }}" class="nav-item">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span>Transactions</span>
                </a>
                <a href="{{ route('agent.transactions.search-pending') }}" class="nav-item active">
                    <svg class="nav-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <span>Search Pending</span>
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
                    <h2 class="page-title">Search Pending Transfers</h2>
                    <p class="page-subtitle">Search for pending transfers by receiver phone number to complete them</p>
                </div>
            </header>

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">Search by Receiver Phone Number</h3>
                </div>
                <div class="card-content">
                    <div class="alert alert-info" style="margin-bottom: 1.5rem;">
                        <strong>Note:</strong> Enter the receiver's phone number to find pending transfers. Any agent can complete pending transfers.
                    </div>
                    <div class="form-group">
                        <label for="search_phone" class="form-label">Receiver Phone Number *</label>
                        <input 
                            type="text" 
                            name="search_phone" 
                            id="search_phone" 
                            class="form-input"
                            placeholder="Enter phone number (e.g., +1234567890)"
                            autocomplete="off"
                        >
                        <small class="form-help">Enter the phone number of the receiver to find their pending transfers.</small>
                    </div>
                    <button type="button" id="search-btn" class="btn btn-primary" style="margin-top: 1rem;">Search</button>
                </div>
            </div>

            <div id="results-container" style="display: none; margin-top: 2rem;">
                <div class="content-card">
                    <div class="card-header">
                        <h3 class="card-title">Pending Transfers</h3>
                    </div>
                    <div class="card-content">
                        <div id="results-message" style="margin-bottom: 1rem;"></div>
                        <div id="transfers-list"></div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        const searchPhoneInput = document.getElementById('search_phone');
        const searchBtn = document.getElementById('search-btn');
        const resultsContainer = document.getElementById('results-container');
        const resultsMessage = document.getElementById('results-message');
        const transfersList = document.getElementById('transfers-list');
        
        function searchPendingTransfers() {
            const phone = searchPhoneInput.value.trim();
            
            if (!phone || phone.replace(/[^0-9+]/g, '').length < 7) {
                alert('Please enter a valid phone number (at least 7 digits)');
                return;
            }
            
            searchBtn.disabled = true;
            searchBtn.textContent = 'Searching...';
            resultsContainer.style.display = 'none';
            resultsMessage.innerHTML = '';
            transfersList.innerHTML = '';
            
            const searchUrl = '{{ route('agent.transactions.search-pending-ajax') }}?phone=' + encodeURIComponent(phone);
            console.log('Searching with URL:', searchUrl);
            
            fetch(searchUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                credentials: 'same-origin'
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    return response.text().then(text => {
                        console.error('Non-JSON response:', text);
                        throw new Error('Server returned non-JSON response');
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                searchBtn.disabled = false;
                searchBtn.textContent = 'Search';
                
                if (data.found && data.transfers && data.transfers.length > 0) {
                    resultsMessage.innerHTML = '<div class="alert alert-success">' + (data.message || 'Found ' + data.transfers.length + ' pending transfer(s)') + '</div>';
                    transfersList.innerHTML = '';
                    
                    data.transfers.forEach(transfer => {
                        const transferCard = document.createElement('div');
                        transferCard.className = 'content-card';
                        transferCard.style.marginBottom = '1rem';
                        
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        const baseUrl = '{{ url("agent/transactions") }}';
                        
                        transferCard.innerHTML = `
                            <div class="card-content">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                    <div>
                                        <h4 style="margin: 0 0 0.5rem 0;">Tracking: ${transfer.tracking_number || 'N/A'}</h4>
                                        <p style="margin: 0; color: #6B7280;">
                                            <strong>Amount:</strong> ${transfer.receive_amount || '0.00'} ${transfer.destination_currency || ''}<br>
                                            <strong>From:</strong> ${transfer.sender_name || 'N/A'}<br>
                                            <strong>To:</strong> ${transfer.receiver_name || 'N/A'}<br>
                                            <strong>Created:</strong> ${transfer.created_at || 'N/A'}
                                        </p>
                                    </div>
                                    <span class="badge badge-warning">${transfer.status || 'pending'}</span>
                                </div>
                                <form method="POST" action="${baseUrl}/${transfer.id}/complete" style="display: inline;">
                                    <input type="hidden" name="_token" value="${csrfToken}">
                                    <button type="submit" class="btn btn-primary" onclick="return confirm('Are you sure you want to complete this transfer?')">
                                        Complete Transfer
                                    </button>
                                </form>
                                <a href="${baseUrl}/${transfer.id}" class="btn btn-secondary" style="margin-left: 0.5rem;">
                                    View Details
                                </a>
                            </div>
                        `;
                        transfersList.appendChild(transferCard);
                    });
                    
                    resultsContainer.style.display = 'block';
                } else {
                    resultsMessage.innerHTML = '<div class="alert alert-warning">' + (data.message || 'No pending transfers found for this phone number.') + '</div>';
                    transfersList.innerHTML = '';
                    resultsContainer.style.display = 'block';
                }
            })
            .catch(error => {
                searchBtn.disabled = false;
                searchBtn.textContent = 'Search';
                console.error('Search error:', error);
                resultsMessage.innerHTML = '<div class="alert alert-error">An error occurred while searching. Please check the console for details and try again.</div>';
                resultsContainer.style.display = 'block';
            });
        }
        
        searchBtn.addEventListener('click', searchPendingTransfers);
        
        searchPhoneInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchPendingTransfers();
            }
        });
    </script>

    <!-- Floating Chatbot Widget -->
    @include('components.chatbot-widget')
    
    <!-- Chatbot JavaScript -->
    <script src="{{ asset('js/chatbot.js') }}"></script>
</body>
</html>

