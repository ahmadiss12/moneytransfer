<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update all admin users to have whatsapp_verified = true
        // Admins don't need WhatsApp verification
        DB::table('users')
            ->where('role', 'admin')
            ->update([
                'whatsapp_verified' => true,
                'profile_completed' => true, // Also set profile_completed for admins
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert - set admin whatsapp_verified back to false
        // Note: This is a one-way operation, we can't know which admins were originally verified
        DB::table('users')
            ->where('role', 'admin')
            ->update([
                'whatsapp_verified' => false,
            ]);
    }
};

