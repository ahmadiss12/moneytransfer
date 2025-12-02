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
            $table->string('store_name', 255);
            $table->text('address');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->time('working_hours_start');
            $table->time('working_hours_end');
            $table->decimal('commission_rate', 5, 2)->default(2.50);
            $table->integer('total_transactions')->default(0);
            $table->decimal('total_commission_earned', 15, 2)->default(0);
            $table->enum('owner_id_type', ['national_id', 'passport']);
            $table->string('owner_id_number', 255);
            $table->string('owner_id_front_path', 500);
            $table->string('owner_id_back_path', 500)->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index(['latitude', 'longitude']);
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
