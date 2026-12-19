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
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedInteger('split_cash_amount')->default(0)->after('change_amount');
            $table->unsignedInteger('split_qris_amount')->default(0)->after('split_cash_amount');
            $table->unsignedInteger('split_transfer_amount')->default(0)->after('split_qris_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['split_cash_amount', 'split_qris_amount', 'split_transfer_amount']);
        });
    }
};
