<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Support\FormatTanggal;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function mahasiswa()
    {
        $peminjam = session('peminjam', 'mahasiswa@mhs.ubhinus.ac.id');

        $rows = Peminjaman::where('peminjam', $peminjam)
            ->whereIn('status', ['Disetujui', 'Menunggu Pengembalian'])
            ->orderBy('tanggal_kembali')
            ->get();

        $daftar = $rows->map(fn ($p) => $this->tampilkan($p))->all();

        return view('mahasiswa.pengembalian', [
            'daftar' => $daftar,
        ]);
    }

    public function konfirmasi($id)
    {
        $peminjam = session('peminjam', 'mahasiswa@mhs.ubhinus.ac.id');

        $p = Peminjaman::where('id', $id)
            ->where('peminjam', $peminjam)
            ->where('status', 'Disetujui')
            ->firstOrFail();

        $p->update(['status' => 'Menunggu Pengembalian']);

        return redirect('/mahasiswa/pengembalian')
            ->with('sukses', 'Pengembalian "' . $p->sarana . '" berhasil diajukan. Menunggu konfirmasi staf.');
    }

    private function tampilkan(Peminjaman $p): array
    {
        // Gabungkan tanggal_kembali dengan jam_selesai agar pengecekan terlambat memperhitungkan jam
        $waktuBatas = Carbon::parse($p->tanggal_kembali->format('Y-m-d') . ' ' . ($p->jam_selesai ?? '23:59:59'));
        $sudahLewat = $waktuBatas->isPast();

        $sekarang   = Carbon::now();
        $menitSisa  = (int) $sekarang->diffInMinutes($waktuBatas, false);
        $isHMinus1Jam = ($p->status === 'Disetujui' && $menitSisa > 0 && $menitSisa <= 60);

        $jumlahHariTerlambat = 0;
        if ($sudahLewat) {
            $hariBatas = Carbon::parse($p->tanggal_kembali->format('Y-m-d'))->startOfDay();
            $hariIni   = Carbon::now()->startOfDay();
            $diffHari  = $hariBatas->diffInDays($hariIni);
            $jumlahHariTerlambat = max(1, (int)$diffHari);
        }

        $tglPinjam = FormatTanggal::panjang($p->tanggal_pinjam);
        $jamMulai  = FormatTanggal::jamTitikDua($p->jam_mulai) . ' WIB';
        $tglKembali = FormatTanggal::panjang($p->tanggal_kembali);
        $jamSelesai = FormatTanggal::jamTitikDua($p->jam_selesai) . ' WIB';

        return [
            'id'                     => $p->id,
            'nama_peminjam'          => $p->nama_peminjam ?? '-',
            'nrp'                    => $p->nrp ?? '-',
            'jenis_label'            => $p->jenis === 'ruangan' ? 'Ruangan' : 'Inventaris',
            'sarana'                 => $p->sarana,
            'jumlah'                 => $p->jumlah,
            'periode'                => FormatTanggal::periode($p->tanggal_pinjam, $p->tanggal_kembali),
            'jam'                    => FormatTanggal::rentangJam($p->jam_mulai, $p->jam_selesai),
            'tgl_pinjam'             => $tglPinjam,
            'jam_mulai'              => $jamMulai,
            'pinjam_lengkap'         => $tglPinjam . ', ' . $jamMulai,
            'tgl_kembali'            => $tglKembali,
            'jam_selesai'            => $jamSelesai,
            'kembali_lengkap'        => $tglKembali . ', ' . $jamSelesai,
            'keperluan'              => $p->keperluan,
            'ukm'                    => $p->ukm,
            'dibuat'                 => FormatTanggal::diajukan($p->created_at),
            'status'                 => $p->status,
            'status_label'           => $p->status === 'Menunggu Pengembalian' ? 'Menunggu Verifikasi Pengembalian' : 'Disetujui',
            'status_kelas'           => $p->status === 'Menunggu Pengembalian' ? 'bg-warning text-dark' : 'bg-success text-white',
            'terlambat'              => $sudahLewat && $p->status === 'Disetujui',
            'h_minus_1_jam'          => $isHMinus1Jam,
            'sisa_menit'             => $menitSisa,
            'jumlah_hari_terlambat'  => $jumlahHariTerlambat,
        ];
    }
}

