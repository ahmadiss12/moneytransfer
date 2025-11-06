<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the agents table for storing agent profiles, business information, location data, and commission details.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
            
            // Business information
            $table->string('store_name', 255)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 100)->nullable()->index();
            $table->string('phone_number', 20)->nullable();
            
            // Geographic location
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // Operating hours
            $table->time('working_hours_start')->default('09:00:00');
            $table->time('working_hours_end')->default('18:00:00');
            
            // Approval workflow
            $table->boolean('is_approved')->default(false)->index();
            $table->timestamp('approval_date')->nullable();
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users');
            
            // Suspension status
            $table->boolean('is_suspended')->default(false)->index();
            $table->text('suspension_reason')->nullable();
            
            // Commission & financial
            $table->decimal('commission_rate', 5, 2)->default(2.50);
            $table->integer('total_transactions')->default(0);
            $table->decimal('total_commission_earned', 15, 2)->default(0);
            $table->decimal('account_balance', 15, 2)->default(0);
            
            $table->timestamps();
            
            // Composite index for location-based queries
            $table->index(['latitude', 'longitude']);
            $table->index(['is_approved', 'is_suspended']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agents');
    }
};
