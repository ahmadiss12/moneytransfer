<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the reviews table for storing user reviews and ratings of transfers and agents with moderation features.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            
            // Reviewer
            $table->foreignId('reviewer_id')->constrained('users');
            
            // Review target
            $table->foreignId('transfer_id')->nullable()->constrained('transfers');
            $table->foreignId('agent_id')->nullable()->constrained('agents');
            $table->enum('review_type', ['transfer', 'agent']);
            
            // Ratings (1-5 stars)
            $table->integer('overall_rating')->unsigned();
            $table->integer('speed_rating')->unsigned()->nullable();
            $table->integer('reliability_rating')->unsigned()->nullable();
            $table->integer('service_rating')->unsigned()->nullable();
            
            // Comment
            $table->text('comment')->nullable();
            
            // Verification & approval
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_approved')->default(false);
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users');
            $table->text('admin_response')->nullable();
            $table->boolean('is_flagged')->default(false);
            
            $table->timestamps();
            $table->timestamp('approved_at')->nullable();
            
            // Indexes
            $table->index(['transfer_id', 'is_approved']);
            $table->index(['agent_id', 'is_approved']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
