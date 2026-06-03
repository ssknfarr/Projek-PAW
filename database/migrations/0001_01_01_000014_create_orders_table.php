<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_id');
            $table->unsignedBigInteger('buyer_id');
            $table->enum('order_type', ['buy', 'rent'])->default('buy');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('payment_method', 50)->nullable();
            $table->string('payment_status', 30)->default('paid');
            $table->string('order_status', 30)->default('diproses');
            $table->text('shipping_address')->nullable();
            $table->integer('points_earned')->default(0);
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('buyer_id')->references('user_id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};