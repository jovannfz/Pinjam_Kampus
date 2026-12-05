<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ruangan', function (Blueprint $table) {
            // Ruangan | Inventaris
            $table->string('kategori')->default('Ruangan')->after('nama');
            $table->string('gambar')->nullable()->after('kapasitas');
            // Fasilitas disimpan sebagai JSON array, misal ["AC","Proyektor"]
            $table->json('fasilitas')->nullable()->after('gambar');
            // Jam operasional (opsional, untuk Perpustakaan, dsb.)
            $table->string('jam')->nullable()->after('fasilitas');
        });
    }

    public function down(): void
    {
        Schema::table('ruangan', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'gambar', 'fasilitas', 'jam']);
        });
    }
};
