<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check which columns already exist
        $existingColumns = $this->getExistingColumns('transfers');
        
        // Add new fields for wallet-to-wallet and cash-out transfers (only if they don't exist)
        Schema::table('transfers', function (Blueprint $table) use ($existingColumns) {
            if (!in_array('type', $existingColumns)) {
                $table->string('type', 50)->nullable()->after('tracking_number');
            }
            if (!in_array('currency', $existingColumns)) {
                $table->string('currency', 3)->nullable()->after('type');
            }
            if (!in_array('amount', $existingColumns)) {
                $table->decimal('amount', 15, 2)->nullable()->after('currency');
            }
            if (!in_array('note', $existingColumns)) {
                $table->text('note')->nullable()->after('amount');
            }
            if (!in_array('ltn_code', $existingColumns)) {
                $table->string('ltn_code', 20)->nullable()->unique()->after('note');
            }
            if (!in_array('expires_at', $existingColumns)) {
                $table->timestamp('expires_at')->nullable()->after('ltn_code');
            }
            if (!in_array('reason', $existingColumns)) {
                $table->text('reason')->nullable()->after('expires_at');
            }
            
            // Cash-out specific fields (only if they don't exist)
            if (!in_array('receiver_first_name', $existingColumns)) {
                $table->string('receiver_first_name', 100)->nullable()->after('reason');
            }
            if (!in_array('receiver_last_name', $existingColumns)) {
                $table->string('receiver_last_name', 100)->nullable()->after('receiver_first_name');
            }
            if (!in_array('receiver_phone', $existingColumns)) {
                $table->string('receiver_phone', 20)->nullable()->after('receiver_last_name');
            }
        });

        // Add index for expiration check (only if it doesn't exist)
        $indexName = 'transfers_status_expires_at_index';
        if (!$this->indexExists('transfers', $indexName)) {
            Schema::table('transfers', function (Blueprint $table) {
                $table->index(['status', 'expires_at']);
            });
        }

        // Make beneficiary_id nullable - need to drop foreign key first
        $foreignKeyName = $this->getForeignKeyName('transfers', 'beneficiary_id');
        if ($foreignKeyName) {
            try {
                Schema::table('transfers', function (Blueprint $table) use ($foreignKeyName) {
                    $table->dropForeign([$foreignKeyName]);
                });
            } catch (\Exception $e) {
                // Foreign key might have different name format or already dropped
            }
        }

        // Modify column to be nullable (only if it's not already nullable)
        try {
            $columnInfo = DB::select("SHOW COLUMNS FROM transfers WHERE Field = 'beneficiary_id'");
            if (!empty($columnInfo) && $columnInfo[0]->Null === 'NO') {
                DB::statement('ALTER TABLE transfers MODIFY beneficiary_id BIGINT UNSIGNED NULL');
            }
        } catch (\Exception $e) {
            // Column might already be nullable
        }

        // Re-add foreign key constraint only if it doesn't already exist
        if ($foreignKeyName && !$this->foreignKeyExists('transfers', 'beneficiary_id')) {
            try {
                Schema::table('transfers', function (Blueprint $table) {
                    $table->foreign('beneficiary_id')->references('id')->on('beneficiaries')->onDelete('cascade');
                });
            } catch (\Exception $e) {
                // Foreign key might already exist
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            // Drop index if it exists
            try {
                $table->dropIndex(['status', 'expires_at']);
            } catch (\Exception $e) {
                // Index might not exist
            }
            
            // Drop columns if they exist
            $columnsToDrop = [
                'type',
                'currency',
                'amount',
                'note',
                'ltn_code',
                'expires_at',
                'reason',
                'receiver_first_name',
                'receiver_last_name',
                'receiver_phone'
            ];
            
            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('transfers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }

    /**
     * Get existing columns for a table
     */
    private function getExistingColumns($table): array
    {
        return Schema::getColumnListing($table);
    }

    /**
     * Check if an index exists
     */
    private function indexExists($table, $indexName): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        $indexes = DB::select("SHOW INDEXES FROM {$table} WHERE Key_name = ?", [$indexName]);
        return !empty($indexes);
    }

    /**
     * Get foreign key name for a column
     */
    private function getForeignKeyName($table, $column): ?string
    {
        if (DB::getDriverName() !== 'mysql') {
            return null;
        }

        try {
            $result = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = ? 
                AND COLUMN_NAME = ? 
                AND CONSTRAINT_NAME != 'PRIMARY'
                LIMIT 1
            ", [$table, $column]);
            
            return !empty($result) ? $result[0]->CONSTRAINT_NAME : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Check if a foreign key exists
     */
    private function foreignKeyExists($table, $column): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        try {
            $result = DB::select("
                SELECT CONSTRAINT_NAME 
                FROM information_schema.KEY_COLUMN_USAGE 
                WHERE TABLE_SCHEMA = DATABASE() 
                AND TABLE_NAME = ? 
                AND COLUMN_NAME = ? 
                AND CONSTRAINT_NAME != 'PRIMARY'
                LIMIT 1
            ", [$table, $column]);
            
            return !empty($result);
        } catch (\Exception $e) {
            return false;
        }
    }
};
