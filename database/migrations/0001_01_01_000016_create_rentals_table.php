<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id('rental_id');
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('item_id');
            $table->unsignedBigInteger('renter_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('days')->default(1);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->string('status', 30)->default('aktif');

            $table->foreign('order_id')->references('order_id')->on('orders')->cascadeOnDelete();
            $table->foreign('item_id')->references('item_id')->on('items');
            $table->foreign('renter_id')->references('user_id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};