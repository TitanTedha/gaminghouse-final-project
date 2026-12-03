<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code')->unique(); // Misal: GH-20261203-001
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->foreignId('station_id')
                  ->constrained('stations')
                  ->cascadeOnDelete();
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->unsignedInteger('duration_hours');
            $table->unsignedBigInteger('total_price');
            $table->string('payment_proof')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', [
                'pending',    // Menunggu pembayaran/verifikasi admin
                'confirmed',  // Sudah dibayar & disetujui
                'playing',    // User sedang bermain di tempat
                'completed',  // Sesi selesai
                'cancelled'   // Dibatalkan
            ])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};