<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('currency', 10)->default('USD')->after('total_amount');
            $table->decimal('exchange_rate', 12, 2)->default(3660)->after('currency');
            $table->decimal('total_amount_mmk', 15, 2)->nullable()->after('exchange_rate');
            $table->string('payment_method')->default('cod')->after('total_amount_mmk');
            $table->string('payment_status')->default('pending')->after('payment_method');
            $table->string('transaction_id')->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'currency',
                'exchange_rate',
                'total_amount_mmk',
                'payment_method',
                'payment_status',
                'transaction_id',
            ]);
        });
    }
};
