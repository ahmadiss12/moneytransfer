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
        // Migrate account_balance data to user balance
        // For each agent, add their account_balance to their user's balance
        DB::statement('
            UPDATE users 
            INNER JOIN agents ON users.id = agents.user_id 
            SET users.balance = users.balance + COALESCE(agents.account_balance, 0)
            WHERE agents.account_balance > 0
        ');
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