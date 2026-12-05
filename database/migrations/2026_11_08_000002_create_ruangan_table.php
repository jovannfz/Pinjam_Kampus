<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->string('lokasi')->nullable();
            $table->string('kapasitas')->nullable();
            // Tersedia | Dipinjam | Dalam Perawatan
            $table->string('status_ruangan')->default('Tersedia');
            $table->text('catatan_status')->nullable(); // alasan perawatan, dll.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruangan');
    }
};
