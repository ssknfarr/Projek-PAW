<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('shipping_fee', 12, 2)->default(0)->after('total_amount');
            $table->decimal('service_fee', 12, 2)->default(0)->after('shipping_fee');
            $table->string('payment_channel', 50)->nullable()->after('payment_method');
            $table->string('payment_code', 60)->nullable()->after('payment_channel');
            $table->string('shipping_status', 30)->default('diproses')->after('order_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_fee', 'service_fee', 'payment_channel', 'payment_code', 'shipping_status']);
        });
    }
};