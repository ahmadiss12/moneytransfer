<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Creates the users table with roles, social authentication, and account management features, plus password_reset_tokens and sessions tables.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name', 255)->nullable();
            $table->string('last_name', 255)->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('email', 191)->nullable()->unique();
            $table->string('phone', 20)->unique();
            $table->string('password', 255);
            $table->date('dob')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 100)->default('Lebanon');
            $table->enum('id_type', ['national_id', 'passport'])->nullable();
            $table->string('id_number', 255)->nullable();
            $table->string('id_front_path', 500)->nullable();
            $table->string('id_back_path', 500)->nullable();
            $table->string('selfie_path', 500)->nullable();
            $table->enum('role', ['admin', 'user', 'agent'])->default('user')->index();
            $table->enum('status', ['active', 'blocked', 'pending_approval'])->default('active')->index();
            // Email verification 
            $table->timestamp('email_verified_at')->nullable(); 
            // Balance fields (balance_lbp will be added in later migration)
            $table->decimal('balance', 15, 2)->default(0);
            // Timestamps
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
            // Indexes
            $table->index(['email', 'status']);
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 191)->primary();
            $table->string('token', 191);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id', 191)->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
