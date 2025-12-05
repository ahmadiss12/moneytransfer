<?php

namespace App\Http\Controllers\User;

use App\Events\MoneyReceived;
use App\Events\MoneySent;
use App\Http\Controllers\Controller;
use App\Http\Requests\WalletToWalletTransferRequest;
use App\Http\Requests\CashOutTransferRequest;
use App\Models\Transfer;
use App\Models\User;
use App\Services\TransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserTransferController extends Controller
{
    protected $transferService;

    public function __construct(TransferService $transferService)
    {
        $this->transferService = $transferService;
    }

    /**
     * Handle wallet-to-wallet transfer
     */
    public function walletToWallet(WalletToWalletTransferRequest $request)
    {
        Log::info('=== WALLET TO WALLET TRANSFER START ===');
        Log::info('Request data:', $request->all());
        
        try {
            $user = auth()->user();
            Log::info('Step 1: User authenticated', ['user_id' => $user->id]);
            
            if (!$user) {
                Log::error('Step 1 FAILED: User not authenticated');
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to make a transfer.'
                ], 401);
            }

            // Find receiver
            $receiver = User::where('phone', $request->receiver_phone)->first();
            Log::info('Step 2: Receiver lookup', ['receiver_phone' => $request->receiver_phone, 'receiver_found' => $receiver ? 'yes' : 'no']);

            if (!$receiver) {
                Log::error('Step 2 FAILED: Receiver not found');
                return response()->json([
                    'success' => false,
                    'message' => 'No account exists for this phone number.'
                ], 404);
            }

            // Prevent sending to yourself
            if ($user->id === $receiver->id) {
                Log::error('Step 2.5 FAILED: Cannot send to yourself');
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot send money to yourself.'
                ], 400);
            }

            // Check balance
            $balance = $request->currency === 'LBP' ? $user->balance_lbp : $user->balance;
            Log::info('Step 3: Balance check', [
                'currency' => $request->currency,
                'balance' => $balance,
                'amount' => $request->amount,
                'sufficient' => $balance >= $request->amount ? 'yes' : 'no'
            ]);

            if ($balance < $request->amount) {
                Log::error('Step 3 FAILED: Insufficient balance');
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient balance. You have ' . number_format($balance, 2) . ' ' . $request->currency . ' but need ' . number_format($request->amount, 2) . ' ' . $request->currency . '.'
                ], 400);
            }

            // Process transfer in transaction
            DB::beginTransaction();
            Log::info('Step 4: Transaction started');
            
            try {
                // Deduct from sender
                Log::info('Step 5: Deducting from sender');
                if ($request->currency === 'LBP') {
                    $user->decrement('balance_lbp', $request->amount);
                } else {
                    $user->decrement('balance', $request->amount);
                }
                Log::info('Step 5 OK: Amount deducted');

                // Refresh sender to get balance after deduction
                $user->refresh();
                $senderBalanceAfter = $request->currency === 'LBP' ? $user->balance_lbp : $user->balance;
                Log::info('Step 6: Sender balance after deduction', ['balance_after' => $senderBalanceAfter]);

                // Add to receiver
                Log::info('Step 7: Adding to receiver');
                if ($request->currency === 'LBP') {
                    $receiver->increment('balance_lbp', $request->amount);
                } else {
                    $receiver->increment('balance', $request->amount);
                }
                Log::info('Step 7 OK: Amount added to receiver');

                // Refresh receiver to get balance after addition
                $receiver->refresh();
                $receiverBalanceAfter = $request->currency === 'LBP' ? $receiver->balance_lbp : $receiver->balance;
                Log::info('Step 7.5: Receiver balance after addition', ['balance_after' => $receiverBalanceAfter]);

                // Create ONE transfer record (not two!) - this represents the single transaction
                Log::info('Step 8: Creating transfer record');
                $transfer = Transfer::create([
                    'sender_id' => $user->id,
                    'receiver_id' => $receiver->id,
                    'sender_phone' => $user->phone,
                    'receiver_phone' => $receiver->phone,
                    'sender_name' => $user->name ?? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                    'receiver_name' => $receiver->name ?? trim(($receiver->first_name ?? '') . ' ' . ($receiver->last_name ?? '')),
                    'source_currency' => $request->currency,
                    'destination_currency' => $request->currency,
                    'send_amount' => $request->amount,
                    'receive_amount' => $request->amount,
                    'exchange_rate' => 1,
                    'fee_amount' => 0,
                    'fee_percentage' => 0,
                    'type' => 'wallet_to_wallet',
                    'currency' => $request->currency,
                    'amount' => $request->amount,
                    'note' => $request->note,
                    'balance_after' => $request->currency === 'USD' ? $senderBalanceAfter : null,
                    'balance_lbp_after' => $request->currency === 'LBP' ? $senderBalanceAfter : null,
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
                Log::info('Step 8 OK: Transfer record created', ['transfer_id' => $transfer->id]);
                
                // Send notification to receiver that money has been received
                try {
                    $senderName = $user->name ?? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: 'Sender';
                    $receiver->notify(new \App\Notifications\MoneyReceivedNotification(
                        $request->amount,
                        $request->currency,
                        $transfer->id,
                        $senderName
                    ));
                    Log::info('Step 8.5 OK: Money received notification sent to receiver');
                } catch (\Exception $e) {
                    // Log but don't fail the transaction
                    Log::warning('Step 8.5 WARNING: Failed to send money received notification', [
                        'error' => $e->getMessage(),
                        'transfer_id' => $transfer->id,
                        'receiver_id' => $receiver->id
                    ]);
                }

                DB::commit();
                Log::info('Step 9: Transaction committed successfully');

                // Fire events for live notifications (wrap in try-catch so they don't break the flow)
                try {
                    Log::info('Step 10: Firing events');
                    $receiverName = trim(($receiver->first_name ?? '') . ' ' . ($receiver->last_name ?? '')) ?: ($receiver->name ?? 'User');
                    $senderName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: ($user->name ?? 'User');
                    
                    // Refresh users to get latest balance
                    $user->refresh();
                    $receiver->refresh();
                    
                    event(new MoneySent(
                        $user->id, 
                        $receiver->id, 
                        $request->amount, 
                        $request->currency, 
                        $receiverName,
                        $transfer->fresh(),
                        $user->balance,
                        $user->balance_lbp
                    ));
                    event(new MoneyReceived(
                        $receiver->id, 
                        $user->id, 
                        $request->amount, 
                        $request->currency, 
                        $senderName,
                        $transfer->fresh(),
                        $receiver->balance,
                        $receiver->balance_lbp
                    ));
                    Log::info('Step 10 OK: Events fired');
                } catch (\Exception $e) {
                    // Log event error but don't fail the transfer
                    Log::warning('Step 10 WARNING: Event firing failed (non-critical)', [
                        'error' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine()
                    ]);
                }

                Log::info('=== WALLET TO WALLET TRANSFER SUCCESS ===');
                return response()->json([
                    'success' => true,
                    'message' => 'Transfer completed successfully.',
                    'transfer' => $transfer,
                    'new_balance' => $request->currency === 'LBP' ? $user->fresh()->balance_lbp : $user->fresh()->balance,
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('=== WALLET TO WALLET TRANSFER FAILED IN TRANSACTION ===', [
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Transfer failed: ' . $e->getMessage()
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('=== WALLET TO WALLET TRANSFER ERROR ===', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle cash-out transfer
     */
    public function cashOut(CashOutTransferRequest $request)
    {
        Log::info('=== CASH OUT TRANSFER START ===');
        Log::info('Request data:', $request->all());
        
        try {
            $user = auth()->user();
            Log::info('Step 1: User authenticated', ['user_id' => $user->id]);
            
            if (!$user) {
                Log::error('Step 1 FAILED: User not authenticated');
                return response()->json([
                    'success' => false,
                    'message' => 'You must be logged in to make a transfer.'
                ], 401);
            }

            // Determine receiver details based on receiver_type
            if ($request->receiver_type === 'me') {
                // Use authenticated user's details
                $receiverFirstName = $user->first_name ?? '';
                $receiverLastName = $user->last_name ?? '';
                $receiverPhone = $user->phone ?? '';
                Log::info('Step 2: Receiver type is "me"', [
                    'receiver_name' => trim($receiverFirstName . ' ' . $receiverLastName),
                    'receiver_phone' => $receiverPhone
                ]);
            } else {
                // Use provided details
                $receiverFirstName = $request->receiver_first_name;
                $receiverLastName = $request->receiver_last_name;
                $receiverPhone = $request->receiver_phone;
                Log::info('Step 2: Receiver type is "other"', [
                    'receiver_name' => trim($receiverFirstName . ' ' . $receiverLastName),
                    'receiver_phone' => $receiverPhone
                ]);
            }

            // Calculate fees (1% of amount)
            $fees = $request->amount * 0.01;
            $totalDeduction = $request->amount + $fees;
            Log::info('Step 3: Fee calculation', [
                'amount' => $request->amount,
                'fees' => $fees,
                'total_deduction' => $totalDeduction,
                'currency' => $request->currency
            ]);

            // Check balance (must cover amount + fees)
            $balance = $request->currency === 'LBP' ? $user->balance_lbp : $user->balance;
            Log::info('Step 4: Balance check', [
                'currency' => $request->currency,
                'balance' => $balance,
                'total_required' => $totalDeduction,
                'sufficient' => $balance >= $totalDeduction ? 'yes' : 'no'
            ]);

            if ($balance < $totalDeduction) {
                Log::error('Step 4 FAILED: Insufficient balance');
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient balance. You have ' . number_format($balance, 2) . ' ' . $request->currency . ' but need ' . number_format($totalDeduction, 2) . ' ' . $request->currency . ' (amount + fees).'
                ], 400);
            }

            // Process transfer in transaction
            DB::beginTransaction();
            Log::info('Step 5: Transaction started');
            
            try {
                // Deduct total (amount + fees) from user balance
                Log::info('Step 6: Deducting from sender');
                if ($request->currency === 'LBP') {
                    $user->decrement('balance_lbp', $totalDeduction);
                } else {
                    $user->decrement('balance', $totalDeduction);
                }
                Log::info('Step 6 OK: Amount deducted');

                // Refresh sender to get balance after deduction
                $user->refresh();
                $senderBalanceAfter = $request->currency === 'LBP' ? $user->balance_lbp : $user->balance;
                Log::info('Step 7: Sender balance after deduction', ['balance_after' => $senderBalanceAfter]);

                // Generate LTN code
                $ltnCode = Transfer::generateLTNCode();
                Log::info('Step 8: LTN code generated', ['ltn_code' => $ltnCode]);

                // Create transfer record (legacy + new fields)
                Log::info('Step 9: Creating transfer record');
                $transfer = Transfer::create([
                    'sender_id' => $user->id,
                    'sender_phone' => $user->phone,
                    'sender_name' => $user->name ?? trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')),
                    'source_currency' => $request->currency,
                    'destination_currency' => $request->currency,
                    'send_amount' => $request->amount,
                    'receive_amount' => $request->amount,
                    'exchange_rate' => 1,
                    'type' => 'cash_out',
                    'currency' => $request->currency,
                    'amount' => $request->amount,
                    'fee_amount' => $fees,
                    'fee_percentage' => 1.00,
                    'receiver_first_name' => $receiverFirstName,
                    'receiver_last_name' => $receiverLastName,
                    'receiver_phone' => $receiverPhone,
                    'note' => $request->note,
                    'ltn_code' => $ltnCode,
                    'expires_at' => now()->addDays(7),
                    'balance_after' => $request->currency === 'USD' ? $senderBalanceAfter : null,
                    'balance_lbp_after' => $request->currency === 'LBP' ? $senderBalanceAfter : null,
                    'status' => 'pending',
                ]);
                Log::info('Step 9 OK: Transfer record created', ['transfer_id' => $transfer->id]);

                DB::commit();
                Log::info('Step 10: Transaction committed successfully');

                // Fire event for live notification (wrap in try-catch so they don't break the flow)
                try {
                    Log::info('Step 11: Firing events');
                    $receiverName = trim($receiverFirstName . ' ' . $receiverLastName) ?: 'Cash Out';
                    
                    // Refresh user to get latest balance
                    $user->refresh();
                    
                    event(new MoneySent(
                        $user->id, 
                        null, 
                        $request->amount, 
                        $request->currency, 
                        $receiverName,
                        $transfer->fresh(),
                        $user->balance,
                        $user->balance_lbp
                    ));
                    Log::info('Step 11 OK: Events fired');
                } catch (\Exception $e) {
                    // Log event error but don't fail the transfer
                    Log::warning('Step 11 WARNING: Event firing failed (non-critical)', [
                        'error' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine()
                    ]);
                }

                Log::info('=== CASH OUT TRANSFER SUCCESS ===');
                return response()->json([
                    'success' => true,
                    'message' => 'Cash-out request created successfully.',
                    'ltn' => $ltnCode,
                    'ltn_code' => $ltnCode,
                    'transfer' => $transfer,
                    'new_balance' => $request->currency === 'LBP' ? $user->fresh()->balance_lbp : $user->fresh()->balance,
                ]);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('=== CASH OUT TRANSFER FAILED IN TRANSACTION ===', [
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'trace' => $e->getTraceAsString()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Transfer failed: ' . $e->getMessage()
                ], 500);
            }
        } catch (\Exception $e) {
            Log::error('=== CASH OUT TRANSFER ERROR ===', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user balance
     */
    public function getBalance()
    {
        $user = auth()->user();
        return response()->json([
            'usd_balance' => $user->balance,
            'lbp_balance' => $user->balance_lbp,
        ]);
    }

    /**
     * Lookup user by phone number
     */
    public function lookupUserByPhone(Request $request)
    {
        $phone = $request->query('phone');

        if (empty($phone)) {
            return response()->json([
                'found' => false,
                'message' => 'Phone number is required.'
            ], 400);
        }

        $user = User::where('phone', $phone)->first();

        if (!$user) {
            return response()->json([
                'found' => false,
                'message' => 'No user found for this phone number.'
            ]);
        }

        return response()->json([
            'found' => true,
            'first_name' => $user->first_name ?? '',
            'last_name' => $user->last_name ?? ''
        ]);
    }
}
