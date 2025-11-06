<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the beneficiaries table for storing recipient information, payout methods, and transfer statistics.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Recipient information
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email', 255)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('country', 100);
            
            // Payout method
            $table->enum('payout_method', ['bank_deposit', 'cash_pickup', 'mobile_wallet']);
            $table->boolean('is_preferred')->default(false);
            
            // Bank details (encrypted)
            $table->text('account_number')->nullable();
            $table->text('routing_number')->nullable();
            
            // Statistics
            $table->integer('total_transfers')->default(0);
            $table->decimal('total_amount_sent', 15, 2)->default(0);
            $table->timestamp('last_transfer_date')->nullable();
            
            // Status
            $table->boolean('is_active')->default(true);
            $table->timestamp('verified_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'is_active']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};
