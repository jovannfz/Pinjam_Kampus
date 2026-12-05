@extends('layouts.staf')
@section('title', 'Status Sarana')

@section('content')
<div class="beranda">

    <section class="katalog-hero">
        <div class="container">
            <h1>Status Sarana</h1>
            <p>Kelola dan perbarui status ketersediaan setiap ruangan dan inventaris kampus.</p>
        </div>
    </section>

    <div class="container katalog">

        @if (session('sukses'))
            <div class="alert alert-success mb-4">{{ session('sukses') }}</div>
        @endif

        {{-- Filter & Pencarian Sarana --}}
        <div class="katalog-bar mb-4">
            <div class="katalog-filter flex-wrap">
                <button type="button" class="chip chip-filter active" data-kategori="semua" data-status="semua">Semua</button>
                <button type="button" class="chip chip-filter" data-kategori="Ruangan" data-status="semua">Ruangan</button>
                <button type="button" class="chip chip-filter" data-kategori="Inventaris" data-status="semua">Inventaris</button>
                <button type="button" class="chip chip-filter" data-kategori="semua" data-status="Tersedia">
                    <span class="d-inline-block rounded-circle bg-success me-1" style="width: 8px; height: 8px;"></span> Tersedia
                </button>
                <button type="button" class="chip chip-filter" data-kategori="semua" data-status="Dipinjam">
                    <span class="d-inline-block rounded-circle bg-warning me-1" style="width: 8px; height: 8px;"></span> Sedang Dipinjam
                </button>
                <button type="button" class="chip chip-filter" data-kategori="semua" data-status="Dalam Perawatan">
                    <span class="d-inline-block rounded-circle bg-danger me-1" style="width: 8px; height: 8px;"></span> Dalam Perawatan
                </button>
            </div>

            <div class="katalog-kanan">
                <div class="katalog-cari-wrap position-relative">
                    <span class="katalog-cari-ikon position-absolute top-50 start-0 translate-middle-y ps-3 text-muted" style="pointer-events:none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.099zm-5.242 1.156a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z"/>
                        </svg>
                    </span>
                    <input type="search" id="cariSarana" class="form-control katalog-cari ps-5" placeholder="Cari sarana…">
                </div>
            </div>
        </div>

        <div class="row g-4" id="daftarSarana">
            @forelse ($ruangan as $r)
                <div class="col-12 col-md-6 col-lg-4 item-sarana"
                     data-kategori="{{ $r['kategori'] }}"
                     data-status="{{ $r['status'] }}"
                     data-nama="{{ strtolower($r['nama']) }}">
                    <div class="kartu-sarana">
                        <div class="gambar {{ $r['gambar'] ? '' : 'kosong' }}">
                            @if ($r['gambar'])
                                <img src="{{ $r['gambar'] }}" alt="{{ $r['nama'] }}" loading="lazy">
                            @else
                                <span>{{ $r['nama'] }}</span>
                            @endif
                        </div>
                        <div class="isi">
                            <div class="kartu-atas">
                                <span class="kategori">{{ $r['kategori'] }}</span>
                                <span class="kartu-status-badge {{ $r['status_badge_kelas'] }}">{{ $r['status_label'] }}</span>
                            </div>
                            <h5>{{ $r['nama'] }}</h5>
                            <p>{{ $r['deskripsi'] }}</p>

                            @if (!empty($r['lokasi']) || !empty($r['kapasitas']) || !empty($r['jam']))
                                <ul class="kartu-detail">
                                    @if (!empty($r['lokasi']))
                                        <li><span class="kartu-detail-label">Lokasi</span>{{ $r['lokasi'] }}</li>
                                    @endif
                                    @if (!empty($r['kapasitas']))
                                        <li><span class="kartu-detail-label">Kapasitas</span>{{ $r['kapasitas'] }}</li>
                                    @endif
                                    @if (!empty($r['jam']))
                                        <li><span class="kartu-detail-label">Jam layanan</span>{{ $r['jam'] }}</li>
                                    @endif
                                </ul>
                            @endif

                            @if (!empty($r['fasilitas']))
                                <div class="kartu-fasilitas-wrap">
                                    <div class="kartu-fasilitas-judul">Fasilitas</div>
                                    <ul class="kartu-fasilitas-list">
                                        @foreach ($r['fasilitas'] as $f)
                                            <li>{{ $f }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- Catatan (jika ada) --}}
                            @if (!empty($r['catatan']))
                                <div class="small text-muted fst-italic border-start border-2 ps-2 mb-3">
                                    {{ $r['catatan'] }}
                                </div>
                            @endif

                            {{-- Tombol ubah status & edit sarana --}}
                            <div class="bawah">
                                <button type="button"
                                    class="btn btn-ub"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalStatus{{ $r['id'] }}">
                                    Edit Sarana
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Modal Edit Sarana Lengkap --}}
                    <div class="modal fade" id="modalStatus{{ $r['id'] }}" tabindex="-1"
                         aria-labelledby="labelModal{{ $r['id'] }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content rounded-4 border-0 shadow">
                                <form method="POST" action="/staf/ruangan/{{ $r['id'] }}/status" enctype="multipart/form-data">
                                    @csrf

                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold" id="labelModal{{ $r['id'] }}">
                                            Edit Sarana — {{ $r['nama'] }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>

                                    <div class="modal-body py-4 px-4">
                                        <div class="row g-3">
                                            {{-- Status Ketersediaan --}}
                                            <div class="col-12">
                                                <label class="form-label fw-bold mb-2">Status Ketersediaan</label>
                                                <div class="row g-2">
                                                    <div class="col-md-4">
                                                        <input type="radio" class="btn-check" name="status_ruangan" id="status_{{ $r['id'] }}_0" value="Tersedia" {{ $r['status'] === 'Tersedia' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-success w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-semibold rounded-3" for="status_{{ $r['id'] }}_0">
                                                            <span class="d-inline-block rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
                                                            Tersedia
                                                        </label>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="radio" class="btn-check" name="status_ruangan" id="status_{{ $r['id'] }}_1" value="Dipinjam" {{ $r['status'] === 'Dipinjam' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-warning w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-semibold rounded-3 text-dark" for="status_{{ $r['id'] }}_1">
                                                            <span class="d-inline-block rounded-circle bg-warning" style="width: 8px; height: 8px;"></span>
                                                            Sedang Dipinjam
                                                        </label>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="radio" class="btn-check" name="status_ruangan" id="status_{{ $r['id'] }}_2" value="Dalam Perawatan" {{ $r['status'] === 'Dalam Perawatan' ? 'checked' : '' }}>
                                                        <label class="btn btn-outline-danger w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-semibold rounded-3" for="status_{{ $r['id'] }}_2">
                                                            <span class="d-inline-block rounded-circle bg-danger" style="width: 8px; height: 8px;"></span>
                                                            Dalam Perawatan
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Catatan Status --}}
                                            <div class="col-12">
                                                <label for="catatan_{{ $r['id'] }}" class="form-label fw-bold mb-1">
                                                    Catatan Status <span class="fw-normal text-muted">(opsional)</span>
                                                </label>
                                                <input type="text" name="catatan_status" id="catatan_{{ $r['id'] }}"
                                                       maxlength="255" class="form-control" value="{{ $r['catatan'] }}">
                                            </div>

                                            {{-- Foto Sarana --}}
                                            <div class="col-12">
                                                <label class="form-label fw-bold mb-1">Foto Sarana</label>
                                                <div class="border rounded-3 p-3 bg-light d-flex align-items-center gap-3 flex-wrap">
                                                    @if (!empty($r['gambar']))
                                                        <div class="rounded-3 overflow-hidden border bg-white shadow-sm flex-shrink-0" style="width: 110px; height: 75px;">
                                                            <img src="{{ $r['gambar'] }}" alt="{{ $r['nama'] }}" class="w-100 h-100 object-fit-cover">
                                                        </div>
                                                    @else
                                                        <div class="rounded-3 border border-dashed bg-white d-flex align-items-center justify-content-center text-muted small flex-shrink-0" style="width: 110px; height: 75px;">
                                                            <span>Tanpa Foto</span>
                                                        </div>
                                                    @endif
                                                    <div class="flex-grow-1">
                                                        <input type="file" name="foto" id="foto_{{ $r['id'] }}" class="form-control" accept="image/jpeg,image/png,image/webp">
                                                        <div class="form-text text-muted small mt-1">Format gambar: JPG, PNG, atau WEBP. Maksimal 2MB.</div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Deskripsi --}}
                                            <div class="col-12">
                                                <label for="deskripsi_{{ $r['id'] }}" class="form-label fw-bold mb-1">Deskripsi</label>
                                                <textarea name="deskripsi" id="deskripsi_{{ $r['id'] }}" rows="3"
                                                          class="form-control">{{ $r['deskripsi'] }}</textarea>
                                            </div>

                                            {{-- Lokasi & Kapasitas --}}
                                            <div class="col-md-6">
                                                <label for="lokasi_{{ $r['id'] }}" class="form-label fw-bold mb-1">Lokasi</label>
                                                <input type="text" name="lokasi" id="lokasi_{{ $r['id'] }}"
                                                       class="form-control" value="{{ $r['lokasi'] }}">
                                            </div>

                                            <div class="col-md-6">
                                                <label for="kapasitas_{{ $r['id'] }}" class="form-label fw-bold mb-1">Kapasitas</label>
                                                <input type="text" name="kapasitas" id="kapasitas_{{ $r['id'] }}"
                                                       class="form-control" value="{{ $r['kapasitas'] }}">
                                            </div>

                                            {{-- Fasilitas --}}
                                            <div class="col-12">
                                                <label for="fasilitas_{{ $r['id'] }}" class="form-label fw-bold mb-1">Fasilitas</label>
                                                <input type="text" name="fasilitas" id="fasilitas_{{ $r['id'] }}"
                                                       class="form-control" value="{{ $r['fasilitas_teks'] }}">
                                                <div class="form-text text-muted small mt-1">Pisahkan setiap fasilitas dengan tanda koma (contoh: Proyektor, AC, Papan Tulis).</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="modal-footer border-0 pt-0 pb-4 px-4">
                                        <button type="button" class="btn btn-secondary px-4 py-2" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-ub px-4 py-2 fw-semibold">Simpan Perubahan</button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 border rounded-4 bg-white">
                    <p class="text-muted mb-0">Belum ada sarana.</p>
                </div>
            @endforelse
        </div>

        <div id="pesanKosongSarana" class="text-center py-5 border rounded-4 bg-white d-none mt-2 shadow-sm">
            <h5 class="fw-bold mb-1">Tidak ada sarana ditemukan</h5>
            <p class="text-muted mb-0">Tidak ada ruangan atau inventaris yang cocok dengan filter atau pencarian Anda.</p>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chips = document.querySelectorAll('.chip-filter');
        const items = document.querySelectorAll('.item-sarana');
        const inputCari = document.getElementById('cariSarana');
        const pesanKosong = document.getElementById('pesanKosongSarana');

        let kategoriAktif = 'semua';
        let statusAktif   = 'semua';

        function jalankanFilter() {
            const keyword = inputCari ? inputCari.value.trim().toLowerCase() : '';
            let totalTampil = 0;

            items.forEach(item => {
                const cocokKategori = (kategoriAktif === 'semua' || item.dataset.kategori === kategoriAktif);
                const cocokStatus   = (statusAktif === 'semua' || item.dataset.status === statusAktif);
                const cocokCari     = (keyword === '' || item.dataset.nama.includes(keyword));

                const tampil = cocokKategori && cocokStatus && cocokCari;
                item.classList.toggle('d-none', !tampil);

                if (tampil) {
                    totalTampil++;
                }
            });

            if (pesanKosong) {
                pesanKosong.classList.toggle('d-none', totalTampil > 0);
            }
        }

        chips.forEach(chip => {
            chip.addEventListener('click', function () {
                chips.forEach(c => c.classList.remove('active'));
                this.classList.add('active');

                kategoriAktif = this.dataset.kategori || 'semua';
                statusAktif   = this.dataset.status || 'semua';

                jalankanFilter();
            });
        });

        if (inputCari) {
            inputCari.addEventListener('input', jalankanFilter);
        }
    });
</script>
@endsection
