<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Registration
    Route::get('register', [RegistrationController::class, 'showStep1'])->name('register');
    Route::post('register', [RegistrationController::class, 'storeStep1'])->name('register.store');

    // WhatsApp Verification
    Route::get('verify-whatsapp', [\App\Http\Controllers\Auth\WhatsAppVerificationController::class, 'show'])
        ->name('verify.whatsapp');
    Route::post('verify-whatsapp', [\App\Http\Controllers\Auth\WhatsAppVerificationController::class, 'verify'])
        ->name('verify.whatsapp.store');
    Route::post('verify-whatsapp/resend', [\App\Http\Controllers\Auth\WhatsAppVerificationController::class, 'resend'])
        ->name('verify.whatsapp.resend');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1');

    // GitHub OAuth routes
    Route::get('auth/github', [\App\Http\Controllers\Auth\GithubController::class, 'redirect'])
        ->name('github.login');

    Route::get('auth/github/callback', [\App\Http\Controllers\Auth\GithubController::class, 'callback'])
        ->name('github.callback');

    Route::get('auth/google', [\App\Http\Controllers\Auth\GoogleController::class, 'redirect'])
        ->name('google.login');

    Route::get('auth/google/callback', [\App\Http\Controllers\Auth\GoogleController::class, 'callback'])
        ->name('google.callback');

    // Pending Approval Page (accessible to guests and authenticated users)
    Route::get('pending-approval', function () {
        return view('auth.pending-approval');
    })->name('pending.approval');

    // Forgot Password Flow (New - 6-digit code)
    Route::get('forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
        ->name('password.request');

    Route::post('forgot-password/send-code', [ForgotPasswordController::class, 'sendResetCode'])
        ->name('password.send-code');

    Route::get('forgot-password/verify', [ForgotPasswordController::class, 'showVerifyForm'])
        ->name('password.verify');

    Route::post('forgot-password/verify-code', [ForgotPasswordController::class, 'verifyCode'])
        ->name('password.verify-code');

    Route::get('forgot-password/new-password', [ForgotPasswordController::class, 'showNewPasswordForm'])
        ->name('password.new');

    Route::post('forgot-password/update', [ForgotPasswordController::class, 'updatePassword'])
        ->name('password.reset-update');
});

Route::middleware('auth')->group(function () {
    // Complete Profile / Application Form (accessible even if profile not completed)
    Route::get('complete-profile', [\App\Http\Controllers\Auth\CompleteProfileController::class, 'show'])
        ->name('complete-profile');
    Route::post('complete-profile', [\App\Http\Controllers\Auth\CompleteProfileController::class, 'store'])
        ->name('complete-profile.store');
    
    // Application form routes (aliases for complete-profile)
    Route::get('application', [\App\Http\Controllers\Auth\CompleteProfileController::class, 'show'])
        ->name('application.form');
    Route::post('application', [\App\Http\Controllers\Auth\CompleteProfileController::class, 'store'])
        ->name('application.submit');
    
    // Account blocked page
    Route::get('account-blocked', function () {
        return view('auth.account-blocked');
    })->name('account.blocked');
    
    // Inactive account page
    Route::get('inactive-account', function () {
        return view('auth.inactive-account');
    })->name('inactive.account');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
