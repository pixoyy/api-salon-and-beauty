<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_items', function (Blueprint $table) {
            $table->id();
            $table->string('booking_id', 20);
            $table->foreign('booking_id')->references('id')->on('bookings')->cascadeOnDelete();
            $table->string('service_id', 20);
            $table->foreign('service_id')->references('id')->on('services');
            $table->string('service_name', 150);
            $table->decimal('service_price', 10, 2);
            $table->integer('duration_minutes');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_items');
    }
};
