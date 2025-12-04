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
            if (!Schema::hasColumn('transfers', 'balance_after')) {
                $table->decimal('balance_after', 15, 2)->nullable()->after('amount');
            }
            if (!Schema::hasColumn('transfers', 'balance_lbp_after')) {
                $table->decimal('balance_lbp_after', 15, 2)->nullable()->after('balance_after');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            if (Schema::hasColumn('transfers', 'balance_after')) {
                $table->dropColumn('balance_after');
            }
            if (Schema::hasColumn('transfers', 'balance_lbp_after')) {
                $table->dropColumn('balance_lbp_after');
            }
        });
    }
};
