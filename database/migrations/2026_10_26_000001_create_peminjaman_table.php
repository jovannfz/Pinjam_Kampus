<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();
            $table->string('peminjam');          // nama / email mahasiswa
            $table->string('jenis');             // ruangan | inventaris
            $table->string('sarana');
            $table->integer('jumlah')->nullable(); // null untuk ruangan
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');
            $table->string('jam_mulai', 5);
            $table->string('jam_selesai', 5);
            $table->text('keperluan');
            $table->string('status')->default('Menunggu'); // Menunggu | Disetujui | Ditolak | Selesai
            $table->text('alasan_penolakan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};

