<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Ruangan;
use App\Support\FormatTanggal;
use App\Support\JadwalSarana;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PengajuanController extends Controller
{
    /** Ambil daftar nama ruangan dari DB. */
    private function daftarRuangan(): array
    {
        return Ruangan::where('kategori', 'Ruangan')->pluck('nama')->all();
    }

    /** Ambil daftar nama inventaris dari DB. */
    private function daftarInventaris(): array
    {
        return Ruangan::where('kategori', 'Inventaris')->pluck('nama')->all();
    }

    /** Ambil info detail sarana dari DB (gambar, lokasi, kapasitas, fasilitas). */
    private function infoSarana(string $nama): ?array
    {
        $r = Ruangan::where('nama', $nama)->first();
        if (!$r) return null;

        return [
            'gambar'    => $r->gambar,
            'lokasi'    => $r->lokasi,
            'kapasitas' => $r->kapasitas,
            'fasilitas' => $r->fasilitas ?? [],
        ];
    }

    public function mahasiswa(Request $request)
    {
        $daftarRuangan   = $this->daftarRuangan();
        $daftarInventaris = $this->daftarInventaris();

        $ruanganDipilih = in_array($request->query('ruangan'), $daftarRuangan, true)
            ? $request->query('ruangan')
            : null;

        $inventarisDipilih = in_array($request->query('sarana'), $daftarInventaris, true)
            ? $request->query('sarana')
            : null;

        if ($ruanganDipilih) {
            $jenis = 'ruangan';
        } elseif ($inventarisDipilih) {
            $jenis = 'inventaris';
        } else {
            $jenis = $request->query('jenis') === 'inventaris' ? 'inventaris' : 'ruangan';
        }

        // Pengajuan terbaru di paling atas, milik peminjam yang sedang login
        $peminjam = session('peminjam', 'mahasiswa@mhs.ubhinus.ac.id');
        $rows = Peminjaman::where('peminjam', $peminjam)
            ->orderByDesc('created_at')
            ->get();

        $daftarPengajuan = $rows->map(fn ($p) => $this->tampilkanPengajuan($p))->all();

        $riwayatNrp = Peminjaman::where('peminjam', $peminjam)
            ->whereNotNull('nrp')
            ->where('nrp', '!=', '')
            ->orderByDesc('id')
            ->pluck('nrp')
            ->unique()
            ->values()
            ->all();

        if (empty($riwayatNrp)) {
            $riwayatNrp = Peminjaman::whereNotNull('nrp')
                ->where('nrp', '!=', '')
                ->orderByDesc('id')
                ->pluck('nrp')
                ->unique()
                ->values()
                ->all();
        }

        $riwayatNama = Peminjaman::where('peminjam', $peminjam)
            ->whereNotNull('nama_peminjam')
            ->where('nama_peminjam', '!=', '')
            ->orderByDesc('id')
            ->pluck('nama_peminjam')
            ->map(fn ($n) => trim($n))
            ->filter(fn ($n) => mb_strlen($n) >= 2 && mb_strlen($n) <= 100 && !preg_match('/\d/', $n))
            ->unique()
            ->values()
            ->all();

        if (empty($riwayatNama)) {
            $riwayatNama = Peminjaman::whereNotNull('nama_peminjam')
                ->where('nama_peminjam', '!=', '')
                ->orderByDesc('id')
                ->pluck('nama_peminjam')
                ->map(fn ($n) => trim($n))
                ->filter(fn ($n) => mb_strlen($n) >= 2 && mb_strlen($n) <= 100 && !preg_match('/\d/', $n))
                ->unique()
                ->values()
                ->all();
        }

        $riwayatMapNamaNrp = Peminjaman::whereNotNull('nama_peminjam')
            ->whereNotNull('nrp')
            ->where('nama_peminjam', '!=', '')
            ->where('nrp', '!=', '')
            ->orderByDesc('id')
            ->get(['nama_peminjam', 'nrp'])
            ->mapWithKeys(fn ($item) => [mb_strtolower(trim($item->nama_peminjam)) => trim($item->nrp)])
            ->all();

        $saranaDipilih    = $ruanganDipilih ?? $inventarisDipilih;
        $ruanganRecord    = $saranaDipilih ? Ruangan::where('nama', $saranaDipilih)->first() : null;
        $deskripsiDipilih = $ruanganRecord?->deskripsi;
        $infoDipilih      = $saranaDipilih ? $this->infoSarana($saranaDipilih) : null;

        return view('mahasiswa.pengajuan', [
            'daftarRuangan'    => $daftarRuangan,
            'daftarInventaris' => $daftarInventaris,
            'jenis'            => $jenis,
            'ruanganDipilih'   => $ruanganDipilih,
            'inventarisDipilih'=> $inventarisDipilih,
            'deskripsiDipilih' => $deskripsiDipilih,
            'infoDipilih'      => $infoDipilih,
            'terkunci'         => $ruanganDipilih !== null || $inventarisDipilih !== null,
            'daftarPengajuan'  => $daftarPengajuan,
            'riwayatNrp'       => $riwayatNrp,
            'riwayatNama'      => $riwayatNama,
            'riwayatMapNamaNrp'=> $riwayatMapNamaNrp,
        ]);
    }

    /** Dipanggil lewat JavaScript untuk cek ketersediaan secara langsung. */
    public function cek(Request $request)
    {
        $jenis  = $request->query('jenis') === 'inventaris' ? 'inventaris' : 'ruangan';
        $sarana = (string) $request->query('sarana');
        $daftar = $jenis === 'ruangan' ? $this->daftarRuangan() : $this->daftarInventaris();

        if (!in_array($sarana, $daftar, true)) {
            return response()->json(['jadwal' => [], 'status' => null, 'pesan' => null]);
        }

        $respon = [
            'jadwal' => JadwalSarana::mendatang($sarana),
            'status' => null,
            'pesan'  => null,
        ];

        $tp     = (string) $request->query('tanggal_pinjam');
        $tk     = (string) $request->query('tanggal_kembali');
        $jm     = (string) $request->query('jam_mulai');
        $js     = (string) $request->query('jam_selesai');
        $jumlah = max(1, (int) $request->query('jumlah', 1));

        $lengkap = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tp)
            && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tk)
            && preg_match('/^\d{2}:\d{2}$/', $jm)
            && preg_match('/^\d{2}:\d{2}$/', $js);

        if (!$lengkap) {
            return response()->json($respon);
        }

        try {
            $hariIni = Carbon::today()->toDateString();
            $selisih = abs(Carbon::parse($tp)->diffInDays(Carbon::parse($tk)));

            $mulaiMenit = Carbon::createFromFormat('H:i', $jm);
            $selesaiMenit = Carbon::createFromFormat('H:i', $js);
            $durasiCukup = $selesaiMenit->gt($mulaiMenit) && $mulaiMenit->diffInMinutes($selesaiMenit) >= 60;

            $valid = $tp >= $hariIni && $tk >= $tp && $selisih <= 14 && $durasiCukup && $jm >= '08:00' && $js <= '22:00';

            if ($valid) {
                [$ok, $pesan] = JadwalSarana::periksa($jenis, $sarana, $tp, $tk, $jm, $js, $jumlah);
                $respon['status'] = $ok ? 'tersedia' : 'bentrok';
                $respon['pesan']  = $pesan;
            } elseif ($js && $jm) {
                if ($js > '22:00') {
                    $respon['status'] = 'bentrok';
                    $respon['pesan']  = 'Maksimal pengembalian jam 22.00.';
                } elseif ($jm > '22:00') {
                    $respon['status'] = 'bentrok';
                    $respon['pesan']  = 'Jam layanan maksimal 22.00.';
                } elseif ($jm < '08:00' || $js < '08:00') {
                    $respon['status'] = 'bentrok';
                    $respon['pesan']  = 'Jam layanan minimal 08.00.';
                } elseif ($js <= $jm) {
                    $respon['status'] = 'bentrok';
                    $respon['pesan']  = 'Jam selesai harus lebih besar dari jam mulai.';
                } elseif ($mulaiMenit->diffInMinutes($selesaiMenit) < 60) {
                    $respon['status'] = 'bentrok';
                    $respon['pesan']  = 'Durasi peminjaman minimal 1 jam.';
                }
            }
        } catch (\Throwable $e) {
            // Tanggal tidak valid: biarkan tanpa status, server akan memvalidasi saat kirim.
        }

        return response()->json($respon);
    }

    public static function daftarUkm(): array
    {
        return [
            'BEM (Badan Eksekutif Mahasiswa)',
            'BYTE (Basketball Society Team)',
            'FCU (Futsal Club UBHINUS)',
            'FCU (Futsal Club)',
            'HIC (Hardware Interactive Club)',
            'HIMPERIAL',
            'IMAKRISKA (Ikatan Mahasiswa & Kristen Katolik)',
            'ISI (Ikatan Studi Islam)',
            'KE (Kepak Elang)',
            'KOMPENI (Komunitas Mahasiswa Pecinta Seni)',
            'Lainnya',
        ];
    }

    public function simpan(Request $request)
    {
        $daftarRuangan    = $this->daftarRuangan();
        $daftarInventaris = $this->daftarInventaris();

        $daftarUkm = self::daftarUkm();

        $data = $request->validate([
            'nama_peminjam'   => ['required', 'string', 'max:100', 'regex:/^[^0-9]+$/'],
            'nrp'             => ['required', 'digits:9'],
            'jenis'           => ['required', 'in:ruangan,inventaris'],
            'ruangan'         => ['required_if:jenis,ruangan', 'nullable', 'in:' . implode(',', $daftarRuangan)],
            'inventaris'      => ['required_if:jenis,inventaris', 'nullable', 'in:' . implode(',', $daftarInventaris)],
            'jumlah'          => ['required_if:jenis,inventaris', 'nullable', 'integer', 'min:1', 'max:100'],
            'tanggal_pinjam'  => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'jam_mulai'       => ['required', 'date_format:H:i'],
            'jam_selesai'     => ['required', 'date_format:H:i'],
            'keperluan'       => ['required', 'string', 'min:5', 'max:200'],
            'ukm'             => ['required', 'string', 'in:' . implode(',', $daftarUkm)],
            'ukm_lainnya'     => ['required_if:ukm,Lainnya', 'nullable', 'string', 'max:100'],
        ], [
            'nama_peminjam.required'        => 'Nama harus diisi.',
            'nama_peminjam.max'             => 'Nama maksimal 100 karakter.',
            'nama_peminjam.regex'           => 'Nama tidak boleh mengandung angka.',
            'nrp.required'                  => 'NRP harus diisi.',
            'nrp.digits'                    => 'NRP harus berupa 9 digit angka.',
            'jenis.required'                => 'Pilih jenis pengajuan.',
            'ruangan.required_if'           => 'Pilih sarana yang tersedia.',
            'ruangan.in'                    => 'Pilih sarana yang tersedia.',
            'inventaris.required_if'        => 'Pilih sarana yang tersedia.',
            'inventaris.in'                 => 'Pilih sarana yang tersedia.',
            'jumlah.required_if'            => 'Isi jumlah barang yang dipinjam.',
            'jumlah.integer'                => 'Jumlah harus berupa angka.',
            'jumlah.min'                    => 'Jumlah minimal 1.',
            'jumlah.max'                    => 'Jumlah maksimal 100.',
            'tanggal_pinjam.required'       => 'Tanggal pinjam harus diisi.',
            'tanggal_pinjam.date'           => 'Tanggal pinjam tidak valid.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_kembali.required'      => 'Tanggal kembali harus diisi.',
            'tanggal_kembali.date'          => 'Tanggal kembali tidak valid.',
            'tanggal_kembali.after_or_equal'=> 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
            'jam_mulai.required'            => 'Jam mulai harus diisi.',
            'jam_mulai.date_format'         => 'Format jam mulai tidak valid.',
            'jam_selesai.required'          => 'Jam selesai harus diisi.',
            'jam_selesai.date_format'       => 'Format jam selesai tidak valid.',
            'keperluan.required'            => 'Keperluan harus diisi.',
            'keperluan.min'                 => 'Keperluan minimal 5 karakter.',
            'keperluan.max'                 => 'Keperluan harus diisi, maksimal 200 karakter.',
            'ukm.required'                  => 'Pilih UKM / Organisasi.',
            'ukm.in'                        => 'UKM yang dipilih tidak valid.',
            'ukm_lainnya.required_if'       => 'Nama UKM / Organisasi harus diisi.',
            'ukm_lainnya.max'               => 'Nama UKM maksimal 100 karakter.',
        ]);

        if ($data['jam_mulai'] < '08:00' || $data['jam_mulai'] > '22:00') {
            throw ValidationException::withMessages(['jam_mulai' => 'Jam layanan minimal 08.00 dan maksimal 22.00.']);
        }

        if ($data['jam_selesai'] < '08:00' || $data['jam_selesai'] > '22:00') {
            throw ValidationException::withMessages(['jam_selesai' => 'Maksimal pengembalian jam 22.00 dan minimal 08.00.']);
        }

        if ($data['jam_selesai'] <= $data['jam_mulai']) {
            throw ValidationException::withMessages(['jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.']);
        }

        $mulaiObj = Carbon::createFromFormat('H:i', $data['jam_mulai']);
        $selesaiObj = Carbon::createFromFormat('H:i', $data['jam_selesai']);
        if ($mulaiObj->diffInMinutes($selesaiObj) < 60) {
            throw ValidationException::withMessages(['jam_selesai' => 'Durasi peminjaman minimal 1 jam.']);
        }

        $selisih = abs(Carbon::parse($data['tanggal_pinjam'])->diffInDays(Carbon::parse($data['tanggal_kembali'])));
        if ($selisih > 14) {
            throw ValidationException::withMessages(['tanggal_kembali' => 'Maksimal peminjaman 14 hari.']);
        }

        $adalahRuangan = $data['jenis'] === 'ruangan';
        $sarana        = $adalahRuangan ? $data['ruangan'] : $data['inventaris'];
        $jumlah        = $adalahRuangan ? 1 : (int) $data['jumlah'];

        [$tersedia, $pesan] = JadwalSarana::periksa(
            $data['jenis'],
            $sarana,
            $data['tanggal_pinjam'],
            $data['tanggal_kembali'],
            $data['jam_mulai'],
            $data['jam_selesai'],
            $jumlah
        );

        if (!$tersedia) {
            throw ValidationException::withMessages(['jam_mulai' => $pesan]);
        }

        $peminjam = session('peminjam', 'mahasiswa@mhs.ubhinus.ac.id');

        // Jika pilih "Lainnya", gunakan nilai ukm_lainnya sebagai nama UKM
        $namaUkm = $data['ukm'] === 'Lainnya'
            ? trim($data['ukm_lainnya'] ?? '')
            : $data['ukm'];

        Peminjaman::create([
            'peminjam'        => $peminjam,
            'nama_peminjam'   => $data['nama_peminjam'],
            'nrp'             => $data['nrp'],
            'jenis'           => $data['jenis'],
            'sarana'          => $sarana,
            'jumlah'          => $adalahRuangan ? null : $jumlah,
            'tanggal_pinjam'  => $data['tanggal_pinjam'],
            'tanggal_kembali' => $data['tanggal_kembali'],
            'jam_mulai'       => $data['jam_mulai'],
            'jam_selesai'     => $data['jam_selesai'],
            'keperluan'       => $data['keperluan'],
            'ukm'             => $namaUkm,
            'status'          => 'Menunggu',
        ]);

        return redirect('/mahasiswa/pengajuan')
            ->with('sukses', 'Pengajuan ' . $sarana . ' berhasil dikirim. Tunggu persetujuan staf.');
    }

    /** Ubah record Peminjaman menjadi array siap tampil. */
    private function tampilkanPengajuan(Peminjaman $p): array
    {
        $periode = FormatTanggal::periode($p->tanggal_pinjam, $p->tanggal_kembali);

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

        $tglPinjam = FormatTanggal::panjang($p->tanggal_pinjam);
        $jamMulai  = FormatTanggal::jamTitikDua($p->jam_mulai) . ' WIB';
        $tglKembali = FormatTanggal::panjang($p->tanggal_kembali);
        $jamSelesai = FormatTanggal::jamTitikDua($p->jam_selesai) . ' WIB';

        return [
            'id'               => $p->id,
            'nama_peminjam'    => $p->nama_peminjam ?? '-',
            'nrp'              => $p->nrp ?? '-',
            'jenis_label'      => $p->jenis === 'ruangan' ? 'Ruangan' : 'Inventaris',
            'sarana'           => $p->sarana,
            'jumlah'           => $p->jumlah,
            'periode'          => $periode,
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
            'status_label'     => $label,
            'status_kelas'     => $kelas,
            'alasan_penolakan' => $p->alasan_penolakan ?? $p->catatan ?? null,
        ];
    }
}