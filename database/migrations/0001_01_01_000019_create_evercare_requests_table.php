<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('evercare_requests', function (Blueprint $table) {
            $table->id('care_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('item_count')->default(1);
            $table->string('item_type', 100)->nullable();
            $table->text('pickup_address')->nullable();
            $table->date('scheduled_pickup')->nullable();
            $table->string('status', 30)->default('dijadwalkan');
            $table->integer('points_awarded')->default(0);
            $table->dateTime('created_at')->useCurrent();

            $table->foreign('user_id')->references('user_id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evercare_requests');
    }
};