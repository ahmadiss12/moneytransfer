<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the transfers table for managing money transfer transactions with currency conversion, fees, and status tracking.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            
            // Unique tracking number
            $table->string('tracking_number', 50)->unique();
            
            // Parties involved
            $table->foreignId('sender_id')->constrained('users');
            $table->foreignId('receiver_id')->nullable()->constrained('users');
            $table->foreignId('beneficiary_id')->nullable()->constrained('beneficiaries');
            $table->foreignId('agent_id')->nullable()->constrained('agents');
            
            // Currency & amounts
            $table->string('source_currency', 3);
            $table->string('destination_currency', 3);
            $table->decimal('send_amount', 15, 2);
            $table->decimal('receive_amount', 15, 2);
            $table->decimal('exchange_rate', 10, 6);
            $table->decimal('fee_amount', 10, 2);
            $table->decimal('fee_percentage', 5, 2);
            
            // Status & methods
            $table->enum('status', ['pending', 'initiated', 'processing', 'completed', 'failed', 'cancelled'])->default('pending');
            $table->enum('payment_method', ['bank_transfer', 'credit_card', 'debit_card', 'e_wallet'])->nullable();
            $table->enum('payout_method', ['bank_deposit', 'cash_pickup', 'mobile_wallet'])->nullable();
            
            // Additional information
            $table->string('reference_number', 100)->nullable();
            $table->text('description')->nullable();
            
            // Timestamps
            $table->timestamp('initiated_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('failed_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('tracking_number');
            $table->index(['sender_id', 'status']);
            $table->index(['receiver_id', 'status']);
            $table->index('created_at');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
