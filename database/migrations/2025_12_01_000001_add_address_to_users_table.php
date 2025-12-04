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
            // Ensure the users table has a country column
            if (!Schema::hasColumn('users', 'country')) {
                $table->string('country', 100)->default('Lebanon');
            }

            // Then add the address column after country
            if (!Schema::hasColumn('users', 'address')) {
                $table->text('address')->nullable()->after('country');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('address');
        });
    }
};

