<?php

namespace App\Support;

use App\Models\Peminjaman;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;

class JadwalSarana
{
    public const STOK = [
        'Meja Panjang' => 20,
        'Kursi'        => 100,
        'Proyektor'    => 5,
        'Sound System' => 2,
    ];

    /** Semua pengajuan dari database yang memblok jadwal pada satu tanggal. */
    public static function kegiatanPada(string $sarana, CarbonInterface $tanggal): array
    {
        $tgl = $tanggal->toDateString();

        $pengajuanDb = Peminjaman::where('sarana', $sarana)
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->where('tanggal_pinjam', '<=', $tgl)
            ->where('tanggal_kembali', '>=', $tgl)
            ->get();

        $hasil = [];
        foreach ($pengajuanDb as $p) {
            $hasil[] = [
                'sarana'   => $sarana,
                'mulai'    => $p->jam_mulai,
                'selesai'  => $p->jam_selesai,
                'kegiatan' => 'Pengajuan peminjaman (' . $p->peminjam . ')',
                'jumlah'   => $p->jumlah,
            ];
        }

        usort($hasil, fn ($a, $b) => strcmp($a['mulai'], $b['mulai']));

        return $hasil;
    }

    /** Hasil: [bool tersedia, string pesan]. */
    public static function periksa(string $jenis, string $sarana, string $tglMulai, string $tglAkhir, string $jamMulai, string $jamSelesai, int $jumlah = 1): array
    {
        $stok = self::STOK[$sarana] ?? 1;

        if ($jenis === 'inventaris' && $jumlah > $stok) {
            return [false, "Jumlah {$sarana} yang diminta ({$jumlah}) melebihi stok ({$stok} unit)."];
        }

        foreach (CarbonPeriod::create($tglMulai, $tglAkhir) as $tanggal) {
            $bentrok = array_values(array_filter(
                self::kegiatanPada($sarana, $tanggal),
                fn ($e) => $jamMulai < $e['selesai'] && $jamSelesai > $e['mulai']
            ));

            if (!$bentrok) {
                continue;
            }

            $label = self::label($tanggal);

            if ($jenis === 'ruangan') {
                $e = $bentrok[0];
                return [false, "{$sarana} sudah dipakai pada {$label}, pukul {$e['mulai']}–{$e['selesai']}. Pilih tanggal atau jam lain."];
            }

            $terpakai = array_sum(array_map(fn ($e) => $e['jumlah'] ?? 1, $bentrok));
            $sisa     = max(0, $stok - $terpakai);

            if ($jumlah > $sisa) {
                return [false, "Stok {$sarana} pada {$label} tinggal {$sisa} dari {$stok} unit. Kurangi jumlah atau pilih waktu lain."];
            }
        }

        return [true, "{$sarana} tersedia pada tanggal dan jam yang dipilih."];
    }

    /** Daftar kegiatan terpakai untuk beberapa hari ke depan (untuk panel jadwal). */
    public static function mendatang(string $sarana, int $hari = 14): array
    {
        $hasil = [];

        foreach (CarbonPeriod::create(Carbon::today(), Carbon::today()->addDays($hari - 1)) as $tanggal) {
            foreach (self::kegiatanPada($sarana, $tanggal) as $e) {
                $hasil[] = [
                    'tanggal'  => self::label($tanggal),
                    'mulai'    => $e['mulai'],
                    'selesai'  => $e['selesai'],
                    'kegiatan' => $e['kegiatan'],
                    'jumlah'   => $e['jumlah'] ?? null,
                ];
            }
        }

        return $hasil;
    }

    public static function label(CarbonInterface $tanggal): string
    {
        return $tanggal->copy()->locale('id')->translatedFormat('l, d F Y');
    }
}