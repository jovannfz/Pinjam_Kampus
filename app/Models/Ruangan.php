<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = [
        'kategori',
        'nama',
        'deskripsi',
        'lokasi',
        'kapasitas',
        'gambar',
        'fasilitas',
        'jam',
        'status_ruangan',
        'catatan_status',
    ];

    protected $casts = [
        'fasilitas' => 'array',
    ];

    // Label & kelas badge per status
    public static function labelStatus(string $status): string
    {
        return [
            'Tersedia'         => 'Tersedia',
            'Dipinjam'         => 'Sedang Dipinjam',
            'Dalam Perawatan'  => 'Dalam Perawatan',
        ][$status] ?? $status;
    }

    public static function kelasStatus(string $status): string
    {
        return [
            'Tersedia'         => 'bg-success text-white',
            'Dipinjam'         => 'bg-warning text-dark',
            'Dalam Perawatan'  => 'bg-danger text-white',
        ][$status] ?? 'bg-secondary text-white';
    }

    public static function badgeKatalogKelas(string $status): string
    {
        return [
            'Tersedia'         => 'badge-tersedia',
            'Dipinjam'         => 'badge-dipinjam',
            'Dalam Perawatan'  => 'badge-perbaikan',
        ][$status] ?? 'badge-tersedia';
    }
}
