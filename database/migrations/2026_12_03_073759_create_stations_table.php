<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->cascadeOnDelete();
            $table->string('name'); // Misal: VIP-01, PC-PRO-02
            $table->text('specifications')->nullable(); // Spesifikasi bebas (TV OLED, RTX 4080, dll)
            $table->unsignedBigInteger('hourly_rate'); // Tarif per jam dalam Rupiah
            $table->string('image')->nullable();
            $table->enum('status', ['available', 'maintenance'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stations');
    }
};