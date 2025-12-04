<?php

namespace App\Console\Commands;

use App\Models\Transfer;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExpireCashOutTransfers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transfers:expire-cash-out';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire pending cash-out transfers and refund to sender';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting cash-out expiration check...');

        $expiredTransfers = Transfer::where('type', 'cash_out')
            ->where('status', 'pending')
            ->where('expires_at', '<', now())
            ->get();

        if ($expiredTransfers->isEmpty()) {
            $this->info('No expired cash-out transfers found.');
            return 0;
        }

        $this->info("Found {$expiredTransfers->count()} expired transfer(s).");

        $refunded = 0;
        $failed = 0;

        foreach ($expiredTransfers as $transfer) {
            try {
                DB::beginTransaction();

                $sender = User::find($transfer->sender_id);
                if (!$sender) {
                    $this->warn("Sender not found for transfer ID: {$transfer->id}");
                    DB::rollBack();
                    $failed++;
                    continue;
                }

                // Refund the amount to sender's wallet
                if ($transfer->currency === 'LBP') {
                    $sender->increment('balance_lbp', $transfer->amount);
                } else {
                    $sender->increment('balance', $transfer->amount);
                }

                // Update transfer status
                $transfer->update([
                    'status' => 'cancelled',
                    'reason' => 'Expired — auto refunded',
                ]);

                DB::commit();
                $refunded++;

                $this->info("Refunded transfer ID: {$transfer->id} - Amount: {$transfer->amount} {$transfer->currency}");
            } catch (\Exception $e) {
                DB::rollBack();
                $failed++;
                Log::error("Failed to refund transfer ID {$transfer->id}: " . $e->getMessage());
                $this->error("Failed to refund transfer ID: {$transfer->id}");
            }
        }

        $this->info("Completed: {$refunded} refunded, {$failed} failed.");

        return 0;
    }
}
