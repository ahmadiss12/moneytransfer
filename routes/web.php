<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecureFileController;
use App\Http\Controllers\SupportController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'user') {
            return redirect()->route('user.dashboard');
        } elseif ($user->role === 'agent') {
            return redirect()->route('agent.dashboard');
        } elseif ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
    }
    return redirect()->route('login');
});

// User routes - only accessible by users
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
});

// Legacy route for backward compatibility
Route::get('/admin-dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('admin.dashboard');

// Agent routes - only accessible by agents
Route::middleware(['auth', 'role:agent'])->group(function () {
    Route::get('/agent/dashboard', [App\Http\Controllers\Agent\AgentDashboardController::class, 'index'])->name('agent.dashboard');
    Route::get('/agent-dashboard', [App\Http\Controllers\Agent\AgentDashboardController::class, 'index']);
});

// Admin routes - only accessible by admins
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin-dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index']);
});

// Profile routes - accessible by all authenticated users
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Secure file preview route - accessible by all authenticated users (admins, agents, users)
    Route::get('/secure-file/{path}', [SecureFileController::class, 'show'])
        ->where('path', '.*')
        ->name('secure.file');
});

// Support/Contact routes - accessible by everyone
Route::get('/support', [SupportController::class, 'showForm'])->name('support.form');
Route::post('/support', [SupportController::class, 'submitForm'])->name('support.submit');

require __DIR__.'/auth.php';
require __DIR__.'/agent.php';
