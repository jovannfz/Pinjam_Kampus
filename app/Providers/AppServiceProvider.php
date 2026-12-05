<?php

namespace App\Providers;

use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Bagikan notifikasi pengembalian H-1 jam ke layout mahasiswa
        View::composer('layouts.app', function ($view) {
            $peminjam = session('peminjam');
            $notifikasiPengembalian = [];

            if ($peminjam) {
                $sekarang = Carbon::now();
                $hariIni  = $sekarang->toDateString();

                $aktif = Peminjaman::where('peminjam', $peminjam)
                    ->where('status', 'Disetujui')
                    ->whereDate('tanggal_kembali', '<=', $hariIni)
                    ->get();

                foreach ($aktif as $p) {
                    $jamSelesaiStr = $p->jam_selesai ?: '23:59';
                    $waktuBatas    = Carbon::parse($p->tanggal_kembali->format('Y-m-d') . ' ' . $jamSelesaiStr);
                    $menitSisa     = (int) $sekarang->diffInMinutes($waktuBatas, false);

                    if ($menitSisa > 0 && $menitSisa <= 60) {
                        $notifikasiPengembalian[] = [
                            'id'          => $p->id,
                            'sarana'      => $p->sarana,
                            'jenis_label' => $p->jenis === 'ruangan' ? 'Ruangan' : 'Inventaris',
                            'jam_selesai' => $jamSelesaiStr,
                            'sisa_menit'  => $menitSisa,
                            'tipe'        => 'h_minus_1',
                            'pesan'       => "Peringatan H-1 Jam: Peminjaman {$p->sarana} harus dikembalikan sebelum pukul {$jamSelesaiStr} WIB (tersisa {$menitSisa} menit lagi).",
                        ];
                    } elseif ($menitSisa <= 0) {
                        $notifikasiPengembalian[] = [
                            'id'          => $p->id,
                            'sarana'      => $p->sarana,
                            'jenis_label' => $p->jenis === 'ruangan' ? 'Ruangan' : 'Inventaris',
                            'jam_selesai' => $jamSelesaiStr,
                            'sisa_menit'  => 0,
                            'tipe'        => 'terlambat',
                            'pesan'       => "Batas waktu peminjaman {$p->sarana} telah berakhir pada pukul {$jamSelesaiStr} WIB. Harap segera lakukan pengembalian!",
                        ];
                    }
                }
            }

            $view->with('notifikasiPengembalian', $notifikasiPengembalian);
        });
    }
}
