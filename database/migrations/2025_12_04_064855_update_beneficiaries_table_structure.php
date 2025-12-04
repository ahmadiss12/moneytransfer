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
        if (Schema::hasColumn('beneficiaries', 'is_active')) {
            Schema::table('beneficiaries', function (Blueprint $table) {
                try {
                    $table->dropIndex('beneficiaries_user_id_is_active_index');
                } catch (\Throwable $e) {
                    // Index might not exist; ignore.
                }
            });
        }

        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropColumn([
                'email',
                'country',
                'payout_method',
                'is_preferred',
                'account_number',
                'routing_number',
                'total_transfers',
                'total_amount_sent',
                'last_transfer_date',
                'is_active',
                'verified_at',
            ]);
        });

        // Ensure phone column is not null going forward
        DB::statement("UPDATE beneficiaries SET phone = '' WHERE phone IS NULL");
        DB::statement("ALTER TABLE beneficiaries MODIFY phone VARCHAR(20) NOT NULL");

        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->string('nickname', 100)->nullable()->after('phone');
            $table->string('relationship', 100)->nullable()->after('nickname');
            $table->string('category', 50)->default('Others')->after('relationship');
            $table->text('notes')->nullable()->after('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropColumn(['nickname', 'relationship', 'category', 'notes']);
        });

        DB::statement("ALTER TABLE beneficiaries MODIFY phone VARCHAR(20) NULL");

        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->string('email', 255)->nullable()->after('last_name');
            $table->string('country', 100)->after('email');
            $table->enum('payout_method', ['bank_deposit', 'cash_pickup', 'mobile_wallet'])->after('country');
            $table->boolean('is_preferred')->default(false)->after('payout_method');
            $table->text('account_number')->nullable()->after('is_preferred');
            $table->text('routing_number')->nullable()->after('account_number');
            $table->integer('total_transfers')->default(0)->after('routing_number');
            $table->decimal('total_amount_sent', 15, 2)->default(0)->after('total_transfers');
            $table->timestamp('last_transfer_date')->nullable()->after('total_amount_sent');
            $table->boolean('is_active')->default(true)->after('last_transfer_date');
            $table->timestamp('verified_at')->nullable()->after('is_active');
            $table->index(['user_id', 'is_active']);
        });
    }
};
