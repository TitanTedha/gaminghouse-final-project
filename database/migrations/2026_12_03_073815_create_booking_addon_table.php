<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_addon', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')
                  ->constrained('bookings')
                  ->cascadeOnDelete();
            $table->foreignId('addon_id')
                  ->constrained('addons')
                  ->cascadeOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedBigInteger('price_at_booking'); // Mengunci harga saat transaksi terjadi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_addon');
    }
};