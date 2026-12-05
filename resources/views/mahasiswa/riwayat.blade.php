@extends('layouts.app')
@section('title', 'Riwayat')

@section('content')
<style>
    /* Tata letak grid 3 kolom seimbang untuk informasi peminjaman */
    .kartu-info-grid,
    .kartu-riwayat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1rem;
    }

    @media (max-width: 767.98px) {
        .kartu-info-grid,
        .kartu-riwayat-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
    }

    /* Keterangan tambahan Terlambat (oranye, bukan merah) */
    .teks-terlambat {
        color: #ea580c;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    /* Kotak baris alasan penolakan khusus kartu Ditolak */
    .alasan-penolakan-box {
        background-color: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 0.5rem;
        padding: 0.65rem 0.875rem;
        color: #991b1b;
    }
</style>

<div class="beranda">

    <section class="katalog-hero">
        <div class="container">
            <h1>Riwayat Peminjaman</h1>
            <p>Pantau status semua pengajuan peminjaman Anda di sini.</p>
        </div>
    </section>

    <div class="container katalog">

        @php
            $jumlahSemua     = count($daftarRiwayat);
            $jumlahMenunggu  = collect($daftarRiwayat)->where('status', 'Menunggu')->count();
            $jumlahDisetujui = collect($daftarRiwayat)->where('status', 'Disetujui')->count();
            $jumlahSelesai   = collect($daftarRiwayat)->where('status', 'Selesai')->count();
            $jumlahDitolak   = collect($daftarRiwayat)->where('status', 'Ditolak')->count();

            // Pesan saat daftar per tab kosong
            $pesanKosongTab = [
                'Menunggu'  => 'Tidak ada pengajuan dengan status Menunggu.',
                'Disetujui' => 'Tidak ada pengajuan dengan status Disetujui.',
                'Ditolak'   => 'Tidak ada pengajuan dengan status Ditolak.',
                'Selesai'   => 'Tidak ada pengajuan dengan status Selesai.',
            ];
        @endphp

        <div class="katalog-bar">
            <div class="katalog-filter">
                <button class="chip active" data-filter="semua">Semua</button>
                <button class="chip" data-filter="Menunggu">Menunggu</button>
                <button class="chip" data-filter="Disetujui">Disetujui</button>
                <button class="chip" data-filter="Ditolak">Ditolak</button>
                <button class="chip" data-filter="Selesai">Selesai</button>
            </div>
        </div>

        <div id="daftarRiwayat">

            @forelse ($daftarRiwayat as $r)
                <div class="kartu-riwayat border rounded-4 bg-white p-3 p-md-4 mb-3 shadow-sm" data-status="{{ $r['status'] }}">

                    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">
                        <div>
                            <div class="small text-uppercase fw-bold text-muted">{{ $r['jenis_label'] }}</div>
                            <div class="fs-4 fw-bold text-dark">
                                {{ $r['sarana'] }}
                                @if (!empty($r['jumlah']))
                                    <span class="fs-6 fw-normal text-muted">· {{ $r['jumlah'] }} unit</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <span class="badge rounded-pill {{ $r['status_kelas'] }} px-3 py-2 fw-semibold">
                                {{ $r['status_label'] }}
                            </span>
                        </div>
                    </div>

                    <div class="kartu-info-grid small my-3">
                        <div>
                            <div class="text-muted mb-1">Nama</div>
                            <div class="fw-semibold text-dark">{{ $r['nama_peminjam'] }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">NRP</div>
                            <div class="fw-semibold text-dark">{{ $r['nrp'] }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">UKM / Organisasi</div>
                            <div class="fw-semibold text-dark">{{ $r['ukm'] ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">Peminjaman</div>
                            <div class="fw-semibold text-dark">{{ $r['pinjam_lengkap'] }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">Pengembalian</div>
                            <div class="fw-semibold text-dark">{{ $r['kembali_lengkap'] }}</div>
                        </div>
                        <div>
                            <div class="text-muted mb-1">Keperluan</div>
                            <div class="fw-semibold text-dark">{{ $r['keperluan'] }}</div>
                        </div>
                    </div>

                    @if ($r['status'] === 'Ditolak')
                        <div class="alasan-penolakan-box small my-3">
                            <span class="fw-bold">Alasan penolakan:</span>
                            <span>{{ !empty($r['alasan_penolakan']) ? $r['alasan_penolakan'] : 'Tidak ada keterangan' }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 small text-muted mt-3 pt-3 border-top">
                        <div>
                            <span>{{ $r['dibuat'] }}</span>
                        </div>

                        @if (!empty($r['dikembalikan']))
                            <div class="d-flex align-items-center flex-wrap gap-1">
                                <span>{{ $r['dikembalikan'] }}</span>

                                @if (!empty($r['is_terlambat']) || (!empty($r['info_ketepatan']) && ($r['info_ketepatan']['label'] ?? '') === 'Terlambat'))
                                    <span class="teks-terlambat ms-1" title="Pengembalian melewati batas waktu">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true" style="vertical-align: -1px;">
                                            <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
                                            <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0"/>
                                        </svg>
                                        (Terlambat)
                                    </span>
                                @endif
                            </div>
                        @endif
                    </div>

                </div>
            @empty
                <div class="text-center border rounded-4 bg-white py-4 py-md-5 px-4 mt-2">
                    <h4 class="fw-bold mb-2">Belum ada riwayat peminjaman</h4>
                    <p class="text-muted mb-4">Anda belum pernah mengajukan peminjaman. Mulai dari katalog.</p>
                    <a href="/mahasiswa/katalog" class="btn btn-ub">Buka katalog</a>
                </div>
            @endforelse

            <div id="pesanFilter" class="text-center border rounded-4 bg-white py-4 py-md-5 px-4 mt-2 d-none">
                <p class="text-muted mb-0" id="teksFilter"></p>
            </div>

        </div>

    </div>

</div>

<script>
    const chips       = document.querySelectorAll('[data-filter]');
    const kartu       = document.querySelectorAll('.kartu-riwayat');
    const pesan       = document.getElementById('pesanFilter');
    const teksFilter  = document.getElementById('teksFilter');

    // Pesan per tab status
    const pesanKosong = @json($pesanKosongTab);

    function applyFilter(filter) {
        let terlihat = 0;
        kartu.forEach(k => {
            const statusKartu = k.dataset.status;
            let cocok = false;

            if (filter === 'semua') {
                cocok = true;
            } else if (filter === 'Disetujui') {
                cocok = statusKartu === 'Disetujui' || statusKartu === 'Menunggu Pengembalian';
            } else {
                cocok = statusKartu === filter;
            }

            k.style.display = cocok ? '' : 'none';
            if (cocok) terlihat++;
        });

        if (filter === 'semua') {
            if (pesan) pesan.classList.add('d-none');
        } else {
            if (pesan) {
                if (terlihat === 0) {
                    if (teksFilter) {
                        teksFilter.textContent = pesanKosong[filter] ?? `Tidak ada pengajuan dengan status ${filter}.`;
                    }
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
