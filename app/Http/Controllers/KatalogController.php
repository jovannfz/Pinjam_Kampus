<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ruangan;
use Carbon\Carbon;

class KatalogController extends Controller
{
    public function mahasiswa()
    {
        // Ambil status ruangan dari tabel ruangan (murni dikelola oleh staf)
        $statusDariDB = Ruangan::pluck('status_ruangan', 'nama'); // ['A 1.1' => 'Tersedia', ...]

        // Helper: tentukan status katalog murni dari status_ruangan yang diubah staf
        $statusKatalog = function (string $nama) use ($statusDariDB): string {
            $dbStatus = $statusDariDB[$nama] ?? 'Tersedia';
            if ($dbStatus === 'Dalam Perawatan') return 'perbaikan';
            if ($dbStatus === 'Dipinjam')        return 'dipinjam';
            return 'tersedia';
        };

        // Ambil semua sarana dari DB, urutkan: Ruangan dulu, Inventaris belakangan
        $sarana = Ruangan::orderByRaw("CASE WHEN kategori = 'Ruangan' THEN 0 ELSE 1 END")
            ->orderBy('nama')
            ->get()
            ->map(fn ($r) => [
                'nama'      => $r->nama,
                'kategori'  => $r->kategori,
                'lokasi'    => $r->lokasi,
                'kapasitas' => $r->kapasitas,
                'fasilitas' => is_array($r->fasilitas) ? $r->fasilitas : (json_decode($r->fasilitas ?? '[]', true) ?? []),
                'deskripsi' => $r->deskripsi,
                'gambar'    => $r->gambar,
                'jam'       => $r->jam ?? null,
                'status'    => $statusKatalog($r->nama),
            ])
            ->all();

        return view('mahasiswa.katalog', compact('sarana'));
    }
}
