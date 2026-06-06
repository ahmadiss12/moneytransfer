<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Migrate account_balance from agents table to balance in users table
     */
    public function up(): void
    {
        // First, add the balance column to users table if it doesn't exist
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'balance')) {
                $table->decimal('balance', 15, 2)->default(0)->after('status');
            }
        });

        // Migrate account_balance data to user balance only if the column exists
        // For each agent, add their account_balance to their user's balance
        if (Schema::hasColumn('agents', 'account_balance') && DB::getDriverName() === 'mysql') {
            DB::statement('
                UPDATE users 
                INNER JOIN agents ON users.id = agents.user_id 
                SET users.balance = users.balance + COALESCE(agents.account_balance, 0)
                WHERE agents.account_balance > 0
            ');
        } elseif (Schema::hasColumn('agents', 'account_balance')) {
            DB::table('agents')
                ->where('account_balance', '>', 0)
                ->orderBy('id')
                ->get(['user_id', 'account_balance'])
                ->each(function ($agent): void {
                    DB::table('users')
                        ->where('id', $agent->user_id)
                        ->increment('balance', $agent->account_balance);
                });
        }
    }

    /**
     * Reverse the migrations.
     * Note: This cannot fully reverse as we don't know the original user balance
     */
    public function down(): void
    {
        // This migration cannot be fully reversed without additional data
        // You would need to track the original balance before migration
    }
};
