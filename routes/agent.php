<?php

use App\Http\Controllers\Agent\AgentDashboardController;
use App\Http\Controllers\Agent\AgentTransactionController;
use App\Http\Controllers\Agent\AgentProfileController;
use App\Http\Controllers\Agent\AgentCommissionController;
use App\Http\Controllers\Agent\AgentStoreSettingsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agent\AgentController;

// Agent dashboard home - accessible even without profile completion
Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [AgentDashboardController::class, 'index'])->name('dashboard');
});

// All agent action routes require authentication, agent role, and profile completion
Route::middleware(['auth', 'role:agent', 'profile.completed'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/history', [AgentDashboardController::class, 'history'])->name('history');
    
    // Transactions
    Route::get('/transactions', [AgentTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [AgentTransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [AgentTransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/search-pending', [AgentTransactionController::class, 'searchPending'])->name('transactions.search-pending');
    Route::get('/transactions/{encryptedTransferId}', [AgentTransactionController::class, 'show'])->name('transactions.show');
    Route::get('/search-user', [AgentTransactionController::class, 'searchUser'])->name('transactions.search-user');
    Route::get('/search-receiver', [AgentTransactionController::class, 'searchReceiver'])->name('transactions.search-receiver');
    Route::get('/search-pending-ajax', [AgentTransactionController::class, 'searchPendingTransfers'])->name('transactions.search-pending-ajax');
    Route::post('/transactions/{encryptedTransferId}/complete', [AgentTransactionController::class, 'complete'])->name('transactions.complete');
    Route::post('/transactions/{encryptedTransferId}/cancel', [AgentTransactionController::class, 'cancel'])->name('transactions.cancel');

    // Profile
    Route::get('/profile', [AgentProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AgentProfileController::class, 'update'])->name('profile.update');
    Route::post('/currency', [AgentProfileController::class, 'updateCurrency'])->name('currency.update');
    Route::post('/exchange', [AgentDashboardController::class, 'exchangeCurrency'])->name('exchange');
    
    // Commissions
    Route::get('/commissions', [AgentCommissionController::class, 'index'])->name('commissions.index');
    Route::get('/commissions/{encryptedCommissionId}', [AgentCommissionController::class, 'show'])->name('commissions.show');
    
    // Store Settings
    Route::get('/store-settings', [AgentStoreSettingsController::class, 'edit'])->name('store-settings.edit');
    Route::patch('/store-settings', [AgentStoreSettingsController::class, 'update'])->name('store-settings.update');
    
    // Chat
    Route::get('/chat', [App\Http\Controllers\Agent\AgentChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [App\Http\Controllers\Agent\AgentChatController::class, 'store'])->name('chat.store');
    
    // Chat API endpoints for polling
    Route::get('/api/chat/messages', [App\Http\Controllers\Agent\AgentChatController::class, 'getMessages'])->name('chat.api.messages');
});
 
// Public agent map endpoints (no 'agent' prefix/middleware)


