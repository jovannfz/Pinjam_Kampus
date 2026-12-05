<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Support\FormatTanggal;
use Carbon\Carbon;

class RiwayatController extends Controller
{
    public function mahasiswa()
    {
        $peminjam = session('peminjam', 'mahasiswa@mhs.ubhinus.ac.id');

        $rows = Peminjaman::where('peminjam', $peminjam)
            ->orderByDesc('created_at')
            ->get();

        $daftarRiwayat = $rows->map(fn ($p) => $this->tampilkan($p))->all();

        return view('mahasiswa.riwayat', [
            'daftarRiwayat' => $daftarRiwayat,
        ]);
    }

    private function tampilkan(Peminjaman $p): array
    {
        $status = $p->status ?? 'Menunggu';

        $label = [
            'Menunggu'              => 'Menunggu',
            'Disetujui'             => 'Disetujui',
            'Menunggu Pengembalian' => 'Menunggu Verifikasi Pengembalian',
            'Ditolak'               => 'Ditolak',
            'Selesai'               => 'Selesai',
        ][$status] ?? $status;

        $kelas = [
            'Menunggu'              => 'bg-warning text-dark',
            'Disetujui'             => 'bg-success text-white',
            'Menunggu Pengembalian' => 'bg-warning text-dark',
            'Ditolak'               => 'bg-danger text-white',
            'Selesai'               => 'bg-secondary text-white',
        ][$status] ?? 'bg-secondary text-white';

        // Hitung ketepatan waktu pengembalian jika statusnya Selesai
        $isTerlambat = false;
        $waktuKembali = null;
        if ($status === 'Selesai') {
            $waktuBatas = Carbon::parse($p->tanggal_kembali->format('Y-m-d') . ' ' . ($p->jam_selesai ?? '23:59:59'));
            $waktuSelesai = $p->updated_at;
            $waktuKembali = FormatTanggal::dikembalikan($waktuSelesai);
            $isTerlambat = $waktuSelesai->gt($waktuBatas);
        }

        $tglPinjam = FormatTanggal::panjang($p->tanggal_pinjam);
        $jamMulai  = FormatTanggal::jamTitikDua($p->jam_mulai) . ' WIB';
        $tglKembali = FormatTanggal::panjang($p->tanggal_kembali);
        $jamSelesai = FormatTanggal::jamTitikDua($p->jam_selesai) . ' WIB';

        return [
            'nama_peminjam'    => $p->nama_peminjam ?? '-',
            'nrp'              => $p->nrp ?? '-',
            'jenis_label'      => $p->jenis === 'ruangan' ? 'Ruangan' : 'Inventaris',
            'sarana'           => $p->sarana,
            'jumlah'           => $p->jumlah,
            'periode'          => FormatTanggal::periode($p->tanggal_pinjam, $p->tanggal_kembali),
            'jam'              => FormatTanggal::rentangJam($p->jam_mulai, $p->jam_selesai),
            'tgl_pinjam'       => $tglPinjam,
            'jam_mulai'        => $jamMulai,
            'pinjam_lengkap'   => $tglPinjam . ', ' . $jamMulai,
            'tgl_kembali'      => $tglKembali,
            'jam_selesai'      => $jamSelesai,
            'kembali_lengkap'  => $tglKembali . ', ' . $jamSelesai,
            'keperluan'        => $p->keperluan,
            'ukm'              => $p->ukm,
            'dibuat'           => FormatTanggal::diajukan($p->created_at),
            'dikembalikan'     => $waktuKembali,
            'status'           => $status,
            'status_label'     => $label,
            'status_kelas'     => $kelas,
            'is_terlambat'     => $isTerlambat,
            'alasan_penolakan' => $p->alasan_penolakan ?? $p->catatan ?? null,
        ];
    }
}

