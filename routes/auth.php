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
    // Registration Step 1
    Route::get('register', [RegistrationController::class, 'showStep1'])->name('register');
    Route::post('register', [RegistrationController::class, 'storeStep1'])->name('register.store');

    // Verification Email Sent Page
    Route::get('verify-email/sent', function () {
        return view('auth.verify-email-sent');
    })->name('verify.email.sent');

    // Email Verification Link
    Route::get('verify-email/{token}', [RegistrationController::class, 'verifyEmail'])
        ->name('verify.email');

    // KYC Pages
    Route::get('register/kyc', [RegistrationController::class, 'showKyc'])->name('register.kyc');
    Route::post('register/kyc', [RegistrationController::class, 'storeKyc'])->name('register.kyc.store');

    // Pending Approval
    Route::get('pending-approval', fn() => view('auth.pending-approval'))
        ->name('pending.approval');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // GitHub OAuth routes
    Route::get('auth/github', [\App\Http\Controllers\Auth\GithubController::class, 'redirect'])
        ->name('github.login');

    Route::get('auth/github/callback', [\App\Http\Controllers\Auth\GithubController::class, 'callback'])
        ->name('github.callback');

    Route::get('auth/google', [\App\Http\Controllers\Auth\GoogleController::class, 'redirect'])
        ->name('google.login');

    Route::get('auth/google/callback', [\App\Http\Controllers\Auth\GoogleController::class, 'callback'])
        ->name('google.callback');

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


    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
