<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganStafController extends Controller
{
    private array $statusValid = ['Tersedia', 'Dipinjam', 'Dalam Perawatan'];

    public function index()
    {
        if (! session('staf')) {
            return redirect('/login');
        }

        $ruangan = Ruangan::orderByRaw("CASE WHEN kategori = 'Ruangan' THEN 0 ELSE 1 END")
            ->orderBy('nama')
            ->get()
            ->map(fn ($r) => $this->format($r));

        return view('staf.ruangan', compact('ruangan'));
    }

    public function ubahStatus(Request $request, $id)
    {
        if (! session('staf')) {
            return redirect('/login');
        }

        $data = $request->validate([
            'status_ruangan' => ['required', 'in:Tersedia,Dipinjam,Dalam Perawatan'],
            'deskripsi'      => ['nullable', 'string', 'max:1000'],
            'lokasi'         => ['nullable', 'string', 'max:100'],
            'kapasitas'      => ['nullable', 'string', 'max:50'],
            'fasilitas'      => ['nullable', 'string', 'max:500'],
            'catatan_status' => ['nullable', 'string', 'max:255'],
            'foto'           => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'status_ruangan.required' => 'Pilih status sarana.',
            'status_ruangan.in'       => 'Status tidak valid.',
            'foto.image'              => 'File foto harus berupa gambar.',
            'foto.mimes'              => 'Format foto harus jpeg, png, jpg, atau webp.',
            'foto.max'                => 'Ukuran foto maksimal 2MB.',
        ]);

        $ruangan = Ruangan::findOrFail($id);

        $updateData = [
            'status_ruangan' => $data['status_ruangan'],
            'deskripsi'      => $data['deskripsi'] ?? null,
            'lokasi'         => $data['lokasi'] ?? null,
            'kapasitas'      => $data['kapasitas'] ?? null,
            'catatan_status' => $data['catatan_status'] ?? null,
        ];

        // Format fasilitas dari teks pisah koma ke array JSON
        if (isset($data['fasilitas'])) {
            $listFasilitas = array_values(array_filter(array_map('trim', explode(',', $data['fasilitas']))));
            $updateData['fasilitas'] = $listFasilitas;
        }

        // Simpan upload foto baru jika diunggah
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $tujuanPath = public_path('img/sarana');
            if (! file_exists($tujuanPath)) {
                mkdir($tujuanPath, 0755, true);
            }
            $file->move($tujuanPath, $namaFile);
            $updateData['gambar'] = '/img/sarana/' . $namaFile;
        }

        $ruangan->update($updateData);

        return redirect('/staf/ruangan')
            ->with('sukses', 'Data sarana "' . $ruangan->nama . '" berhasil diperbarui.');
    }

    private function format(Ruangan $r): array
    {
        $fasilitas = is_array($r->fasilitas) ? $r->fasilitas : (json_decode($r->fasilitas ?? '[]', true) ?? []);

        return [
            'id'                 => $r->id,
            'kategori'           => $r->kategori,
            'nama'               => $r->nama,
            'deskripsi'          => $r->deskripsi,
            'lokasi'             => $r->lokasi,
            'kapasitas'          => $r->kapasitas,
            'jam'                => $r->jam,
            'gambar'             => $r->gambar,
            'fasilitas'          => $fasilitas,
            'fasilitas_teks'     => implode(', ', $fasilitas),
            'status'             => $r->status_ruangan,
            'status_label'       => Ruangan::labelStatus($r->status_ruangan),
            'status_kelas'       => Ruangan::kelasStatus($r->status_ruangan),
            'status_badge_kelas' => Ruangan::badgeKatalogKelas($r->status_ruangan),
            'catatan'            => $r->catatan_status,
        ];
    }
}
