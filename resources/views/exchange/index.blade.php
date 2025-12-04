@extends('layouts.user')

@section('title', 'Exchange Your Balance')
@section('page-title', 'Exchange Your Balance')
@section('page-subtitle', 'Convert USD ↔ LBP instantly')

@push('styles')
<style>
    .exchange-form-card {
        background: #fff;
        border: 1px solid #E5E7EB;
        border-radius: 18px;
        padding: 1.75rem;
        box-shadow: 0 1px 3px rgba(15,23,42,0.08);
        max-width: 600px;
    }
    .form-group {
        margin-bottom: 1.5rem;
    }
    .form-group label {
        display: block;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        color: #374151;
    }
    .radio-group {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .radio-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        font-size: 0.95rem;
        color: #374151;
        padding: 0.75rem 1rem;
        border: 1.5px solid #E5E7EB;
        border-radius: 10px;
        transition: all 0.2s ease;
        flex: 1;
        min-width: 150px;
    }
    .radio-label:hover {
        border-color: #00b67a;
        background: #f0fdf4;
    }
    .radio-label input[type="radio"] {
        width: 18px;
        height: 18px;
        accent-color: #00b67a;
    }
    .radio-label input[type="radio"]:checked + span {
        font-weight: 600;
        color: #00b67a;
    }
    .form-group input[type="number"] {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #E5E7EB;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }
    .form-group input[type="number"]:focus {
        outline: none;
        border-color: #00b67a;
        box-shadow: 0 0 0 3px rgba(0, 182, 122, 0.12);
    }
    .rate-display {
        padding: 0.75rem 1rem;
        background: #f0fdf4;
        border: 1.5px solid #BBF7D0;
        border-radius: 10px;
        font-size: 0.95rem;
        color: #166534;
        font-weight: 500;
    }
    .receive-display {
        padding: 0.75rem 1rem;
        background: #ECFDF5;
        border: 1.5px solid #BBF7D0;
        border-radius: 10px;
        font-size: 1rem;
        color: #047857;
        font-weight: 600;
        text-align: center;
    }
    .balance-info {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: #F9FAFB;
        border-radius: 10px;
        font-size: 0.9rem;
    }
    .balance-item {
        flex: 1;
    }
    .balance-label {
        color: #6B7280;
        font-size: 0.85rem;
        margin-bottom: 0.25rem;
    }
    .balance-value {
        color: #111827;
        font-weight: 600;
        font-size: 1rem;
    }
    .form-actions {
        margin-top: 2rem;
        display: flex;
        gap: 1rem;
    }
    .btn-primary {
        flex: 1;
        padding: 0.85rem 1.5rem;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, #00b67a, #009966);
        color: #fff;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        font-size: 0.95rem;
    }
    .btn-primary:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(0, 182, 122, 0.25);
    }
    .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .alert-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,0.18);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        padding: 1rem;
    }
    .alert-card {
        background: #fff;
        border-radius: 16px;
        padding: 1.5rem 1.75rem;
        box-shadow: 0 20px 40px rgba(15,23,42,0.25);
        max-width: 380px;
        width: 100%;
        text-align: left;
    }
    .alert-card h3 {
        margin: 0 0 0.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        color: #111827;
    }
    .alert-card p {
        margin: 0 0 1.25rem;
        font-size: 0.9rem;
        color: #6B7280;
    }
    .alert-actions {
        display: flex;
        gap: 0.75rem;
    }
    .alert-actions button {
        flex: 1;
        padding: 0.875rem 1rem;
        border-radius: 8px;
        border: none;
        font-weight: 600;
        font-size: 0.9375rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .alert-actions .btn-primary {
        background: linear-gradient(135deg, #00b67a, #009966);
        color: #fff;
    }
    .alert-actions .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 182, 122, 0.3);
    }
    .loading {
        opacity: 0.6;
        pointer-events: none;
    }
</style>
@endpush

@section('content')
    <div class="exchange-form-card">
        <div class="balance-info">
            <div class="balance-item">
                <div class="balance-label">USD Balance</div>
                <div class="balance-value">${{ number_format($usd_balance, 2) }}</div>
            </div>
            <div class="balance-item">
                <div class="balance-label">LBP Balance</div>
                <div class="balance-value">{{ number_format($lbp_balance, 0) }} LBP</div>
            </div>
        </div>

        <form id="exchangeForm" onsubmit="submitExchange(event)">
            @csrf
            <div class="form-group">
                <label>Direction</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="direction" value="usd_to_lbp" checked onchange="updateCalculation()">
                        <span>USD → LBP</span>
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="direction" value="lbp_to_usd" onchange="updateCalculation()">
                        <span>LBP → USD</span>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="amount">Amount</label>
                <input type="number" name="amount" id="amount" step="0.01" min="0.01" placeholder="0.00" required oninput="updateCalculation()">
            </div>

            <div class="form-group">
                <label>Exchange Rate</label>
                <div class="rate-display" id="rateDisplay">
                    Loading exchange rate...
                </div>
            </div>

            <div class="form-group">
                <label>You Will Receive</label>
                <div class="receive-display" id="receiveDisplay">
                    0.00
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary" id="submitBtn">Exchange Now</button>
            </div>
        </form>
    </div>

    <!-- Alert Overlay -->
    <div class="alert-overlay" id="alertOverlay" style="display:none;">
        <div class="alert-card">
            <h3 id="alertTitle">Alert</h3>
            <p id="alertMessage"></p>
            <div class="alert-actions">
                <button type="button" class="btn-primary" onclick="hideAlert()">OK</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let exchangeRateLbp = null;
    let exchangeRateUsd = null;
    let rateLoaded = false;

    // Fetch exchange rate on page load
    document.addEventListener('DOMContentLoaded', function() {
        fetchExchangeRate();
    });

    function fetchExchangeRate() {
        const rateDisplay = document.getElementById('rateDisplay');
        rateDisplay.textContent = 'Loading exchange rate...';
        rateDisplay.style.background = '#f0fdf4';
        rateDisplay.style.borderColor = '#BBF7D0';
        rateDisplay.style.color = '#166534';

        fetch('{{ route("exchange.rate") }}', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            credentials: 'same-origin'
        })
            .then(response => {
                // Check if response is ok
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Exchange rate API response:', data);
                
                if (data.success && data.rate_lbp && data.rate_lbp > 0) {
                    exchangeRateLbp = parseFloat(data.rate_lbp);
                    exchangeRateUsd = parseFloat(data.rate_usd);
                    
                    // Validate rates are valid numbers
                    if (isNaN(exchangeRateLbp) || isNaN(exchangeRateUsd) || exchangeRateLbp <= 0) {
                        throw new Error('Invalid rate values received');
                    }
                    
                    rateLoaded = true;
                    
                    rateDisplay.textContent = `Current Rate: 1 USD = ${exchangeRateLbp.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2})} LBP`;
                    rateDisplay.style.background = '#f0fdf4';
                    rateDisplay.style.borderColor = '#BBF7D0';
                    rateDisplay.style.color = '#166534';
                    updateCalculation();
                } else {
                    throw new Error(data.message || 'Invalid API response: ' + JSON.stringify(data));
                }
            })
            .catch(error => {
                console.error('Error fetching exchange rate:', error);
                console.error('Error details:', {
                    message: error.message,
                    stack: error.stack
                });
                
                rateDisplay.textContent = 'Exchange rate unavailable. Please refresh the page.';
                rateDisplay.style.background = '#FEE2E2';
                rateDisplay.style.borderColor = '#FCA5A5';
                rateDisplay.style.color = '#B91C1C';
                rateLoaded = false;
            });
    }

    function updateCalculation() {
        const amountInput = document.getElementById('amount');
        const receiveDisplay = document.getElementById('receiveDisplay');
        const direction = document.querySelector('input[name="direction"]:checked')?.value;

        if (!rateLoaded || !direction) {
            receiveDisplay.textContent = '0.00';
            return;
        }

        const amount = parseFloat(amountInput.value) || 0;

        if (amount <= 0) {
            receiveDisplay.textContent = '0.00';
            return;
        }

        let receivedAmount = 0;
        if (direction === 'usd_to_lbp') {
            receivedAmount = amount * exchangeRateLbp;
            receiveDisplay.textContent = receivedAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' LBP';
        } else {
            receivedAmount = amount * exchangeRateUsd;
            receiveDisplay.textContent = '$' + receivedAmount.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' USD';
        }
    }

    function submitExchange(event) {
        event.preventDefault();

        if (!rateLoaded) {
            showAlert('Error', 'Exchange rate is not available. Please refresh the page and try again.');
            return;
        }

        const form = event.target;
        const formData = new FormData(form);
        const amount = parseFloat(formData.get('amount'));
        const direction = formData.get('direction');

        // Client-side validation
        if (!amount || amount <= 0) {
            showAlert('Error', 'Please enter a valid amount.');
            return;
        }

        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Processing...';
        form.classList.add('loading');

        fetch('{{ route("exchange.convert") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                direction: direction,
                amount: amount
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Success', data.message);
                // Reset form
                form.reset();
                document.getElementById('receiveDisplay').textContent = '0.00';
                // Reload page after 2 seconds to show updated balances
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                showAlert('Error', data.message || 'Exchange failed. Please try again.');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Exchange Now';
                form.classList.remove('loading');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Error', 'An error occurred. Please try again.');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Exchange Now';
            form.classList.remove('loading');
        });
    }

    function showAlert(title, message) {
        document.getElementById('alertTitle').textContent = title;
        document.getElementById('alertMessage').textContent = message;
        document.getElementById('alertOverlay').style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function hideAlert() {
        document.getElementById('alertOverlay').style.display = 'none';
        document.body.style.overflow = 'auto';
    }

    // Close alert when clicking outside
    document.getElementById('alertOverlay')?.addEventListener('click', function(e) {
        if (e.target === this) {
            hideAlert();
        }
    });
</script>
@endpush

