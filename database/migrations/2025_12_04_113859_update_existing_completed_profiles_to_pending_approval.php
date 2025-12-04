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
        // Update existing users who have completed their profile but status is still 'active'
        // These users completed their profile before we added the approval requirement
        // Set them to 'pending_approval' so they need admin approval
        DB::table('users')
            ->where('profile_completed', true)
            ->where('status', 'active')
            ->update(['status' => 'pending_approval']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back - set pending_approval users back to active
        // Note: This is a one-way operation, we can't know which users were originally active
        DB::table('users')
            ->where('profile_completed', true)
            ->where('status', 'pending_approval')
            ->update(['status' => 'active']);
    }
};
