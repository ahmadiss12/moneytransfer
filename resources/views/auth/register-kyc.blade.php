@extends('layouts.auth-animated')

@section('title', 'Complete Your Registration - KYC')

@section('card-size', 'wide')

@section('content')
<div class="login-card" style="max-width: 700px;">
    <!-- Validation Error Alert -->
    @if ($errors->any())
        <div class="alert alert-error" style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: start; gap: 12px;">
            <svg style="width: 20px; height: 20px; flex-shrink: 0; margin-top: 2px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div style="flex: 1;">
                <div style="font-weight: 600; margin-bottom: 8px;">Please fix the following errors:</div>
                <ul style="margin: 0; padding-left: 20px; list-style-type: disc;">
                    @foreach ($errors->all() as $error)
                        <li style="margin-bottom: 4px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="welcome-container">
        <h2 class="welcome-title">Complete Your Registration</h2>
        <p class="welcome-subtitle">Please provide the following information to complete your registration</p>
    </div>

    <form method="POST" action="{{ route('register.kyc.store') }}" enctype="multipart/form-data" id="kycForm">
        @csrf
        <input type="hidden" name="id" value="{{ $userRequest->id }}">
        <input type="hidden" name="request_id" value="{{ $userRequest->id }}">

        <!-- Gender -->
        <div class="form-group">
            <label class="form-label">Gender</label>
            <div style="display: flex; gap: 20px; margin-top: 8px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input 
                        type="radio" 
                        name="gender" 
                        value="male" 
                        {{ old('gender') === 'male' ? 'checked' : '' }}
                        required
                        style="margin-right: 8px;"
                    >
                    <span>Male</span>
                </label>
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input 
                        type="radio" 
                        name="gender" 
                        value="female" 
                        {{ old('gender') === 'female' ? 'checked' : '' }}
                        required
                        style="margin-right: 8px;"
                    >
                    <span>Female</span>
                </label>
            </div>
            @error('gender')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Date of Birth -->
        <div class="form-group">
            <label for="dob" class="form-label">Date of Birth</label>
            <input 
                id="dob" 
                class="form-input" 
                type="date" 
                name="dob" 
                value="{{ old('dob') }}" 
                required
            />
            @error('dob')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- City -->
        <div class="form-group">
            <label for="city" class="form-label">City</label>
            <input 
                id="city" 
                class="form-input" 
                type="text" 
                name="city" 
                value="{{ old('city') }}" 
                required
                placeholder="Beirut"
            />
            @error('city')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Country (Read-only, fixed to Lebanon) -->
        <div class="form-group">
            <label for="country" class="form-label">Country</label>
            <input 
                id="country" 
                class="form-input" 
                type="text" 
                name="country" 
                value="Lebanon" 
                readonly
                style="background-color: #f3f4f6; cursor: not-allowed;"
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Country is fixed to Lebanon</small>
            @error('country')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Address -->
        <div class="form-group">
            <label for="address" class="form-label">Address</label>
            <textarea 
                id="address" 
                class="form-input" 
                name="address" 
                required
                rows="3"
                placeholder="Enter your full address"
            >{{ old('address') }}</textarea>
            @error('address')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- ID Type -->
        <div class="form-group">
            <label for="id_type" class="form-label">ID Document Type</label>
            <select 
                id="id_type" 
                class="form-input select-input" 
                name="id_type" 
                required
                onchange="toggleIdBack()"
            >
                <option value="">Select Document Type</option>
                <option value="national_id" {{ old('id_type') === 'national_id' ? 'selected' : '' }}>National ID</option>
                <option value="passport" {{ old('id_type') === 'passport' ? 'selected' : '' }}>Passport</option>
            </select>
            @error('id_type')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- ID Number -->
        <div class="form-group">
            <label for="id_number" class="form-label">ID Document Number</label>
            <input 
                id="id_number" 
                class="form-input" 
                type="text" 
                name="id_number" 
                value="{{ old('id_number') }}" 
                required
                placeholder="Enter document number"
            />
            @error('id_number')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- ID Front Image -->
        <div class="form-group">
            <label for="id_front_image" class="form-label">ID Front Image</label>
            <input 
                id="id_front_image" 
                class="form-input" 
                type="file" 
                name="id_front_image" 
                accept="image/jpeg,image/png,image/jpg" 
                required
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Max size: 10MB. Formats: JPG, PNG</small>
            @error('id_front_image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- ID Back Image -->
        <div class="form-group" id="idBackSection" style="display: none;">
            <label for="id_back_image" class="form-label">ID Back Image <span style="color: #dc2626;">*</span></label>
            <input 
                id="id_back_image" 
                class="form-input" 
                type="file" 
                name="id_back_image" 
                accept="image/jpeg,image/png,image/jpg"
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Required for National ID. Max size: 10MB. Formats: JPG, PNG</small>
            @error('id_back_image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Selfie Image -->
        <div class="form-group">
            <label for="selfie_image" class="form-label">Selfie <span style="color: #dc2626;">*</span></label>
            <input 
                id="selfie_image" 
                class="form-input" 
                type="file" 
                name="selfie_image" 
                accept="image/jpeg,image/png,image/jpg"
                required
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Required. Max size: 10MB. Formats: JPG, PNG</small>
            @error('selfie_image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Proof of Address Image -->
        <div class="form-group">
            <label for="proof_of_address_image" class="form-label">Proof of Address (Optional)</label>
            <input 
                id="proof_of_address_image" 
                class="form-input" 
                type="file" 
                name="proof_of_address_image" 
                accept="image/jpeg,image/png,image/jpg"
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Max size: 10MB. Formats: JPG, PNG</small>
            @error('proof_of_address_image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        @error('error')
            <div class="error-message" style="margin-bottom: 20px; padding: 15px; background-color: #fee2e2; color: #dc2626; border-radius: 8px;">
                {{ $message }}
            </div>
        @enderror

        <!-- Submit Button -->
        <div class="form-group-large">
            <button 
                type="submit" 
                id="kycButton"
                class="btn-primary"
            >
                <span id="buttonText">Submit KYC Information</span>
                <svg id="loadingSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function toggleIdBack() {
        const idType = document.querySelector('select[name="id_type"]').value;
        const idBackSection = document.getElementById('idBackSection');
        const idBackInput = document.getElementById('id_back_image');
        
        if (idType === 'national_id') {
            idBackSection.style.display = 'block';
            idBackInput.required = true;
        } else {
            idBackSection.style.display = 'none';
            idBackInput.required = false;
        }
    }

    document.getElementById('kycForm').addEventListener('submit', function(e) {
        const button = document.getElementById('kycButton');
        const buttonText = document.getElementById('buttonText');
        const spinner = document.getElementById('loadingSpinner');
        
        button.disabled = true;
        buttonText.textContent = 'Submitting...';
        spinner.classList.add('show');
    });
</script>
@endpush
@endsection
