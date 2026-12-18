<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method', 50)->default('cash_on_delivery')->change();
            $table->decimal('payment_fee', 10, 2)->default(0)->after('shipping_cost');
            $table->string('currency_code', 3)->default('EUR')->after('total');
            $table->decimal('exchange_rate', 14, 6)->default(1)->after('currency_code');
            $table->string('locale', 10)->nullable()->after('exchange_rate');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_fee', 'currency_code', 'exchange_rate', 'locale']);
        });
    }
};
