@extends('layouts.app')
@section('title', 'Pengembalian Peminjaman')

@section('content')
<div class="beranda">

    <section class="katalog-hero">
        <div class="container">
            <h1>Pengembalian Peminjaman</h1>
            <p>Konfirmasi pengembalian yang sudah Anda pinjam di sini.</p>
        </div>
    </section>

    <div class="container katalog">

        @if (session('sukses'))
            <div class="alert alert-success mb-3">{{ session('sukses') }}</div>
        @endif

        @php
            // Peta pesan kosong per tab — satu larik, dibaca JavaScript
            $pesanKosongTab = [
                'semua'      => ['judul' => 'Belum ada peminjaman aktif',
                                 'isi'   => 'Anda belum memiliki peminjaman yang disetujui.',
                                 'tombol' => true],
                'aktif'      => ['judul' => null,
                                 'isi'   => 'Tidak ada peminjaman yang aktif.',
                                 'tombol' => false],
                'menunggu'   => ['judul' => null,
                                 'isi'   => 'Tidak ada peminjaman yang sedang menunggu verifikasi pengembalian.',
                                 'tombol' => false],
            ];
        @endphp

        <div class="katalog-bar">
            <div class="katalog-filter">
                <button class="chip active" data-filter="semua">Semua</button>
                <button class="chip" data-filter="menunggu">Menunggu</button>
                <button class="chip" data-filter="aktif">Aktif</button>
            </div>
        </div>

        <div id="daftarPengembalian">
            @forelse ($daftar as $p)
                @php
                    $filterKategori = $p['status'] === 'Menunggu Pengembalian' ? 'menunggu' : 'aktif';
                @endphp
                <div class="kartu-kembali border rounded-4 bg-white p-3 p-md-4 mb-3 shadow-sm"
                     data-filter="{{ $filterKategori }}">

                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">
                        <div>
                            <div class="small text-uppercase fw-bold text-muted">{{ $p['jenis_label'] }}</div>
                            <div class="fs-4 fw-bold text-dark">
                                {{ $p['sarana'] }}
                                @if ($p['jumlah'])
                                    <span class="fs-6 fw-normal text-muted">· {{ $p['jumlah'] }} unit</span>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge rounded-pill {{ $p['status_kelas'] }} px-3 py-2 fw-semibold">
                                {{ $p['status_label'] }}
                            </span>
                        </div>
                    </div>

                    <div class="kartu-info-grid small my-3">
                        <div>
                            <div class="text-muted mb-1">Nama</div>
                            <div class="fw-semibold text-dark">{{ $p['nama_peminjam'] }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">NRP</div>
                            <div class="fw-semibold text-dark">{{ $p['nrp'] }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">UKM / Organisasi</div>
                            <div class="fw-semibold text-dark">{{ $p['ukm'] ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">Peminjaman</div>
                            <div class="fw-semibold text-dark">{{ $p['pinjam_lengkap'] }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">Pengembalian</div>
                            <div class="fw-semibold text-dark">{{ $p['kembali_lengkap'] }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">Keperluan</div>
                            <div class="fw-semibold text-dark">{{ $p['keperluan'] }}</div>
                        </div>
                    </div>

                    @if (!empty($p['h_minus_1_jam']))
                        <div class="alert alert-warning py-2 px-3 small my-3 d-flex align-items-center gap-2 border-warning rounded-3">
                            <span class="fs-5">⏰</span>
                            <div>
                                <strong>Pengingat H-1 Jam:</strong> Waktu pengembalian tersisa <strong>{{ $p['sisa_menit'] }} menit</strong> lagi (sebelum pukul {{ $p['jam_selesai'] }} WIB). Harap segera serahkan sarana.
                            </div>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 small text-muted mt-3 pt-3 border-top">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <span>{{ $p['dibuat'] }}</span>

                            @if ($p['terlambat'])
                                <span class="teks-terlambat ms-1" title="Pengembalian melewati batas waktu">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true" style="vertical-align: -1px;">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0"/>
                                    </svg>
                                    (Terlambat {{ $p['jumlah_hari_terlambat'] }} hari)
                                </span>
                            @endif
                        </div>

                        @if ($p['status'] !== 'Menunggu Pengembalian')
                            <div>
                                <button type="button" class="btn btn-ub btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalKembali{{ $p['id'] }}">
                                    ✓ Konfirmasi Dikembalikan
                                </button>
                            </div>
                        @endif
                    </div>

                    <div class="modal fade" id="modalKembali{{ $p['id'] }}" tabindex="-1" aria-labelledby="modalLabel{{ $p['id'] }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 border-0 shadow">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold" id="modalLabel{{ $p['id'] }}">Konfirmasi Pengembalian</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body py-4">
                                    <p class="mb-2">Apakah Anda yakin ingin mengonfirmasi pengembalian sarana ini?</p>
                                    <div class="p-3 bg-light rounded-3">
                                        <div class="fw-bold fs-5 text-dark">{{ $p['sarana'] }}</div>
                                        <div class="small text-muted">{{ $p['periode'] }} · {{ $p['jam'] }}</div>
                                    </div>
                                    <small class="text-muted d-block mt-3">Pastikan sarana/ruangan sudah dikembalikan dalam kondisi baik.</small>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                                    <form method="POST" action="/mahasiswa/pengembalian/{{ $p['id'] }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-ub px-4">
                                            Ya, Konfirmasi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @empty
                <div id="kartuKosongSemua" class="text-center border rounded-4 bg-white py-4 py-md-5 px-4 mt-2">
                    <h4 class="fw-bold mb-2">Belum ada peminjaman aktif</h4>
                    <p class="text-muted mb-4">Anda belum memiliki peminjaman yang disetujui.</p>
                    <a href="/mahasiswa/katalog" class="btn btn-ub">Buka katalog</a>
                </div>
            @endforelse

            <div id="pesanFilter" class="text-center border rounded-4 bg-white py-4 py-md-5 px-4 mt-2 d-none">
                <p class="text-muted mb-0" id="teksFilter"></p>
                <div id="wrapTombolKatalog" class="mt-3 d-none">
                    <a href="/mahasiswa/katalog" class="btn btn-ub">Buka katalog</a>
                </div>
            </div>
        </div>

    </div>

    <section class="container langkah">
        <h2>Prosedur Pengembalian</h2>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div>
                    <div class="nomor">1</div>
                    <h6>Kembalikan sarana</h6>
                    <p>Pastikan sarana atau prasarana sudah dikembalikan ke tempat semula dalam kondisi baik.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div>
                    <div class="nomor">2</div>
                    <h6>Konfirmasi di sini</h6>
                    <p>Klik tombol <strong>Konfirmasi Dikembalikan</strong> pada kartu peminjaman yang sesuai.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div>
                    <div class="nomor">3</div>
                    <h6>Status selesai</h6>
                    <p>Peminjaman akan tercatat selesai dan dapat dilihat di halaman Riwayat.</p>
                </div>
            </div>
        </div>
    </section>

</div>

<script>
    const chips           = document.querySelectorAll('[data-filter]');
    const kartu           = document.querySelectorAll('.kartu-kembali');
    const pesan           = document.getElementById('pesanFilter');
    const teksFilter      = document.getElementById('teksFilter');
    const wrapTombol      = document.getElementById('wrapTombolKatalog');
    const kartuKosongSemua = document.getElementById('kartuKosongSemua');

    // Pesan kosong per tab
    const pesanKosong = @json($pesanKosongTab);

    function applyFilter(filter) {
        let terlihat = 0;
        kartu.forEach(k => {
            const cocok = filter === 'semua' || k.dataset.filter === filter;
            k.style.display = cocok ? '' : 'none';
            if (cocok) terlihat++;
        });

        if (filter === 'semua') {
            // Tab "Semua": tampilkan kartu kosong bawaan (jika tidak ada data)
            if (kartuKosongSemua) kartuKosongSemua.style.display = '';
            if (pesan) pesan.classList.add('d-none');
        } else {
            // Tab selain "Semua": sembunyikan kartu kosong bawaan
            if (kartuKosongSemua) kartuKosongSemua.style.display = 'none';
            if (pesan) {
                if (terlihat === 0) {
                    const info = pesanKosong[filter] ?? { isi: 'Tidak ada peminjaman dengan status ini.', tombol: false };
                    if (teksFilter) teksFilter.textContent = info.isi;
                    // Tombol katalog hanya muncul di tab "Semua"
                    if (wrapTombol) wrapTombol.classList.add('d-none');
                    pesan.classList.remove('d-none');
                } else {
                    pesan.classList.add('d-none');
                }
            }
        }

        chips.forEach(c => c.classList.toggle('active', c.dataset.filter === filter));
    }

    chips.forEach(chip => {
        chip.addEventListener('click', () => applyFilter(chip.dataset.filter));
    });
</script>
@endsection
