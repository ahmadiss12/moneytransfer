<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Change all encrypted fields to TEXT to accommodate longer encrypted values.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            // Change all encrypted fields to TEXT
            $table->text('phone')->change();
            $table->text('first_name')->nullable()->change();
            $table->text('last_name')->nullable()->change();
            $table->text('dob')->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->text('city')->nullable()->change();
            $table->text('country')->nullable()->change();
            $table->text('id_number')->nullable()->change();
            $table->text('id_front_path')->nullable()->change();
            $table->text('id_back_path')->nullable()->change();
            $table->text('selfie_path')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            // Revert back to original VARCHAR sizes
            // Note: This may fail if encrypted values exceed the original sizes
            $table->string('phone', 255)->change();
            $table->string('first_name', 255)->nullable()->change();
            $table->string('last_name', 255)->nullable()->change();
            $table->date('dob')->nullable()->change();
            $table->text('address')->nullable()->change(); // Keep as text since it was already text
            $table->string('city', 100)->nullable()->change();
            $table->string('country', 100)->nullable()->change();
            $table->string('id_number', 255)->nullable()->change();
            $table->string('id_front_path', 500)->nullable()->change();
            $table->string('id_back_path', 500)->nullable()->change();
            $table->string('selfie_path', 500)->nullable()->change();
        });
    }
};
