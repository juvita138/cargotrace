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
        Schema::table('shipments', function (Blueprint $table) {
            $table->decimal('total_cost', 15, 2)->default(15000000.00)->after('volume_cbm')->comment('Base total shipment cost in IDR');
            $table->string('currency_code', 10)->nullable()->after('total_cost');
            $table->decimal('exchange_rate', 16, 4)->nullable()->after('currency_code');
            $table->decimal('paid_amount', 15, 2)->nullable()->after('exchange_rate');
            $table->string('payment_status', 20)->default('UNPAID')->after('paid_amount');
            $table->string('payment_method')->nullable()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('payment_method');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'total_cost',
                'currency_code',
                'exchange_rate',
                'paid_amount',
                'payment_status',
                'payment_method',
                'paid_at',
            ]);
        });
    }
};
