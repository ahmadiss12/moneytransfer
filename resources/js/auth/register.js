/**
 * Registration Form Handler
 * Handles user and agent account type switching and form validation
 */

// Make function available globally immediately (before DOM is ready)
window.selectAccountType = function(type) {
    console.log('selectAccountType called with type:', type);
    const userBtn = document.getElementById('userTypeBtn');
    const agentBtn = document.getElementById('agentTypeBtn');
    const userForm = document.getElementById('userFormFields');
    const agentForm = document.getElementById('agentFormFields');
    const accountTypeInput = document.getElementById('account_type');
    
    // Check if elements exist
    if (!userBtn || !agentBtn || !userForm || !agentForm || !accountTypeInput) {
        console.error('Registration form elements not found', {
            userBtn: !!userBtn,
            agentBtn: !!agentBtn,
            userForm: !!userForm,
            agentForm: !!agentForm,
            accountTypeInput: !!accountTypeInput
        });
        return;
    }
    
    if (type === 'user') {
        // User form selected
        userBtn.classList.add('active');
        agentBtn.classList.remove('active');
        userForm.style.display = 'grid'; // Use grid to match CSS
        agentForm.style.display = 'none';
        accountTypeInput.value = 'user';
        
        // Remove required from hidden agent fields to prevent browser validation
        agentForm.querySelectorAll('input[required], select[required]').forEach(field => {
            field.removeAttribute('required');
            field.removeAttribute('aria-required');
        });
        
        // Clear agent form values (optional - for better UX)
        agentForm.querySelectorAll('input:not([type="hidden"]), select').forEach(field => {
            if (field.type !== 'file' && field.type !== 'submit' && field.type !== 'button') {
                field.value = '';
            }
        });
        
        // Ensure user form required fields are properly set (except optional fields)
        userForm.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], input[type="date"], select').forEach(field => {
            if (!field.hasAttribute('required') && 
                field.name !== 'city' && 
                field.name !== 'profile_image' && 
                field.name !== 'occupation' && 
                field.name !== 'income_source') {
                field.setAttribute('required', 'required');
            }
        });
        
        // Ensure KYC fields are required (they're inside userForm)
        const kycSection = userForm.querySelector('.kyc-section');
        if (kycSection) {
            kycSection.querySelectorAll('input[required], select[required]').forEach(field => {
                field.setAttribute('required', 'required');
            });
        }
        
    } else if (type === 'agent') {
        // Agent form selected
        console.log('Switching to agent form');
        agentBtn.classList.add('active');
        userBtn.classList.remove('active');
        userForm.style.display = 'none';
        agentForm.style.display = 'grid'; // Use grid to match CSS
        accountTypeInput.value = 'agent';
        
        console.log('Agent form display set to:', agentForm.style.display);
        console.log('Agent form computed display:', window.getComputedStyle(agentForm).display);
        
        // Remove required from hidden user fields (including KYC) to prevent browser validation
        userForm.querySelectorAll('input[required], select[required]').forEach(field => {
            field.removeAttribute('required');
            field.removeAttribute('aria-required');
        });
        
        // Clear user form values (optional - for better UX)
        userForm.querySelectorAll('input:not([type="hidden"]), select').forEach(field => {
            if (field.type !== 'file' && field.type !== 'submit' && field.type !== 'button') {
                field.value = '';
            }
        });
        
        // Ensure agent form required fields are properly set (except optional fields)
        agentForm.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], select').forEach(field => {
            if (!field.hasAttribute('required') && 
                field.name !== 'license_number' && 
                field.name !== 'documents') {
                field.setAttribute('required', 'required');
            }
        });
    } else {
        console.error('Invalid account type:', type);
    }
};

// Log that the module has loaded
console.log('Registration module loaded, selectAccountType function available:', typeof window.selectAccountType);

// Initialize form on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set initial state
    if (typeof window.selectAccountType === 'function') {
        window.selectAccountType('user');
    } else {
        console.error('selectAccountType function not available');
    }
    
    // Add event listeners to account type buttons
    const userBtn = document.getElementById('userTypeBtn');
    const agentBtn = document.getElementById('agentTypeBtn');
    
    if (userBtn) {
        userBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (typeof window.selectAccountType === 'function') {
                window.selectAccountType('user');
            }
        });
    }
    
    if (agentBtn) {
        agentBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (typeof window.selectAccountType === 'function') {
                window.selectAccountType('agent');
            }
        });
    } else {
        console.error('Agent button not found!');
    }
    
    // Form submission handler
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const button = document.getElementById('registerButton');
            const buttonText = document.getElementById('registerButtonText');
            const spinner = document.getElementById('registerSpinner');
            const accountType = document.getElementById('account_type').value;
            
            // Log account type for debugging
            console.log('Form submission - Account type:', accountType);
            
            // Ensure account_type is set correctly
            if (!accountType || (accountType !== 'user' && accountType !== 'agent')) {
                e.preventDefault();
                alert('Please select an account type.');
                return false;
            }
            
            // Basic client-side validation before submit
            let isValid = true;
            const activeForm = accountType === 'user' 
                ? document.getElementById('userFormFields') 
                : document.getElementById('agentFormFields');
            
            if (!activeForm) {
                e.preventDefault();
                alert('Form error: Please refresh the page and try again.');
                return false;
            }
            
            // Check required fields in active form
            activeForm.querySelectorAll('input[required], select[required]').forEach(field => {
                if (!field.value.trim() && field.type !== 'file') {
                    isValid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            // Check file inputs
            activeForm.querySelectorAll('input[type="file"][required]').forEach(field => {
                if (!field.files || field.files.length === 0) {
                    isValid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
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

