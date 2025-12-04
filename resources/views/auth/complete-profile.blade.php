@extends('layouts.auth-animated')

@section('title', 'Complete Profile - Money Transfer')

@section('content')
<div class="login-card" style="max-width: 800px;">
    <!-- Success Message -->
    @if (session('success'))
        <div class="alert alert-success" style="background-color: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Alert -->
    @if ($errors->any())
        <div class="alert alert-error" style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #dc2626; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <div style="font-weight: 600; margin-bottom: 8px;">Please fix the following errors:</div>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Welcome Message -->
    <div class="welcome-container">
        <h2 class="welcome-title">Complete Your Profile</h2>
        <p class="welcome-subtitle">Fill in your details to unlock all features</p>
    </div>

    <form method="POST" action="{{ route('complete-profile.store') }}" enctype="multipart/form-data" id="completeProfileForm">
        @csrf

        <!-- Full Name -->
        <div class="form-group">
            <label for="name" class="form-label">Full Name *</label>
            <input 
                id="name" 
                class="form-input" 
                type="text" 
                name="name" 
                value="{{ old('name', $user->name) }}" 
                required 
                autofocus 
                placeholder="John Doe"
            />
            @error('name')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Gender -->
        <div class="form-group">
            <label class="form-label">Gender *</label>
            <div style="display: flex; gap: 20px; margin-top: 8px;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input 
                        type="radio" 
                        name="gender" 
                        value="male" 
                        {{ old('gender', $user->gender) === 'male' ? 'checked' : '' }}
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
                        {{ old('gender', $user->gender) === 'female' ? 'checked' : '' }}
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
            <label for="dob" class="form-label">Date of Birth *</label>
            <input 
                id="dob" 
                class="form-input" 
                type="date" 
                name="dob" 
                value="{{ old('dob', $user->dob ? $user->dob->format('Y-m-d') : '') }}" 
                required 
                max="{{ now()->subYears(18)->format('Y-m-d') }}"
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Must be 18 years or older</small>
            @error('dob')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- ID Number -->
        <div class="form-group">
            <label for="id_number" class="form-label">ID Number *</label>
            <input 
                id="id_number" 
                class="form-input" 
                type="text" 
                name="id_number" 
                value="{{ old('id_number', $user->id_number) }}" 
                required 
                placeholder="12345678"
            />
            @error('id_number')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- ID Front Image -->
        <div class="form-group">
            <label for="id_front_image" class="form-label">ID Front Image *</label>
            <input 
                id="id_front_image" 
                class="form-input" 
                type="file" 
                name="id_front_image" 
                accept="image/jpeg,image/png,image/jpg"
                required 
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Max size: 10MB (JPEG, PNG, JPG)</small>
            @error('id_front_image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- ID Back Image -->
        <div class="form-group">
            <label for="id_back_image" class="form-label">ID Back Image *</label>
            <input 
                id="id_back_image" 
                class="form-input" 
                type="file" 
                name="id_back_image" 
                accept="image/jpeg,image/png,image/jpg"
                required 
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Max size: 10MB (JPEG, PNG, JPG)</small>
            @error('id_back_image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Selfie Image -->
        <div class="form-group">
            <label for="selfie_image" class="form-label">Selfie Photo *</label>
            <input 
                id="selfie_image" 
                class="form-input" 
                type="file" 
                name="selfie_image" 
                accept="image/jpeg,image/png,image/jpg"
                required 
            />
            <small style="color: #6b7280; font-size: 12px; margin-top: 4px; display: block;">Max size: 10MB (JPEG, PNG, JPG)</small>
            @error('selfie_image')
                <div class="error-message">{{ $message }}</div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="form-group-large">
            <button 
                type="submit" 
                id="submitButton"
                class="btn-primary"
            >
                <span id="buttonText">Complete Profile</span>
                <svg id="loadingSpinner" class="loading-spinner" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
            </button>
        </div>
    </form>

    <!-- Additional Links -->
    <div class="additional-links" style="margin-top: 20px;">
        <div class="link-section">
            <p class="link-text">
                <a href="{{ route('dashboard') }}" class="create-account-link">
                    Skip for now
                </a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('completeProfileForm').addEventListener('submit', function(e) {
        const button = document.getElementById('submitButton');
        const buttonText = document.getElementById('buttonText');
        const spinner = document.getElementById('loadingSpinner');
        
        button.disabled = true;
        buttonText.textContent = 'Submitting...';
        spinner.classList.add('show');
    });
</script>
@endpush
@endsection

