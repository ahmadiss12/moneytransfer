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
        // Check if the 'type' column already exists
        if (!Schema::hasColumn('transfers', 'type')) {
            Schema::table('transfers', function (Blueprint $table) {
                $table->string('type', 50)->nullable()->after('sender_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Only drop the column if it exists
        if (Schema::hasColumn('transfers', 'type')) {
            Schema::table('transfers', function (Blueprint $table) {
                $table->dropColumn('type');
            });
        }
    }
};
