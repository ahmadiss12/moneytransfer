<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the exchange_rates table for storing currency exchange rates, fees, and transfer limits between currency pairs.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            
            // Currency pair
            $table->string('from_currency', 3);
            $table->string('to_currency', 3);
            
            // Rate information
            $table->decimal('rate', 10, 6);
            $table->decimal('fee_percentage', 5, 2)->default(0);
            
            // Transfer limits
            $table->decimal('min_amount', 15, 2)->nullable();
            $table->decimal('max_amount', 15, 2)->nullable();
            
            // Status & validity
            $table->boolean('is_active')->default(true);
            $table->timestamp('effective_from')->nullable();
            $table->timestamp('effective_until')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['from_currency', 'to_currency', 'is_active']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
