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
        // Email verification fields are now included in the main user_requests migration
        // This migration is kept for backwards compatibility but does nothing
        // All fields are already in 2025_11_30_093850_create_user_requests_table.php
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_requests', function (Blueprint $table) {
            $table->dropColumn([
                'email_verification_token',
                'email_verification_expires',
                'email_verified',
            ]);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->change();
        });
    }
};
