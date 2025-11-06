<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the notifications table for managing user notifications across multiple channels (email, SMS, in-app, push) with delivery tracking.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            
            // Recipient
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Related entities
            $table->foreignId('transfer_id')->nullable()->constrained('transfers');
            $table->foreignId('agent_id')->nullable()->constrained('agents');
            
            // Channel & delivery
            $table->enum('channel', ['email', 'sms', 'in_app', 'push']);
            $table->string('recipient_address', 255); // Email or phone
            
            // Content
            $table->string('subject', 255)->nullable();
            $table->text('message_body');
            
            // Status tracking
            $table->enum('status', ['pending', 'sent', 'failed', 'delivered'])->default('pending');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            
            // Retry logic
            $table->integer('retry_count')->default(0);
            $table->integer('max_retries')->default(3);
            $table->timestamp('last_retry_at')->nullable();
            $table->text('error_message')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'is_read']);
            $table->index(['status', 'created_at']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
