<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Creates Laravel's standard notifications table for the Notifiable trait.
     * This is separate from the custom notifications table.
     */
    public function up(): void
    {
        // Check if Laravel's notifications table doesn't exist
        if (!Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('type');
                $table->morphs('notifiable');
                $table->text('data');
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        } else {
            // If custom table exists, check if it has Laravel's required columns
            // If not, we'll need to rename the custom table and create Laravel's
            if (!Schema::hasColumn('notifications', 'type') || !Schema::hasColumn('notifications', 'notifiable_type')) {
                // Rename existing table
                Schema::rename('notifications', 'custom_notifications');
                
                // Create Laravel's notifications table
                Schema::create('notifications', function (Blueprint $table) {
                    $table->uuid('id')->primary();
                    $table->string('type');
                    $table->morphs('notifiable');
                    $table->text('data');
                    $table->timestamp('read_at')->nullable();
                    $table->timestamps();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Only drop if it's Laravel's structure
        if (Schema::hasColumn('notifications', 'type') && Schema::hasColumn('notifications', 'notifiable_type')) {
            Schema::dropIfExists('notifications');
            
            // Restore custom table if it was renamed
            if (Schema::hasTable('custom_notifications')) {
                Schema::rename('custom_notifications', 'notifications');
            }
        }
    }
};

