<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Support\FormatTanggal;
use Illuminate\Http\Request;

class PengajuanStafController extends Controller
{
    public function index(Request $request)
    {
        // Pastikan staf sudah login
        if (! session('staf')) {
            return redirect('/login');
        }

        // Filter tab aktif: semua | Menunggu | Menunggu Pengembalian | Disetujui | Ditolak | Selesai
        $tab = $request->query('tab', 'Menunggu');
        $tabValid = ['semua', 'Menunggu', 'Menunggu Pengembalian', 'Disetujui', 'Ditolak', 'Selesai'];
        if (! in_array($tab, $tabValid, true)) {
            $tab = 'Menunggu';
        }

        $query = Peminjaman::orderByDesc('created_at');
        if ($tab !== 'semua') {
            $query->where('status', $tab);
        }

        $rows = $query->get()->map(fn ($p) => $this->tampilkan($p));

        // Hitung per status untuk badge tab
        $jumlah = [
            'semua'                => Peminjaman::count(),
            'Menunggu'             => Peminjaman::where('status', 'Menunggu')->count(),
            'Menunggu Pengembalian'=> Peminjaman::where('status', 'Menunggu Pengembalian')->count(),
            'Disetujui'            => Peminjaman::where('status', 'Disetujui')->count(),
            'Ditolak'              => Peminjaman::where('status', 'Ditolak')->count(),
            'Selesai'              => Peminjaman::where('status', 'Selesai')->count(),
        ];

        return view('staf.pengajuan', compact('rows', 'tab', 'jumlah'));
    }

    public function setujui($id)
    {
        if (! session('staf')) {
            return redirect('/login');
        }

        $p = Peminjaman::where('id', $id)->where('status', 'Menunggu')->firstOrFail();
        $p->update(['status' => 'Disetujui']);

        return redirect('/staf/pengajuan?tab=Menunggu')
            ->with('sukses', 'Pengajuan "' . $p->sarana . '" oleh ' . $p->peminjam . ' telah disetujui.');
    }

    public function terimaPengembalian($id)
    {
        if (! session('staf')) {
            return redirect('/login');
        }

        $p = Peminjaman::where('id', $id)->where('status', 'Menunggu Pengembalian')->firstOrFail();
        $p->update(['status' => 'Selesai']);

        return redirect('/staf/pengajuan?tab=Menunggu Pengembalian')
            ->with('sukses', 'Pengembalian "' . $p->sarana . '" oleh ' . $p->peminjam . ' berhasil diterima dan diselesaikan.');
    }

    public function hapusBulk(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return redirect()->back()->with('galat', 'Tidak ada data yang dipilih.');
        }

        // Hanya boleh hapus status Selesai atau Ditolak
        $jumlah = Peminjaman::whereIn('id', $ids)
            ->whereIn('status', ['Selesai', 'Ditolak'])
            ->delete();

        return redirect('/staf/pengajuan?tab=semua')
            ->with('sukses', $jumlah . ' riwayat pengajuan berhasil dihapus.');
    }

    public function hapus($id)
    {
        $p = Peminjaman::findOrFail($id);
        $sarana = $p->sarana;
        $p->delete();

        return redirect('/staf/pengajuan?tab=semua')
            ->with('sukses', 'Riwayat pengajuan "' . $sarana . '" berhasil dihapus.');
    }

    public function tolak(Request $request, $id)
    {
        if (! session('staf')) {
            return redirect('/login');
        }

        $p = Peminjaman::where('id', $id)->where('status', 'Menunggu')->firstOrFail();
        $alasan = trim($request->input('alasan_penolakan') ?? '');
        $p->update([
            'status'           => 'Ditolak',
            'alasan_penolakan' => $alasan ?: null,
        ]);

        return redirect('/staf/pengajuan?tab=Menunggu')
            ->with('sukses', 'Pengajuan "' . $p->sarana . '" oleh ' . $p->peminjam . ' telah ditolak.');
    }

    private function tampilkan(Peminjaman $p): array
    {
        $status = $p->status ?? 'Menunggu';

        $labelStatus = [
            'Menunggu'              => 'Menunggu persetujuan',
            'Disetujui'             => 'Disetujui',
            'Menunggu Pengembalian' => 'Menunggu Verifikasi Pengembalian',
            'Ditolak'               => 'Ditolak',
            'Selesai'               => 'Selesai',
        ][$status] ?? $status;

        $kelasStatus = [
            'Menunggu'              => 'bg-warning text-dark',
            'Disetujui'             => 'bg-success text-white',
            'Menunggu Pengembalian' => 'bg-warning text-dark',
            'Ditolak'               => 'bg-danger text-white',
            'Selesai'               => 'bg-secondary text-white',
        ][$status] ?? 'bg-secondary text-white';

        $tglPinjam = FormatTanggal::panjang($p->tanggal_pinjam);
        $jamMulai  = FormatTanggal::jamTitikDua($p->jam_mulai) . ' WIB';
        $tglKembali = FormatTanggal::panjang($p->tanggal_kembali);
        $jamSelesai = FormatTanggal::jamTitikDua($p->jam_selesai) . ' WIB';

        return [
            'id'               => $p->id,
            'peminjam'         => $p->peminjam,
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
            'status'           => $status,
            'status_label'     => $labelStatus,
            'status_kelas'     => $kelasStatus,
            'alasan_penolakan' => $p->alasan_penolakan,
        ];
    }
}

