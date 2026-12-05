@extends('layouts.staf')
@section('title', 'Kelola Pengajuan')

@section('content')
<div class="beranda">

    <section class="katalog-hero">
        <div class="container">
            <h1>Kelola Pengajuan</h1>
            <p>Tinjau, setujui, atau tolak pengajuan peminjaman dari mahasiswa.</p>
        </div>
    </section>

    <div class="container katalog">

        @if (session('sukses'))
            <div class="alert alert-success mb-3">{{ session('sukses') }}</div>
        @endif
        @if (session('galat'))
            <div class="alert alert-danger mb-3">{{ session('galat') }}</div>
        @endif

        <div class="katalog-bar mb-3">
            <div class="katalog-filter">
                @php
                    $tabDaftar = [
                        'Menunggu'              => 'Menunggu persetujuan',
                        'Menunggu Pengembalian' => 'Menunggu Verifikasi Pengembalian',
                        'Disetujui'             => 'Disetujui',
                        'Ditolak'               => 'Ditolak',
                        'Selesai'               => 'Selesai',
                        'semua'                 => 'Semua',
                    ];
                @endphp
                @foreach ($tabDaftar as $kunci => $label)
                    <a href="/staf/pengajuan?tab={{ $kunci }}"
                       class="chip text-decoration-none {{ $tab === $kunci ? 'active' : '' }}">
                        {{ $label }}
                        @if ($jumlah[$kunci] > 0)
                            <span class="badge rounded-pill
                                {{ $kunci === 'Menunggu' ? 'bg-warning text-dark' : 'bg-secondary text-white' }}
                                ms-1" style="font-size:.65rem">
                                {{ $jumlah[$kunci] }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Toolbar bulk delete --}}
        <form method="POST" action="/staf/pengajuan/hapus-bulk" id="formBulk">
            @csrf
            @method('DELETE')
        </form>

        <div id="toolbarBulk" class="d-none mb-3 p-3 bg-light border rounded-3 d-flex align-items-center gap-3 flex-wrap">
            <span id="jumlahDipilih" class="fw-semibold text-dark">0 dipilih</span>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="btnPilihSemua">Pilih Semua</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" id="btnBatalSemua">Batal Pilih</button>
            <button type="button" class="btn btn-danger btn-sm ms-auto" data-bs-toggle="modal" data-bs-target="#modalHapusBulk" id="btnHapusTerpilih" disabled>
                🗑 Hapus yang Dipilih
            </button>
        </div>

        {{-- Tombol aktifkan mode pilih --}}
        @if(collect($rows)->whereIn('status', ['Selesai','Ditolak'])->count() > 0)
        <div class="mb-3">
            <button type="button" class="btn btn-outline-danger btn-sm" id="btnModeHapus">
                ☑ Pilih & Hapus Riwayat
            </button>
        </div>
        @endif

        @forelse ($rows as $p)
            <div class="kartu-pengajuan border rounded-4 bg-white p-3 p-md-4 mb-3
                {{ $p['status'] === 'Menunggu' ? 'border-warning' : '' }}"
                data-hapusable="{{ in_array($p['status'], ['Selesai','Ditolak']) ? '1' : '0' }}">

                {{-- Checkbox (muncul hanya di mode hapus & status bisa dihapus) --}}
                @if(in_array($p['status'], ['Selesai','Ditolak']))
                <div class="cb-wrapper d-none mb-2">
                    <div class="form-check">
                        <input class="form-check-input cb-item" type="checkbox"
                               name="ids[]" value="{{ $p['id'] }}" id="cb{{ $p['id'] }}" form="formBulk">
                        <label class="form-check-label small text-muted" for="cb{{ $p['id'] }}">
                            Pilih untuk dihapus
                        </label>
                    </div>
                </div>
                @endif

                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap mb-3">
                    <div>
                        <div class="small text-uppercase fw-bold text-muted">
                            {{ $p['jenis_label'] }}
                            &nbsp;·&nbsp;
                            <span class="text-dark">{{ $p['peminjam'] }}</span>
                        </div>
                        <div class="fs-4 fw-bold">
                            {{ $p['sarana'] }}
                            @if ($p['jumlah'])
                                <span class="fs-6 fw-normal text-muted">· {{ $p['jumlah'] }} unit</span>
                            @endif
                        </div>
                    </div>
                    <span class="badge rounded-pill {{ $p['status_kelas'] }} px-3 py-2">
                        {{ $p['status_label'] }}
                    </span>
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

                @if ($p['status'] === 'Ditolak')
                    <div class="alasan-penolakan-box small my-3">
                        <span class="fw-bold">Alasan penolakan:</span>
                        <span>{{ !empty($p['alasan_penolakan']) ? $p['alasan_penolakan'] : 'Tidak ada keterangan' }}</span>
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pt-3 border-top">
                    <div class="small text-muted">{{ $p['dibuat'] }}</div>

                    @if ($p['status'] === 'Menunggu')
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-success btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalSetujui{{ $p['id'] }}">
                                ✓ Setujui
                            </button>
                            <button type="button" class="btn btn-danger btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTolak{{ $p['id'] }}">
                                ✕ Tolak
                            </button>
                        </div>

                        <div class="modal fade" id="modalSetujui{{ $p['id'] }}" tabindex="-1" aria-labelledby="modalLabelSetujui{{ $p['id'] }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold text-success" id="modalLabelSetujui{{ $p['id'] }}">Persetujuan Peminjaman</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body py-4">
                                        <p class="mb-2">Apakah Anda yakin ingin <strong>menyetujui</strong> pengajuan peminjaman ini?</p>
                                        <div class="p-3 bg-light rounded-3 text-start">
                                            <div class="fw-bold fs-5 text-dark">{{ $p['sarana'] }}</div>
                                            <div class="text-muted small">Peminjam: <strong>{{ $p['peminjam'] }}</strong></div>
                                            <div class="text-muted small">Periode: {{ $p['periode'] }} ({{ $p['jam'] }})</div>
                                            <div class="text-muted small mt-1">Keperluan: {{ $p['keperluan'] }}</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="/staf/pengajuan/{{ $p['id'] }}/setujui" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success px-4">
                                                Ya, Setujui
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="modalTolak{{ $p['id'] }}" tabindex="-1" aria-labelledby="modalLabelTolak{{ $p['id'] }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <form method="POST" action="/staf/pengajuan/{{ $p['id'] }}/tolak">
                                        @csrf
                                        <div class="modal-header border-0 pb-0">
                                            <h5 class="modal-title fw-bold text-danger" id="modalLabelTolak{{ $p['id'] }}">Tolak Pengajuan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body py-3">
                                            <p class="mb-3">Apakah Anda yakin ingin <strong>menolak</strong> pengajuan peminjaman ini?</p>
                                            <div class="p-3 bg-light rounded-3 text-start mb-3">
                                                <div class="fw-bold fs-5 text-dark">{{ $p['sarana'] }}</div>
                                                <div class="text-muted small">Peminjam: <strong>{{ $p['peminjam'] }}</strong></div>
                                                <div class="text-muted small">Periode: {{ $p['periode'] }} ({{ $p['jam'] }})</div>
                                            </div>

                                            <div class="text-start">
                                                <label for="alasan_penolakan{{ $p['id'] }}" class="form-label fw-semibold small">Alasan Penolakan</label>
                                                <textarea name="alasan_penolakan" id="alasan_penolakan{{ $p['id'] }}" rows="3" class="form-control" required></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 pt-0">
                                            <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger px-4">
                                                Ya, Tolak
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @elseif (in_array($p['status'], ['Selesai', 'Ditolak']))
                        {{-- Tombol Hapus --}}
                        <button type="button" class="btn btn-outline-danger btn-sm px-3"
                            data-bs-toggle="modal" data-bs-target="#modalHapus{{ $p['id'] }}">
                            🗑 Hapus
                        </button>

                        <div class="modal fade" id="modalHapus{{ $p['id'] }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold text-danger">Hapus Riwayat</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body py-4">
                                        <p class="mb-2">Apakah Anda yakin ingin <strong>menghapus permanen</strong> riwayat pengajuan ini?</p>
                                        <div class="p-3 bg-light rounded-3 text-start">
                                            <div class="fw-bold fs-5 text-dark">{{ $p['sarana'] }}</div>
                                            <div class="text-muted small">Peminjam: <strong>{{ $p['peminjam'] }}</strong></div>
                                            <div class="text-muted small">Periode: {{ $p['periode'] }} ({{ $p['jam'] }})</div>
                                            <div class="text-muted small">Status: {{ $p['status_label'] }}</div>
                                        </div>
                                        <p class="text-danger small mt-3 mb-0">⚠ Data yang dihapus tidak dapat dikembalikan.</p>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="/staf/pengajuan/{{ $p['id'] }}/hapus" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger px-4">Ya, Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @elseif ($p['status'] === 'Menunggu Pengembalian')
                        <button type="button" class="btn btn-primary btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTerima{{ $p['id'] }}">
                            ✓ Terima Pengembalian
                        </button>

                        <div class="modal fade" id="modalTerima{{ $p['id'] }}" tabindex="-1" aria-labelledby="modalLabelTerima{{ $p['id'] }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold text-primary" id="modalLabelTerima{{ $p['id'] }}">Konfirmasi Pengembalian</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body py-4">
                                        <p class="mb-2">Pastikan sarana fisik telah diperiksa dan diserahkan dalam kondisi baik.</p>
                                        <div class="p-3 bg-light rounded-3 text-start">
                                            <div class="fw-bold fs-5 text-dark">{{ $p['sarana'] }}</div>
                                            <div class="text-muted small">Peminjam: <strong>{{ $p['peminjam'] }}</strong></div>
                                            <div class="text-muted small">Periode: {{ $p['periode'] }} ({{ $p['jam'] }})</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 pt-0">
                                        <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="/staf/pengajuan/{{ $p['id'] }}/terima-pengembalian" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-primary px-4">
                                                Ya, Terima
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="text-center border rounded-4 bg-white py-5 px-4 mt-2">
                <h5 class="fw-bold mb-2">Tidak ada pengajuan</h5>
                <p class="text-muted mb-0">Belum ada pengajuan dengan status ini.</p>
            </div>
        @endforelse

    </div>
</div>

{{-- Modal Konfirmasi Hapus Bulk --}}
<div class="modal fade" id="modalHapusBulk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-danger">Hapus Pengajuan Terpilih</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body py-4">
                <p class="mb-2">Apakah Anda yakin ingin <strong>menghapus permanen</strong> riwayat yang dipilih?</p>
                <p class="text-danger small mt-2 mb-0">⚠ Data yang dihapus tidak dapat dikembalikan.</p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" form="formBulk" class="btn btn-danger px-4">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnModeHapus = document.getElementById('btnModeHapus');
        const toolbarBulk = document.getElementById('toolbarBulk');
        const cbWrappers = document.querySelectorAll('.cb-wrapper');
        const cbItems = document.querySelectorAll('.cb-item');
        const jumlahDipilih = document.getElementById('jumlahDipilih');
        const btnPilihSemua = document.getElementById('btnPilihSemua');
        const btnBatalSemua = document.getElementById('btnBatalSemua');
        const btnHapusTerpilih = document.getElementById('btnHapusTerpilih');

        let modeHapusAktif = false;

        function updateStatus() {
            const terpilih = document.querySelectorAll('.cb-item:checked').length;
            if (jumlahDipilih) {
                jumlahDipilih.textContent = terpilih + ' dipilih';
            }
            if (btnHapusTerpilih) {
                btnHapusTerpilih.disabled = (terpilih === 0);
            }
        }

        if (btnModeHapus) {
            btnModeHapus.addEventListener('click', function () {
                modeHapusAktif = !modeHapusAktif;
                if (modeHapusAktif) {
                    toolbarBulk.classList.remove('d-none');
                    cbWrappers.forEach(w => w.classList.remove('d-none'));
                    btnModeHapus.classList.replace('btn-outline-danger', 'btn-secondary');
                    btnModeHapus.textContent = '✕ Tutup Mode Pilih';
                } else {
                    toolbarBulk.classList.add('d-none');
                    cbWrappers.forEach(w => w.classList.add('d-none'));
                    cbItems.forEach(cb => cb.checked = false);
                    btnModeHapus.classList.replace('btn-secondary', 'btn-outline-danger');
                    btnModeHapus.textContent = '☑ Pilih & Hapus Riwayat';
                    updateStatus();
                }
            });
        }

        cbItems.forEach(cb => {
            cb.addEventListener('change', updateStatus);
        });

        if (btnPilihSemua) {
            btnPilihSemua.addEventListener('click', function () {
                cbItems.forEach(cb => cb.checked = true);
                updateStatus();
            });
        }

        if (btnBatalSemua) {
            btnBatalSemua.addEventListener('click', function () {
                cbItems.forEach(cb => cb.checked = false);
                updateStatus();
            });
        }
    });
</script>
@endsection

