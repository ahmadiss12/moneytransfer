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
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('beneficiaries', function (Blueprint $table) {
            // Make user_id nullable
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });

        // Re-add the foreign key constraint (nullable foreign keys are allowed)
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('beneficiaries', function (Blueprint $table) {
            // Note: This may fail if there are null values
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });

        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
