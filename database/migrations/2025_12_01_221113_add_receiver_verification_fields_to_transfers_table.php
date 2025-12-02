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
        Schema::table('transfers', function (Blueprint $table) {
            // Add receiver verification fields
            $table->string('receiver_phone', 20)->nullable()->after('receiver_id');
            $table->string('receiver_name', 255)->nullable()->after('receiver_phone');
            $table->string('receiver_id_front', 255)->nullable()->after('receiver_name');
            $table->string('receiver_id_back', 255)->nullable()->after('receiver_id_front');
            
            // Add index for searching pending transfers by receiver phone
            $table->index(['receiver_phone', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropIndex(['receiver_phone', 'status']);
            $table->dropColumn(['receiver_phone', 'receiver_name', 'receiver_id_front', 'receiver_id_back']);
        });
    }
};
