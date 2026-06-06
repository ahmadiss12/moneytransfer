<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            Schema::table('users', function (Blueprint $table) {
                // Make existing fields nullable since they won't be required at registration
                $table->string('first_name', 255)->nullable()->change();
                $table->string('last_name', 255)->nullable()->change();
                $table->enum('gender', ['male', 'female'])->nullable()->change();
                $table->date('dob')->nullable()->change();
                $table->string('city', 100)->nullable()->change();
                $table->string('country', 100)->nullable()->change();
                $table->enum('id_type', ['national_id', 'passport'])->nullable()->change();
                $table->string('id_number', 255)->nullable()->change();
                $table->string('id_front_path', 500)->nullable()->change();
                $table->string('id_back_path', 500)->nullable()->change();
                $table->string('selfie_path', 500)->nullable()->change();
            });
        }

        Schema::table('users', function (Blueprint $table) {
            // Add new fields
            if (!Schema::hasColumn('users', 'whatsapp_verified')) {
                $table->boolean('whatsapp_verified')->default(false)->after('email_verified_at');
            }
            if (!Schema::hasColumn('users', 'profile_completed')) {
                $table->boolean('profile_completed')->default(false)->after('whatsapp_verified');
            }
            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name')->nullable()->after('last_name');
            }
            if (!Schema::hasColumn('users', 'user_type')) {
                $table->enum('user_type', ['agent', 'customer'])->nullable()->after('role');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'whatsapp_verified',
                'profile_completed',
                'name',
                'user_type'
            ]);
            
            if (DB::getDriverName() === 'mysql') {
                // Revert nullable changes (optional - you may want to keep them nullable)
                $table->string('first_name', 255)->nullable(false)->change();
                $table->string('last_name', 255)->nullable(false)->change();
                $table->enum('gender', ['male', 'female'])->nullable(false)->change();
                $table->date('dob')->nullable(false)->change();
                $table->string('city', 100)->nullable(false)->change();
                $table->string('country', 100)->nullable(false)->change();
                $table->enum('id_type', ['national_id', 'passport'])->nullable(false)->change();
                $table->string('id_number', 255)->nullable(false)->change();
                $table->string('id_front_path', 500)->nullable(false)->change();
            }
        });
    }
};
