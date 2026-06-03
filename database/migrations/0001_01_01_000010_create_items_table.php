<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id('item_id');
            $table->unsignedBigInteger('seller_id');
            $table->string('item_name', 150);
            $table->string('category', 100);
            $table->string('size', 20)->nullable();
            $table->string('condition_level', 30)->default('Baik');
            $table->string('brand', 100)->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('rent_price_per_day', 12, 2)->default(0);
            $table->enum('type', ['sell', 'rent', 'both'])->default('sell');
            $table->enum('status', ['pending', 'active', 'sold', 'rented', 'rejected'])->default('pending');
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('seller_id')->references('user_id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};