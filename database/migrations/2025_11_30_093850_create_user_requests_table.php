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
            $table->enum('account_type', ['user', 'agent']);
            $table->string('first_name', 255);
            $table->string('last_name', 255);
            $table->enum('gender', ['male', 'female']);
            $table->string('email', 255)->nullable();
            $table->string('phone', 20);
            $table->date('dob');
            $table->string('city', 100);
            $table->string('country', 100)->default('Lebanon');
            $table->enum('id_type', ['national_id', 'passport']);
            $table->string('id_number', 255);
            $table->string('id_front_path', 500)->nullable();
            $table->string('id_back_path', 500)->nullable();
            $table->string('selfie_path', 500)->nullable();
            // Agent ONLY fields
            $table->string('store_name', 255)->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->enum('owner_id_type', ['national_id', 'passport'])->nullable();
            $table->string('owner_id_number', 255)->nullable();
            $table->string('owner_id_front_path', 500)->nullable();
            $table->string('owner_id_back_path', 500)->nullable();
            $table->time('working_hours_start')->nullable();
            $table->time('working_hours_end')->nullable();
            $table->decimal('commission_rate', 5, 2)->default(2.50);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index();
            $table->text('admin_notes')->nullable();
            $table->string('password', 255);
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
