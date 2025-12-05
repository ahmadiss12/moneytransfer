<?php

namespace App\Http\Controllers\Agent;

use App\Events\CashoutStatusUpdated;
use App\Http\Controllers\Controller;
use App\Models\Transfer;
use App\Models\AgentCommission;
use App\Models\Beneficiary;
use App\Models\ExchangeRate;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class AgentTransactionController extends Controller
{
    use AuthorizesRequests;

    /**
     * Show the form for creating a new transaction
     */
    public function create()
    {
        $user = Auth::user();
        $agent = $user->agent;
        
        if (!$agent) {
            return redirect()->route('agent.dashboard')
                ->with('error', 'Agent profile not found.');
        }
        
        // Get available currencies (you can customize this)
        $currencies = ['USD', 'EUR', 'GBP', 'JPY', 'CAD', 'AUD'];
        
        return view('agent.transactions.create', compact('currencies'));
    }
    
    /**
     * Search for a user by phone number (AJAX endpoint) - for sender
     */
    public function searchUser(Request $request)
    {
        $phone = $request->get('phone');

       $phone = $request->get('phone');

        if (!$phone) {
            return response()->json(['found' => false, 'hasAccount' => false, 'message' => 'Please enter a phone number']);
        }

        $phone = preg_replace('/[^0-9+]/', '', $phone);

        $query = User::where('phone', $phone)
            ->whereIn('role', ['user', 'agent']);

        if (Schema::hasColumn('users', 'is_active')) {
            $query->where('is_active', true);
        } elseif (Schema::hasColumn('users', 'active')) {
            $query->where('active', true);
        } elseif (Schema::hasColumn('users', 'status')) {
            $query->where('status', 'active');
        }

        $user = $query->first();

        if (!$user) {
            return response()->json([
                'found' => false,
                'hasAccount' => false,
                'message' => 'No account found with this phone number. You can proceed with phone number and ID verification.'
            ]);
        }

        if ($user->id === \Auth::id()) {
            return response()->json([
                'found' => false,
                'hasAccount' => false,
                'message' => 'You cannot create a transaction for yourself.'
            ]);
        }

        return response()->json([
            'found' => true,
            'hasAccount' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'phone' => $user->phone,
            ],
            'message' => 'User found: ' . $user->name . ' (' . ucfirst($user->role) . ')'
        ]);
    }
    
    /**
     * Search for receiver by phone number (AJAX endpoint)
     */
    public function searchReceiver(Request $request)
    {
        $phone = $request->get('phone');

        if (!$phone) {
            return response()->json(['found' => false, 'hasAccount' => false, 'message' => 'Please enter a phone number']);
        }

        $phone = preg_replace('/[^0-9+]/', '', $phone);

        $query = User::where('phone', $phone)
            ->whereIn('role', ['user', 'agent']);

        if (Schema::hasColumn('users', 'is_active')) {
            $query->where('is_active', true);
        } elseif (Schema::hasColumn('users', 'active')) {
            $query->where('active', true);
        } elseif (Schema::hasColumn('users', 'status')) {
            $query->where('status', 'active');
        }

        $user = $query->first();

        if (!$user) {
            return response()->json([
                'found' => false,
                'hasAccount' => false,
                'message' => 'No account found with this phone number. You can proceed with phone number and ID verification.'
            ]);
        }

        return response()->json([
            'found' => true,
            'hasAccount' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'phone' => $user->phone,
            ],
            'message' => 'User found: ' . $user->name . ' (' . ucfirst($user->role) . ')'
        ]);
    }
    
    /**
     * Show page to search for pending transfers by receiver phone
     */
    public function searchPending()
    {
        $user = Auth::user();
        $agent = $user->agent;
        
        if (!$agent) {
            return redirect()->route('agent.dashboard')
                ->with('error', 'Agent profile not found.');
        }
        
        return view('agent.transactions.search-pending');
    }
    
    /**
     * Search for pending transfers by receiver phone number (AJAX endpoint)
     */
    public function searchPendingTransfers(Request $request)
    {
        try {
            $phone = $request->get('phone');
            
            if (!$phone) {
                return response()->json([
                    'found' => false, 
                    'transfers' => [], 
                    'message' => 'Please enter a phone number'
                ], 200);
            }
            
            // Clean phone number - remove all non-numeric characters except +
            $phone = preg_replace('/[^0-9+]/', '', $phone);
            
            if (strlen($phone) < 7) {
                return response()->json([
                    'found' => false,
                    'transfers' => [],
                    'message' => 'Please enter a valid phone number (at least 7 digits)'
                ], 200);
            }
            
            // Also create a version without + for matching
            $phoneWithoutPlus = ltrim($phone, '+');
            $phoneWithPlus = '+' . $phoneWithoutPlus;
            
            // Search for pending transfers by receiver phone (search across all agents)
            // This allows any agent to find and complete pending transfers
            $transfers = Transfer::where('status', 'pending')
                ->where(function($query) use ($phone, $phoneWithoutPlus, $phoneWithPlus) {
                    // Match exact phone number in receiver_phone field
                    $query->where(function($q) use ($phone, $phoneWithoutPlus, $phoneWithPlus) {
                        $q->where('receiver_phone', $phone)
                          ->orWhere('receiver_phone', $phoneWithoutPlus)
                          ->orWhere('receiver_phone', $phoneWithPlus);
                    })
                    // Match with receiver user
                    ->orWhereHas('receiver', function($q) use ($phone, $phoneWithoutPlus, $phoneWithPlus) {
                        $q->where('phone', $phone)
                          ->orWhere('phone', $phoneWithoutPlus)
                          ->orWhere('phone', $phoneWithPlus);
                    })
                    // Match with beneficiary
                    ->orWhereHas('beneficiary', function($q) use ($phone, $phoneWithoutPlus, $phoneWithPlus) {
                        $q->where('phone', $phone)
                          ->orWhere('phone', $phoneWithoutPlus)
                          ->orWhere('phone', $phoneWithPlus);
                    });
                })
                ->with(['sender', 'receiver', 'beneficiary', 'agent'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            if ($transfers->isEmpty()) {
                return response()->json([
                    'found' => false,
                    'transfers' => [],
                    'message' => 'No pending transfers found for this phone number.'
                ], 200);
            }
            
            return response()->json([
                'found' => true,
                'transfers' => $transfers->map(function($transfer) {
                    return [
                        'id' => $transfer->id,
                        'tracking_number' => $transfer->tracking_number ?? 'N/A',
                        'receive_amount' => number_format($transfer->receive_amount ?? 0, 2),
                        'destination_currency' => $transfer->destination_currency ?? '',
                        'status' => $transfer->status ?? 'pending',
                        'created_at' => $transfer->created_at ? $transfer->created_at->format('Y-m-d H:i:s') : 'N/A',
                        'sender_name' => $transfer->sender ? $transfer->sender->name : ($transfer->sender_name ?? 'N/A'),
                        'receiver_name' => $transfer->receiver ? $transfer->receiver->name : ($transfer->receiver_name ?? 'N/A'),
                    ];
                })->toArray(),
                'message' => 'Found ' . $transfers->count() . ' pending transfer(s).'
            ], 200);
            
        } catch (\Exception $e) {
            Log::error('Error in searchPendingTransfers: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'found' => false,
                'transfers' => [],
                'message' => 'An error occurred while searching. Please try again.'
            ], 500);
        }
    }
    
    /**
     * Store a newly created transaction
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Authorization check: Ensure user is authenticated and is an agent
        if (!$user || !$user->isAgent()) {
            abort(403, 'Unauthorized. Only agents can create transactions.');
        }
        
        $agent = $user->agent;
        
        if (!$agent) {
            return redirect()->route('agent.transactions.index')
                ->with('error', 'Agent profile not found.');
        }
        
        $validated = $request->validate([
            // Sender information - phone number (required)
            'sender_phone' => ['required', 'string', 'max:20'],
            'sender_has_account' => ['nullable', 'string', 'in:0,1'],
            'sender_id' => ['nullable', 'exists:users,id'],
            'sender_name' => ['required_without:sender_id', 'nullable', 'string', 'max:255'],
            
            // ID documents (required for all senders)
            'sender_id_front' => ['required', 'file', 'mimes:jpeg,jpg,png,pdf', 'max:5120'],
            'sender_id_back' => ['required', 'file', 'mimes:jpeg,jpg,png,pdf', 'max:5120'],
            
            // Receiver/Beneficiary information - phone verification
            'receiver_phone' => ['required', 'string', 'max:20'],
            'receiver_has_account' => ['nullable', 'string', 'in:0,1'],
            'receiver_id' => ['nullable', 'exists:users,id'],
            'receiver_name' => ['required_without:receiver_id', 'nullable', 'string', 'max:255'],
            
            // Beneficiary information (legacy fields, kept for compatibility)
            'beneficiary_first_name' => ['required', 'string', 'max:100'],
            'beneficiary_last_name' => ['required', 'string', 'max:100'],
            'beneficiary_email' => ['nullable', 'email', 'max:255'],
            'beneficiary_phone' => ['nullable', 'string', 'max:20'],
            'beneficiary_country' => ['required', 'string', 'max:100'],
            
            // Transfer details - currency always USD, payment method always e_wallet
            'source_currency' => ['nullable', 'string', 'size:3'],
            'destination_currency' => ['nullable', 'string', 'size:3'],
            'send_amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['nullable', 'in:bank_transfer,credit_card,debit_card,e_wallet'],
            'payout_method' => ['required', 'in:bank_deposit,cash_pickup,mobile_wallet'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        
        try {
            DB::beginTransaction();
            
            // Get user's preferred currency (default to USD)
            $preferredCurrency = $user->preferred_currency ?? 'USD';
            
            // Always set currency to user's preferred currency and payment method to e_wallet
            $validated['source_currency'] = $preferredCurrency;
            $validated['destination_currency'] = $preferredCurrency;
            $validated['payment_method'] = 'e_wallet';
            
            // Check if receiver has account
            $receiverHasAccount = filter_var($validated['receiver_has_account'] ?? false, FILTER_VALIDATE_BOOLEAN);
            
            // Set payout method based on receiver account status
            if ($receiverHasAccount) {
                $validated['payout_method'] = 'mobile_wallet';
            } else {
                $validated['payout_method'] = 'cash_pickup';
            }
            
            // Clean phone number
            $phone = preg_replace('/[^0-9+]/', '', $validated['sender_phone']);
            
            // Check if sender has account
            $sender = null;
            $senderId = null;
            $senderName = null;
            $senderIdFront = null;
            $senderIdBack = null;
            
            $hasAccount = filter_var($validated['sender_has_account'] ?? false, FILTER_VALIDATE_BOOLEAN);
            
            // Handle ID document uploads (required for all senders)
            if ($request->hasFile('sender_id_front')) {
                $senderIdFront = $request->file('sender_id_front')->store('sender-ids', 'public');
            }
            
            if ($request->hasFile('sender_id_back')) {
                $senderIdBack = $request->file('sender_id_back')->store('sender-ids', 'public');
            }
            
            if ($hasAccount && isset($validated['sender_id']) && $validated['sender_id']) {
                // Sender has account - get user
                $sender = User::where('id', $validated['sender_id'])
                    ->where('phone', $phone)
                    ->whereIn('role', ['user', 'agent'])
                    ->where('is_active', true)
                    ->first();
                
                if (!$sender) {
                    DB::rollBack();
                    return back()->withInput()
                        ->withErrors(['sender_phone' => 'User not found with this phone number.']);
                }
                
                // Prevent agent from creating transaction for themselves
                if ($sender->id === Auth::id()) {
                    DB::rollBack();
                    return back()->withInput()
                        ->withErrors(['sender_phone' => 'You cannot create a transaction for yourself.']);
                }
                
                $senderId = $sender->id;
            } else {
                // Sender doesn't have account - use provided name
                $senderName = $validated['sender_name'];
            }
            
            // Handle receiver verification
            $receiverPhone = preg_replace('/[^0-9+]/', '', $validated['receiver_phone']);
            $receiver = null;
            $receiverId = null;
            $receiverName = null;
            $receiverHasAccount = filter_var($validated['receiver_has_account'] ?? false, FILTER_VALIDATE_BOOLEAN);
            
            if ($receiverHasAccount && isset($validated['receiver_id']) && $validated['receiver_id']) {
                // Receiver has account - get user
                $receiver = User::where('id', $validated['receiver_id'])
                    ->where('phone', $receiverPhone)
                    ->whereIn('role', ['user', 'agent'])
                    ->where('is_active', true)
                    ->first();
                
                if (!$receiver) {
                    DB::rollBack();
                    return back()->withInput()
                        ->withErrors(['receiver_phone' => 'Receiver user not found with this phone number.']);
                }
                
                $receiverId = $receiver->id;
            } else {
                // Receiver doesn't have account - use provided name
                $receiverName = $validated['receiver_name'];
            }
            
            // Get or create beneficiary (using receiver info)
            $beneficiaryUserId = $receiverId;
            $beneficiaryFirstName = $receiver ? $receiver->name : ($validated['receiver_name'] ?? $validated['beneficiary_first_name']);
            $beneficiaryLastName = $receiver ? '' : ($validated['beneficiary_last_name'] ?? '');
            
            $beneficiary = Beneficiary::firstOrCreate(
                [
                    'user_id' => $beneficiaryUserId,
                    'first_name' => $beneficiaryFirstName,
                    'last_name' => $beneficiaryLastName ?: 'N/A',
                    'country' => $validated['beneficiary_country'],
                ],
                [
                    'user_id' => $beneficiaryUserId,
                    'first_name' => $beneficiaryFirstName,
                    'last_name' => $beneficiaryLastName ?: 'N/A',
                    'email' => $validated['beneficiary_email'] ?? null,
                    'phone' => $receiverPhone,
                    'country' => $validated['beneficiary_country'],
                    'payout_method' => $validated['payout_method'],
                    'is_active' => true,
                ]
            );
            
            // Get exchange rate
            $exchangeRate = ExchangeRate::getRate(
                $validated['source_currency'],
                $validated['destination_currency']
            );
            
            if (!$exchangeRate) {
                // Default rate if not found (1:1 with 2% fee)
                $rate = 1.0;
                $feePercentage = 2.0;
            } else {
                $rate = $exchangeRate->rate;
                $feePercentage = $exchangeRate->fee_percentage;
            }
            
            // Calculate amounts
            $sendAmount = $validated['send_amount'];
            $feeAmount = ($sendAmount * $feePercentage) / 100;
            $receiveAmount = ($sendAmount - $feeAmount) * $rate;
            
            // If receiver doesn't have account, skip balance check and deduction
            // Transaction will be saved as pending and can be completed later
            if ($receiverId) {
                // Receiver has account - check balance and deduct using preferred currency
                if (!$user->hasSufficientBalance($sendAmount, $preferredCurrency)) {
                    DB::rollBack();
                    $currentBalance = $user->getBalance($preferredCurrency);
                    $currencySymbol = $preferredCurrency === 'LBP' ? 'LBP' : '$';
                    $balanceFormat = $preferredCurrency === 'LBP' ? number_format($currentBalance, 0) : number_format($currentBalance, 2);
                    return back()->withInput()
                        ->withErrors(['send_amount' => 'Insufficient balance. Your current balance is ' . $currencySymbol . $balanceFormat . '.']);
                }
                
                // Deduct balance from agent using preferred currency
                $user->deductBalance($sendAmount, $preferredCurrency);
            }
            // If receiver doesn't have account, no balance check/deduction - transaction is pending
            
            // Create transfer
            $transfer = Transfer::create([
                'sender_id' => $senderId,
                'sender_phone' => $phone,
                'sender_name' => $senderName ?? ($sender ? $sender->name : null),
                'sender_id_front' => $senderIdFront,
                'sender_id_back' => $senderIdBack,
                'receiver_id' => $receiverId,
                'receiver_phone' => $receiverPhone,
                'receiver_name' => $receiverName ?? ($receiver ? $receiver->name : null),
                'receiver_id_front' => null,
                'receiver_id_back' => null,
                'beneficiary_id' => $beneficiary->id,
                'agent_id' => $agent->id,
                'source_currency' => $validated['source_currency'],
                'destination_currency' => $validated['destination_currency'],
                'send_amount' => $sendAmount,
                'receive_amount' => $receiveAmount,
                'exchange_rate' => $rate,
                'fee_amount' => $feeAmount,
                'fee_percentage' => $feePercentage,
                'payment_method' => $validated['payment_method'],
                'payout_method' => $validated['payout_method'],
                'description' => $validated['description'] ?? null,
                'status' => 'pending',
            ]);
            
            // Log transaction creation
            AuditLog::log(
                'transaction_created',
                $transfer,
                null,
                [
                    'tracking_number' => $transfer->tracking_number,
                    'amount' => $sendAmount,
                    'currency' => $validated['source_currency'],
                    'receiver_has_account' => $receiverId ? 'Yes' : 'No',
                ],
                "Transaction created: {$transfer->tracking_number} - {$sendAmount} {$validated['source_currency']}"
            );
            
            DB::commit();
            
            // Encrypt transfer ID before redirecting
            $encryptedId = encryptId($transfer->id);
            return redirect()->route('agent.transactions.show', $encryptedId)
                ->with('success', 'Transaction created successfully! Tracking Number: ' . $transfer->tracking_number);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'Failed to create transaction: ' . $e->getMessage());
        }
    }
    
    /**
     * Display a listing of transactions for the agent
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Authorization check: Ensure user is authenticated and is an agent
        if (!$user || !$user->isAgent()) {
            abort(403, 'Unauthorized. Only agents can view transactions.');
        }
        
        $agent = $user->agent;
        
        if (!$agent) {
            return redirect()->route('agent.dashboard')
                ->with('error', 'Agent profile not found.');
        }
        
        $query = Transfer::where('agent_id', $agent->id)
            ->with(['sender', 'beneficiary', 'agent']);
        
        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Search by tracking number
        if ($request->has('search') && $request->search) {
            $query->where('tracking_number', 'like', '%' . $request->search . '%');
        }
        
        $transfers = $query->latest()->paginate(15);
        
        $stats = [
            'total' => Transfer::where('agent_id', $agent->id)->count(),
            'pending' => Transfer::where('agent_id', $agent->id)->where('status', 'pending')->count(),
            'completed' => Transfer::where('agent_id', $agent->id)->where('status', 'completed')->count(),
        ];
        
        return view('agent.transactions.index', compact('transfers', 'stats'));
    }
    
    /**
     * Display the specified transaction
     */
    public function show(Request $request, $encryptedTransferId)
    {
        // Decrypt the transfer ID from URL
        try {
            $transferId = decryptId($encryptedTransferId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // Log URL tampering attempt
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted transfer ID', [
                'user_id' => Auth::id(),
                'encrypted_value' => $encryptedTransferId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted transfer ID access attempt', [
                'encrypted_value' => $encryptedTransferId,
                'ip' => $request->ip(),
                'route' => $request->path(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $transfer = Transfer::findOrFail($transferId);
        $user = Auth::user();
        
        // Authorization check: Ensure agent can view this transfer
        try {
            $this->authorize('view', $transfer);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            // Log unauthorized access attempt
            Log::channel('custom')->warning('Unauthorized agent transaction access attempt', [
                'user_id' => $user->id,
                'transfer_id' => $transfer->id,
                'agent_id' => $transfer->agent_id,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized access to this transaction.');
        }
        
        $agent = $user->agent;
        
        $transfer->load(['sender', 'beneficiary', 'agent', 'reviews']);
        
        return view('agent.transactions.show', compact('transfer'));
    }
    
    /**
     * Complete a transaction (can be completed by any agent for pending transfers)
     */
    public function complete(Request $request, $encryptedTransferId)
    {
        // Decrypt the transfer ID from URL
        try {
            $transferId = decryptId($encryptedTransferId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted transfer ID in complete', [
                'user_id' => Auth::id(),
                'encrypted_value' => $encryptedTransferId,
                'ip' => $request->ip(),
                'route' => $request->path(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted transfer ID access attempt in complete', [
                'encrypted_value' => $encryptedTransferId,
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $transfer = Transfer::findOrFail($transferId);
        $user = Auth::user();
        
        // Authorization check: Ensure agent can complete this transfer
        try {
            $this->authorize('complete', $transfer);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            // Log unauthorized access attempt
            Log::channel('custom')->warning('Unauthorized transfer completion attempt', [
                'user_id' => $user->id,
                'transfer_id' => $transfer->id,
                'transfer_status' => $transfer->status,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. You cannot complete this transaction.');
        }
        
        $agent = $user->agent;
        
        if (!$agent) {
            abort(403, 'Agent profile not found.');
        }
        
        // Allow any agent to complete pending transfers (global system)
        // Only restrict if transfer is already completed or cancelled
        if (in_array($transfer->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'This transaction cannot be completed.');
        }
        
        // Allow completion of pending or processing transfers (processing is being phased out)
        if (!in_array($transfer->status, ['pending', 'processing'])) {
            return back()->with('error', 'Only pending transactions can be completed.');
        }
        
        DB::transaction(function () use ($transfer, $agent) {
            // Mark transfer as completed
            $transfer->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
            
            // Get transfer currency
            $transferCurrency = $transfer->source_currency ?? 'USD';
            
            // Convert transfer amount to USD for commission calculation
            $sendAmountUSD = $transfer->send_amount;
            if ($transferCurrency === 'LBP') {
                // Convert LBP to USD: 1 USD = 90,000 LBP
                $lbpToUsdRate = ExchangeRate::getRate('LBP', 'USD');
                if ($lbpToUsdRate) {
                    $sendAmountUSD = $transfer->send_amount * $lbpToUsdRate->rate;
                } else {
                    // Fallback: 1 LBP = 0.00001111 USD (1/90000)
                    $sendAmountUSD = $transfer->send_amount / 90000;
                }
            }
            
            // Calculate commission based on USD amount
            $commissionAmountUSD = ($sendAmountUSD * $agent->commission_rate) / 100;
            
            // Add commission to completing agent's balance (always in USD)
            $agent->user->addBalance($commissionAmountUSD, 'USD');
            
            // Create commission record - mark as 'paid' since it's already added to balance
            AgentCommission::create([
                'agent_id' => $agent->id,
                'transfer_id' => $transfer->id,
                'commission_amount' => $commissionAmountUSD,
                'commission_rate' => $agent->commission_rate,
                'status' => 'paid', // Mark as paid since balance is added immediately
            ]);
            
            // Update completing agent stats (in USD)
            $agent->increment('total_transactions');
            $agent->increment('total_commission_earned', $commissionAmountUSD);
            
            // Log transaction completion
            AuditLog::log(
                'transaction_completed',
                $transfer,
                ['status' => $transfer->status],
                [
                    'status' => 'completed',
                    'commission_amount' => $commissionAmountUSD,
                    'commission_rate' => $agent->commission_rate,
                ],
                "Transaction completed: {$transfer->tracking_number} - Commission: {$commissionAmountUSD} USD"
            );
            
            // Handle receiver payout and balance deductions
            if ($transfer->receiver_id) {
                // Receiver has account - add money to their balance (in transfer currency)
                // Note: send_amount was already deducted from creating agent during creation
                $receiver = User::find($transfer->receiver_id);
                if ($receiver) {
                    $receiver->addBalance($transfer->receive_amount, $transferCurrency);
                    
                    // Send notification to receiver that money has been received
                    try {
                        $senderName = $transfer->sender_name ?? optional($transfer->sender)->name ?? 'Sender';
                        $receiver->notify(new \App\Notifications\MoneyReceivedNotification(
                            $transfer->receive_amount,
                            $transferCurrency,
                            $transfer->id,
                            $senderName
                        ));
                    } catch (\Exception $e) {
                        // Log but don't fail the transaction
                        \Log::warning('Failed to send money received notification', [
                            'error' => $e->getMessage(),
                            'transfer_id' => $transfer->id,
                            'receiver_id' => $receiver->id
                        ]);
                    }
                }
            } else {
                // Receiver doesn't have account - handle balance for cash payout
                // When receiver doesn't have account, send_amount wasn't deducted during creation
                // So we need to deduct it from the creating agent now
                $creatingAgent = $transfer->agent;
                if ($creatingAgent && $creatingAgent->user) {
                    // Deduct send_amount from creating agent (they received the money from sender)
                    if (!$creatingAgent->user->hasSufficientBalance($transfer->send_amount, $transferCurrency)) {
                        throw new \Exception('Creating agent has insufficient balance. Required: ' . number_format($transfer->send_amount, 2) . ' ' . $transferCurrency);
                    }
                    $creatingAgent->user->deductBalance($transfer->send_amount, $transferCurrency);
                }
                
                // Deduct receive_amount from completing agent (they pay out cash to receiver)
                if (!$agent->user->hasSufficientBalance($transfer->receive_amount, $transferCurrency)) {
                    throw new \Exception('Insufficient balance to complete this transfer. Required: ' . number_format($transfer->receive_amount, 2) . ' ' . $transferCurrency . ' for cash payout.');
                }
                $agent->user->deductBalance($transfer->receive_amount, $transferCurrency);
            }
        });
        
        // Fire event for cash out status update
        if ($transfer->type === 'cash_out' && $transfer->sender_id) {
            $currency = $transfer->currency ?? $transfer->source_currency ?? 'USD';
            event(new CashoutStatusUpdated($transfer->sender_id, $transfer->id, 'completed', $transfer->amount, $currency));
        }
        
        return back()->with('success', 'Transaction completed successfully. Commission has been added to your account.');
    }
    
    /**
     * Cancel a transaction
     */
    public function cancel(Request $request, $encryptedTransferId)
    {
        // Decrypt the transfer ID from URL
        try {
            $transferId = decryptId($encryptedTransferId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            Log::channel('custom')->warning('URL Tampering Detected - Invalid encrypted transfer ID in cancel', [
                'user_id' => Auth::id(),
                'encrypted_value' => $encryptedTransferId,
                'ip' => $request->ip(),
                'route' => $request->path(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        } catch (\Exception $e) {
            Log::channel('custom')->warning('Suspicious encrypted transfer ID access attempt in cancel', [
                'encrypted_value' => $encryptedTransferId,
                'ip' => $request->ip(),
                'error' => $e->getMessage(),
            ]);
            abort(403, 'Invalid or tampered URL.');
        }

        $transfer = Transfer::findOrFail($transferId);
        $user = Auth::user();
        
        // Authorization check: Ensure agent can cancel this transfer
        try {
            $this->authorize('cancel', $transfer);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            // Log unauthorized access attempt
            Log::channel('custom')->warning('Unauthorized transfer cancellation attempt', [
                'user_id' => $user->id,
                'transfer_id' => $transfer->id,
                'agent_id' => $transfer->agent_id,
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);
            abort(403, 'Unauthorized. You cannot cancel this transaction.');
        }
        
        $agent = $user->agent;
        
        if (in_array($transfer->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'This transaction cannot be cancelled.');
        }
        
        DB::transaction(function () use ($transfer, $user) {
            // Get transfer currency
            $transferCurrency = $transfer->source_currency ?? 'USD';
            
            // Refund the balance to the agent (in transfer currency)
            $user->addBalance($transfer->send_amount, $transferCurrency);
            
            // Log transaction cancellation
            AuditLog::log(
                'transaction_cancelled',
                $transfer,
                ['status' => $transfer->status],
                [
                    'status' => 'cancelled',
                    'refunded_amount' => $transfer->send_amount,
                    'refunded_currency' => $transferCurrency,
                ],
                "Transaction cancelled: {$transfer->tracking_number} - Refunded: {$transfer->send_amount} {$transferCurrency}"
            );
            
            // Mark transfer as cancelled
            $transfer->update([
                'status' => 'cancelled',
            ]);
        });
        
        return back()->with('success', 'Transaction has been cancelled and your balance has been refunded.');
    }
}

