<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('item_images', function (Blueprint $table) {
            $table->id('image_id');
            $table->unsignedBigInteger('item_id');
            $table->text('image_url');
            $table->boolean('is_primary')->default(true);

            $table->foreign('item_id')->references('item_id')->on('items')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_images');
    }
};