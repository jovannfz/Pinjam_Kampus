<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Helper pemformatan tanggal dan jam sesuai standar antarmuka Pinjam Kampus.
 *
 * Format yang berlaku di seluruh situs:
 *   Tanggal panjang  : "Senin, 2 November 2026"   (tanpa angka nol di depan)
 *   Tanggal pendek   : "2 November 2026"           (tanpa hari, tanpa nol)
 *   Waktu pengajuan  : "Diajukan pada 2 November 2026, 08.27 WIB"
 *   Rentang jam      : "08.00–16.00 WIB"           (titik, bukan titik dua)
 *   Periode satu hari: "Senin, 2 November 2026"
 *   Periode multi hari: "2 November 2026 – 5 November 2026"
 */
class FormatTanggal
{
    /**
     * Tanggal panjang dengan nama hari: "Senin, 2 November 2026".
     * Gunakan untuk tanggal tunggal (tanggal pinjam = tanggal kembali).
     */
    public static function panjang(Carbon $tanggal): string
    {
        return $tanggal->locale('id')->isoFormat('dddd, D MMMM YYYY');
    }

    /**
     * Tanggal pendek tanpa nama hari: "2 November 2026".
     * Gunakan untuk satu sisi rentang tanggal multi-hari.
     */
    public static function pendek(Carbon $tanggal): string
    {
        return $tanggal->locale('id')->isoFormat('D MMMM YYYY');
    }

    /**
     * Periode peminjaman (satu hari atau rentang multi-hari).
     * Satu hari  → "Senin, 2 November 2026"
     * Multi-hari → "2 November 2026 – 5 November 2026"
     */
    public static function periode(Carbon $mulai, Carbon $akhir): string
    {
        if ($mulai->toDateString() === $akhir->toDateString()) {
            return self::panjang($mulai);
        }

        return self::pendek($mulai) . ' – ' . self::pendek($akhir);
    }

    /**
     * Waktu pengajuan lengkap: "Diajukan pada 2 November 2026, 11:40 WIB".
     * Jam dan menit dipisahkan tanda titik dua (:).
     */
    public static function diajukan(Carbon $waktu): string
    {
        $jam = $waktu->locale('id')->format('H:i');

        return 'Diajukan pada ' . self::pendek($waktu) . ', ' . $jam . ' WIB';
    }

    /**
     * Waktu pengembalian lengkap: "Dikembalikan pada 2 November 2026, 11:41 WIB".
     * Jam dan menit dipisahkan tanda titik dua (:).
     */
    public static function dikembalikan(Carbon $waktu): string
    {
        $jam = $waktu->locale('id')->format('H:i');

        return 'Dikembalikan pada ' . self::pendek($waktu) . ', ' . $jam . ' WIB';
    }

    /**
     * Rentang jam: "11:40–11:41 WIB".
     * Jam dan menit dipisahkan titik dua (:), tanda pisah en-dash tanpa spasi.
     *
     * @param  string  $mulai    Format "HH:MM" (mis. "11:40")
     * @param  string  $selesai  Format "HH:MM" (mis. "11:41")
     */
    public static function rentangJam(string $mulai, string $selesai): string
    {
        return self::jamTitikDua($mulai) . '–' . self::jamTitikDua($selesai) . ' WIB';
    }

    /**
     * Format waktu menjadi "HH:MM" (titik dua sebagai pemisah jam dan menit).
     */
    public static function jamTitikDua(string $jam): string
    {
        $jam = str_replace('.', ':', trim($jam));
        if (preg_match('/^(\d{1,2}):(\d{2})/', $jam, $matches)) {
            return sprintf('%02d:%02d', $matches[1], $matches[2]);
        }
        return $jam;
    }

    /**
     * Kompatibilitas mundur: ubah "HH:MM" menjadi "HH.MM".
     */
    public static function jamTitik(string $jam): string
    {
        return str_replace(':', '.', $jam);
    }
}

