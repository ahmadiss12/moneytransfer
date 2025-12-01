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
        Schema::create('user_requests', function (Blueprint $table) {
            $table->id();

            // Step 1 fields (required)
            $table->string('first_name', 191);
            $table->string('last_name', 191);
            $table->string('email', 191)->unique();
            $table->string('phone', 191)->unique();
            $table->string('password', 191);
            $table->enum('account_type', ['user', 'agent']);

            // Email verification fields
            $table->boolean('email_verified')->default(false);
            $table->string('email_verification_token', 191)->nullable();
            $table->timestamp('email_verification_expires')->nullable();
            $table->string('status', 191)->default('email_pending');

            // Step 2 - KYC fields (all nullable)
            $table->string('gender', 191)->nullable();
            $table->date('dob')->nullable();
            $table->string('city', 191)->nullable();
            $table->string('country', 191)->nullable();
            $table->text('address')->nullable();
            $table->string('proof_of_address_path', 191)->nullable();

            // Location - Agent Only
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Store information - Agent Only
            $table->string('store_name', 191)->nullable();
            $table->time('working_hours_start')->nullable();
            $table->time('working_hours_end')->nullable();

            // ID information (both account types)
            $table->string('id_type', 191)->nullable();
            $table->string('id_number', 191)->nullable();
            $table->string('id_front_path', 191)->nullable();
            $table->string('id_back_path', 191)->nullable();
            $table->string('selfie_path', 191)->nullable();

            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
            
            // Indexes
            $table->index(['email', 'status']);
            $table->index(['phone', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_requests');
    }
};
