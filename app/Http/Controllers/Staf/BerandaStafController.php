<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Support\FormatTanggal;

class BerandaStafController extends Controller
{
    public function index()
    {
        // Pastikan staf sudah login
        if (! session('staf')) {
            return redirect('/login');
        }

        $jumlahMenunggu   = Peminjaman::where('status', 'Menunggu')->count();
        $jumlahPengembalian = Peminjaman::where('status', 'Menunggu Pengembalian')->count();
        $jumlahDisetujui  = Peminjaman::where('status', 'Disetujui')->count();
        $jumlahSelesai    = Peminjaman::where('status', 'Selesai')->count();
        $jumlahDitolak    = Peminjaman::where('status', 'Ditolak')->count();

        // 5 pengajuan terbaru yang masih Menunggu atau Menunggu Pengembalian
        $terbaru = Peminjaman::whereIn('status', ['Menunggu', 'Menunggu Pengembalian'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get()
            ->map(fn ($p) => $this->tampilkan($p));

        return view('staf.beranda', compact(
            'jumlahMenunggu', 'jumlahPengembalian', 'jumlahDisetujui', 'jumlahSelesai', 'jumlahDitolak', 'terbaru'
        ));
    }

    private function tampilkan(Peminjaman $p): array
    {
        return [
            'id'       => $p->id,
            'peminjam' => $p->peminjam,
            'sarana'   => $p->sarana,
            'periode'  => FormatTanggal::periode($p->tanggal_pinjam, $p->tanggal_kembali),
            'dibuat'   => FormatTanggal::diajukan($p->created_at),
        ];
    }
}

