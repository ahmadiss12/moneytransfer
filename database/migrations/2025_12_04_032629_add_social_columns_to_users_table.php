<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if columns exist before adding them (to handle partial migrations)
            if (!Schema::hasColumn('users', 'social_id')) {
                $table->string('social_id', 191)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'social_provider')) {
                $table->string('social_provider', 50)->nullable()->after('social_id');
            }
        });
        
        // Add individual indexes instead of composite to avoid key length issues
        // This is safer and still provides good query performance
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->index('social_id');
                $table->index('social_provider');
            });
        } catch (\Exception $e) {
            // Indexes might already exist, ignore
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $columnsToDrop = [];
        if (Schema::hasColumn('users', 'social_id')) {
            $columnsToDrop[] = 'social_id';
        }
        if (Schema::hasColumn('users', 'social_provider')) {
            $columnsToDrop[] = 'social_provider';
        }
        
        if (!empty($columnsToDrop)) {
            Schema::table('users', function (Blueprint $table) use ($columnsToDrop) {
                try {
                    $table->dropIndex(['social_id']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
                try {
                    $table->dropIndex(['social_provider']);
                } catch (\Exception $e) {
                    // Index might not exist
                }
                $table->dropColumn($columnsToDrop);
            });
        }
    }
};
