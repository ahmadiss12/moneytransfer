<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecureFileController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\AgentController;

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

// User routes - Dashboard accessible without profile completion or approval
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/dashboard', [App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');
});

// User action routes - require profile completion AND admin approval
Route::middleware(['auth', 'role:user', 'profile.completed', 'check.admin.approval'])->group(function () {
    // Transfer routes
    Route::post('/transfers/wallet-to-wallet', [App\Http\Controllers\User\UserTransferController::class, 'walletToWallet'])->name('transfers.wallet-to-wallet');
    Route::post('/transfers/cash-out', [App\Http\Controllers\User\UserTransferController::class, 'cashOut'])->name('transfers.cash-out');
    Route::get('/transfers/balance', [App\Http\Controllers\User\UserTransferController::class, 'getBalance'])->name('transfers.balance');
    Route::get('/lookup-user-by-phone', [App\Http\Controllers\User\UserTransferController::class, 'lookupUserByPhone'])->name('lookup.user-by-phone');

    // Beneficiaries
    Route::resource('beneficiaries', App\Http\Controllers\User\BeneficiaryController::class)->except(['show']);

    // Transactions (user history)
    Route::get('/transactions', [App\Http\Controllers\User\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/export/excel', [App\Http\Controllers\User\TransactionController::class, 'exportExcel'])->name('transactions.exportExcel');
    Route::get('/transactions/{encryptedId}', [App\Http\Controllers\User\TransactionController::class, 'show'])->name('transactions.show');

    // Exchange
    Route::get('/exchange', [App\Http\Controllers\User\ExchangeController::class, 'index'])->name('exchange.index');
    Route::get('/exchange/rate', [App\Http\Controllers\User\ExchangeController::class, 'getRate'])->name('exchange.rate');
    Route::post('/exchange', [App\Http\Controllers\User\ExchangeController::class, 'convert'])->name('exchange.convert');
});

// Agent routes - only accessible by agents
// Dashboard accessible even without profile completion (middleware allows it)
Route::middleware(['auth', 'role:agent', 'profile.completed'])->group(function () {
    Route::get('/agent/dashboard', [App\Http\Controllers\Agent\AgentDashboardController::class, 'index'])->name('agent.dashboard');
    Route::get('/agent-dashboard', [App\Http\Controllers\Agent\AgentDashboardController::class, 'index']);
});

// Admin routes - only accessible by admins
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin-dashboard', [App\Http\Controllers\Admin\AdminDashboardController::class, 'index']);
    
    // Pending approvals
    Route::get('/pending', [App\Http\Controllers\Admin\AdminPendingController::class, 'index'])->name('pending.index');
    Route::get('/pending/{id}', [App\Http\Controllers\Admin\AdminPendingController::class, 'show'])->name('pending.show');
    Route::post('/pending/{id}/approve', [App\Http\Controllers\Admin\AdminPendingController::class, 'approve'])->name('pending.approve');
    Route::post('/pending/{id}/reject', [App\Http\Controllers\Admin\AdminPendingController::class, 'reject'])->name('pending.reject');
    
    // Users management
    Route::get('/users', [App\Http\Controllers\Admin\AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{encryptedId}', [App\Http\Controllers\Admin\AdminUserController::class, 'show'])->name('users.show');
    Route::delete('/users/{id}', [App\Http\Controllers\Admin\AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/activate', [App\Http\Controllers\Admin\AdminUserController::class, 'activate'])->name('users.activate');
    Route::post('/users/{id}/deactivate', [App\Http\Controllers\Admin\AdminUserController::class, 'deactivate'])->name('users.deactivate');
    
    // Agents management
    Route::get('/agents', [App\Http\Controllers\Admin\AdminAgentController::class, 'index'])->name('agents.index');
    Route::get('/agents/{id}', [App\Http\Controllers\Admin\AdminAgentController::class, 'show'])->name('agents.show');
    Route::delete('/agents/{id}', [App\Http\Controllers\Admin\AdminAgentController::class, 'destroy'])->name('agents.destroy');
    Route::post('/agents/{id}/activate', [App\Http\Controllers\Admin\AdminAgentController::class, 'activate'])->name('agents.activate');
    Route::post('/agents/{id}/deactivate', [App\Http\Controllers\Admin\AdminAgentController::class, 'deactivate'])->name('agents.deactivate');
    
    // Transfers management
    Route::get('/transfers', [App\Http\Controllers\Admin\AdminTransferController::class, 'index'])->name('transfers.index');
    Route::get('/transfers/{encryptedId}', [App\Http\Controllers\Admin\AdminTransferController::class, 'show'])->name('transfers.show');
    
    // Revenue
    Route::get('/revenue', [App\Http\Controllers\Admin\AdminRevenueController::class, 'index'])->name('revenue.index');
    
    // Reports
    Route::get('/reports', [App\Http\Controllers\Admin\AdminReportsController::class, 'index'])->name('reports.index');
    
    // Profile
    Route::get('/profile', [App\Http\Controllers\Admin\AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('profile.update');
    
    // Chat/Notifications
    Route::get('/notifications', [App\Http\Controllers\Admin\AdminChatController::class, 'notifications'])->name('chat.notifications');
    Route::get('/chat/{encryptedAgentId}', [App\Http\Controllers\Admin\AdminChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{encryptedAgentId}/reply', [App\Http\Controllers\Admin\AdminChatController::class, 'reply'])->name('chat.reply');
    
    // Chat API endpoints for polling
    Route::get('/api/chat/{encryptedAgentId}/messages', [App\Http\Controllers\Admin\AdminChatController::class, 'getMessages'])->name('chat.api.messages');
    Route::get('/api/chat/unread-count', [App\Http\Controllers\Admin\AdminChatController::class, 'getUnreadCount'])->name('chat.api.unread-count');
    Route::get('/api/chat/notifications-list', [App\Http\Controllers\Admin\AdminChatController::class, 'getNotificationsList'])->name('chat.api.notifications-list');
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
    
    // API endpoint to encrypt IDs for JavaScript clients (requires authentication)
    Route::get('/api/encrypt-id/{id}', [\App\Http\Controllers\Api\EncryptIdController::class, 'encrypt'])
        ->middleware('auth')
        ->name('api.encrypt-id');
    
    // Notification routes
    Route::post('/notifications/{id}/read', function ($id) {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        
        // Return encrypted transfer ID if available
        $transferId = $notification->data['transfer_id'] ?? null;
        $encryptedId = null;
        if ($transferId) {
            try {
                $encryptedId = encryptId($transferId);
            } catch (\Exception $e) {
                // Ignore encryption errors
            }
        }
        
        return response()->json([
            'success' => true,
            'encrypted_id' => $encryptedId
        ]);
    })->name('notifications.read');
    
    Route::post('/notifications/mark-all-read', function () {
        Auth::user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    })->name('notifications.mark-all-read');
});

// Support/Contact routes - accessible by everyone
Route::get('/support', [SupportController::class, 'showForm'])->name('support.form');
Route::post('/support', [SupportController::class, 'submitForm'])->name('support.submit');

// Chatbot route - accessible by everyone (guests and authenticated users)
Route::post('/chatbot/message', [ChatbotController::class, 'sendMessage'])->name('chatbot.message');

// Agent map and geo routes - accessible by everyone (guests and authenticated users)
Route::get('/agents/map', [AgentController::class, 'map']) ->name('agents.map'); // returns blade view with Google Maps
Route::get('/agents/geo', [AgentController::class, 'geo'])->name('agents.geo'); // returns JSON of agents with lat/lng
require __DIR__.'/auth.php';
require __DIR__.'/agent.php';
