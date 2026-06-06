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
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Use raw SQL to modify the column size without affecting the unique constraint
        DB::statement('ALTER TABLE `users` MODIFY `phone` VARCHAR(255) NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        // Revert back to original size (may fail if encrypted values exist)
        DB::statement('ALTER TABLE `users` MODIFY `phone` VARCHAR(20) NOT NULL');
    }
};
