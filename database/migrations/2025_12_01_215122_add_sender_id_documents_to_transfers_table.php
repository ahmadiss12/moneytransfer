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
        // Drop the foreign key constraint first
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropForeign(['sender_id']);
        });

        Schema::table('transfers', function (Blueprint $table) {
            // Make sender_id nullable to allow senders without accounts
            $table->unsignedBigInteger('sender_id')->nullable()->change();
            
            // Add sender phone number (for senders without accounts)
            $table->string('sender_phone', 20)->nullable()->after('sender_id');
            
            // Add sender name (for senders without accounts)
            $table->string('sender_name', 255)->nullable()->after('sender_phone');
            
            // Add ID document fields
            $table->string('sender_id_front', 255)->nullable()->after('sender_name');
            $table->string('sender_id_back', 255)->nullable()->after('sender_id_front');
        });

        // Re-add the foreign key constraint (nullable foreign keys are allowed)
        Schema::table('transfers', function (Blueprint $table) {
            $table->foreign('sender_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropColumn(['sender_phone', 'sender_name', 'sender_id_front', 'sender_id_back']);
            // Note: We don't revert sender_id to non-nullable as it might break existing data
        });
    }
};
