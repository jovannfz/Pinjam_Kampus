<?php

namespace Database\Seeders;

use App\Models\Ruangan;
use Illuminate\Database\Seeder;

class RuanganSeeder extends Seeder
{
    public function run(): void
    {
        $sarana = [
            // ── Ruangan ──────────────────────────────────────────────────
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'A 1.1',
                'deskripsi' => 'Ruang kelas untuk kuliah tambahan, rapat, atau kegiatan akademik.',
                'lokasi'    => 'Gedung A, Lantai 1',
                'kapasitas' => '30–36 Orang',
                'gambar'    => '/img/ruangkelas.jpg',
                'fasilitas' => ['Kursi meja', 'Papan tulis', 'Alat tulis', 'Kipas angin'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'A 1.2',
                'deskripsi' => 'Ruang kelas untuk kuliah tambahan, rapat, atau kegiatan akademik.',
                'lokasi'    => 'Gedung A, Lantai 1',
                'kapasitas' => '30–36 Orang',
                'gambar'    => '/img/ruangkelas.jpg',
                'fasilitas' => ['Kursi meja', 'Papan tulis', 'Alat tulis', 'Kipas angin'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'A 1.3',
                'deskripsi' => 'Ruang kelas untuk kuliah tambahan, rapat, atau kegiatan akademik.',
                'lokasi'    => 'Gedung A, Lantai 1',
                'kapasitas' => '30–36 Orang',
                'gambar'    => '/img/ruangkelas.jpg',
                'fasilitas' => ['Kursi meja', 'Papan tulis', 'Alat tulis', 'Kipas angin'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'A 1.4',
                'deskripsi' => 'Ruang kelas untuk kuliah tambahan, rapat, atau kegiatan akademik.',
                'lokasi'    => 'Gedung A, Lantai 1',
                'kapasitas' => '30–36 Orang',
                'gambar'    => '/img/ruangkelas.jpg',
                'fasilitas' => ['Kursi meja', 'Papan tulis', 'Alat tulis', 'Kipas angin'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'A 1.5',
                'deskripsi' => 'Ruang kelas untuk kuliah tambahan, rapat, atau kegiatan akademik.',
                'lokasi'    => 'Gedung A, Lantai 1',
                'kapasitas' => '30–36 Orang',
                'gambar'    => '/img/ruangkelas.jpg',
                'fasilitas' => ['Kursi meja', 'Papan tulis', 'Alat tulis', 'Kipas angin'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'Sport Hall',
                'deskripsi' => 'Area olahraga indoor untuk kegiatan futsal, basket, serta event olahraga.',
                'lokasi'    => 'Gedung A, Lantai 3',
                'kapasitas' => '40–50 Orang',
                'gambar'    => '/img/sporthall.jpg',
                'fasilitas' => ['Lapangan serbaguna', 'Tribun penonton', '2 Kamar mandi'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'Ruang Seminar',
                'deskripsi' => 'Ruangan formal untuk kegiatan seminar, workshop, presentasi, dan acara akademik.',
                'lokasi'    => 'Gedung A',
                'kapasitas' => 'Menyesuaikan',
                'gambar'    => '/img/ruangseminar.jpg',
                'fasilitas' => ['Set meja & kursi area presentasi', 'Meja pemateri', 'AC', 'Speaker dinding'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'AULA E',
                'deskripsi' => 'Aula serbaguna untuk acara kampus dan kegiatan mahasiswa.',
                'lokasi'    => 'Gedung E',
                'kapasitas' => '50–100 Orang',
                'gambar'    => null,
                'fasilitas' => ['Kursi meja', 'Kamar mandi'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'Creative Zone',
                'deskripsi' => 'Ruang santai untuk diskusi, presentasi, dan pengembangan ide mahasiswa.',
                'lokasi'    => 'Gedung B, Lantai 2',
                'kapasitas' => '50–100 Orang',
                'gambar'    => '/img/creativezonejpg.jpg',
                'fasilitas' => ['Proyektor', 'Sound system', 'Meja panjang', 'Tribun'],
            ],
            [
                'kategori'  => 'Ruangan',
                'nama'      => 'Perpustakaan',
                'deskripsi' => 'Koleksi buku dan jurnal dengan ruang belajar yang nyaman.',
                'lokasi'    => 'Gedung A',
                'kapasitas' => null,
                'gambar'    => '/img/perpustakaan.jpeg',
                'fasilitas' => ['Wi-Fi', 'Stopkontak', 'AC', 'Set meja dan kursi'],
                'jam'       => 'Senin–Jumat 08.00–16.00 WIB',
            ],

            // ── Inventaris ───────────────────────────────────────────────
            [
                'kategori'  => 'Inventaris',
                'nama'      => 'Meja Panjang',
                'deskripsi' => 'Meja panjang untuk acara, registrasi, atau pameran.',
                'lokasi'    => null,
                'kapasitas' => null,
                'gambar'    => null,
                'fasilitas' => [],
            ],
            [
                'kategori'  => 'Inventaris',
                'nama'      => 'Kursi',
                'deskripsi' => 'Kursi tambahan untuk seminar, rapat, dan kegiatan lain.',
                'lokasi'    => null,
                'kapasitas' => null,
                'gambar'    => null,
                'fasilitas' => [],
            ],
            [
                'kategori'  => 'Inventaris',
                'nama'      => 'Proyektor',
                'deskripsi' => 'Proyektor untuk presentasi dan kegiatan akademik.',
                'lokasi'    => null,
                'kapasitas' => null,
                'gambar'    => null,
                'fasilitas' => [],
            ],
            [
                'kategori'  => 'Inventaris',
                'nama'      => 'Sound System',
                'deskripsi' => 'Pengeras suara dan mikrofon untuk acara.',
                'lokasi'    => null,
                'kapasitas' => null,
                'gambar'    => null,
                'fasilitas' => [],
            ],
        ];

        foreach ($sarana as $data) {
            $existing = Ruangan::where('nama', $data['nama'])->first();

            if ($existing) {
                // Update kolom katalog saja, pertahankan status_ruangan yang dikelola staf
                $existing->update([
                    'kategori'  => $data['kategori'],
                    'deskripsi' => $data['deskripsi'],
                    'lokasi'    => $data['lokasi'] ?? null,
                    'kapasitas' => $data['kapasitas'] ?? null,
                    'gambar'    => $data['gambar'] ?? null,
                    'fasilitas' => $data['fasilitas'] ?? [],
                    'jam'       => $data['jam'] ?? null,
                ]);
            } else {
                Ruangan::create(array_merge($data, ['status_ruangan' => 'Tersedia']));
            }
        }
    }
}
