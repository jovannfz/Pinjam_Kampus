@extends('layouts.app')
@section('title', 'Pengajuan Peminjaman')

@section('content')
<div class="beranda">

    <section class="katalog-hero">
        <div class="container">
            <h1>Pengajuan Peminjaman</h1>
            <p>Pantau status pengajuan peminjaman Anda di sini.</p>
        </div>
    </section>

    <div class="container {{ $terkunci ? 'pengajuan' : 'katalog' }}">

        @if (session('sukses'))
            <div class="alert alert-success mb-3">{{ session('sukses') }}</div>
        @endif

        @if (! $terkunci)

            @php
                $jumlahSemua     = count($daftarPengajuan);
                $jumlahMenunggu  = collect($daftarPengajuan)->where('status', 'Menunggu')->count();
                $jumlahDisetujui = collect($daftarPengajuan)->whereIn('status', ['Disetujui', 'Menunggu Pengembalian', 'Selesai'])->count();
                $jumlahDitolak   = collect($daftarPengajuan)->where('status', 'Ditolak')->count();

                // Pesan kartu kosong per tab (selain "Semua")
                $pesanKosongTab = [
                    'Menunggu'  => 'Belum ada pengajuan yang berstatus Menunggu persetujuan.',
                    'Disetujui' => 'Belum ada pengajuan yang berstatus Disetujui.',
                    'Ditolak'   => 'Belum ada pengajuan yang berstatus Ditolak.',
                ];
            @endphp

            <div class="katalog-bar">
                <div class="katalog-filter">
                    <button class="chip active" data-filter="semua">Semua</button>
                    <button class="chip" data-filter="Menunggu">Menunggu</button>
                    <button class="chip" data-filter="Disetujui">Disetujui</button>
                    <button class="chip" data-filter="Ditolak">Ditolak</button>
                </div>
                @if ($jumlahSemua > 0)
                    <a href="/mahasiswa/katalog" class="btn btn-ub">Buat pengajuan</a>
                @endif
            </div>

            <div id="daftarPengajuan">
                @forelse ($daftarPengajuan as $p)
                    <div class="kartu-pengajuan border rounded-4 bg-white p-3 p-md-4 mb-3 shadow-sm" data-status="{{ $p['status'] }}" @if ($loop->first && session('sukses')) style="border-color: #1e2a8a !important;" @endif>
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
                            <div class="d-flex align-items-center gap-2">
                                @if ($p['status'] === 'Selesai')
                                    <span class="badge rounded-pill bg-success text-white px-3 py-2 fw-semibold">Disetujui</span>
                                @endif
                                <span class="badge rounded-pill {{ $p['status_kelas'] }} px-3 py-2 fw-semibold">{{ $p['status_label'] }}</span>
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

                        @if ($p['status'] === 'Ditolak')
                            <div class="alasan-penolakan-box small my-3">
                                <span class="fw-bold">Alasan penolakan:</span>
                                <span>{{ !empty($p['alasan_penolakan']) ? $p['alasan_penolakan'] : 'Tidak ada keterangan' }}</span>
                            </div>
                        @endif

                        <div class="small text-muted mt-3 pt-3 border-top">
                            <span>{{ $p['dibuat'] }}</span>
                        </div>
                    </div>
                @empty
                    <div id="kartuKosongSemua" class="text-center border rounded-4 bg-white py-4 py-md-5 px-4 mt-2">
                        <h4 class="fw-bold mb-2">Pilih ruangan atau inventaris dari katalog</h4>
                        <p class="text-muted mb-4">Pilih ruangan atau inventaris yang ingin Anda pinjam, lalu klik <strong>Ajukan</strong>.</p>
                        <a href="/mahasiswa/katalog" class="btn btn-ub">Buka katalog</a>
                    </div>
                @endforelse

                <div id="pesanFilter" class="text-center border rounded-4 bg-white py-4 py-md-5 px-4 mt-2 d-none">
                    <p class="text-muted mb-0" id="teksFilter"></p>
                </div>
            </div>

        @else

            @if ($errors->any())
                <div class="alert alert-danger form-kartu mb-3">Periksa kembali formulir di bawah.</div>
            @endif

            <style>
                .rekomen-bubble, .rekomen-nrp-bubble {
                    position: absolute;
                    z-index: 1060;
                    left: 10px;
                    top: calc(100% + 5px);
                    background: #1f1f23;
                    color: #ffffff;
                    border-radius: 8px;
                    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
                    padding: 4px;
                    min-width: 160px;
                    max-width: min(420px, calc(100% - 20px));
                    animation: rekomenFadeIn 0.15s ease-out;
                }
                .rekomen-bubble::before, .rekomen-nrp-bubble::before {
                    content: '';
                    position: absolute;
                    top: -6px;
                    left: 18px;
                    width: 0;
                    height: 0;
                    border-left: 6px solid transparent;
                    border-right: 6px solid transparent;
                    border-bottom: 6px solid #1f1f23;
                }
                .rekomen-item, .rekomen-nrp-item {
                    padding: 6px 10px;
                    border-radius: 6px;
                    cursor: pointer;
                    font-family: inherit;
                    font-size: 14px;
                    font-weight: 500;
                    letter-spacing: 0.3px;
                    color: #ffffff;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 10px;
                    transition: background 0.12s ease;
                }
                .rekomen-item:hover, .rekomen-item:focus,
                .rekomen-nrp-item:hover, .rekomen-nrp-item:focus {
                    background-color: #383842;
                    color: #ffffff;
                }
                .rekomen-teks {
                    overflow: hidden;
                    text-overflow: ellipsis;
                    white-space: nowrap;
                    flex: 1 1 auto;
                    min-width: 0;
                }
                .rekomen-hapus {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    width: 20px;
                    height: 20px;
                    font-size: 16px;
                    line-height: 1;
                    color: #9898a0;
                    border-radius: 4px;
                    cursor: pointer;
                    flex: 0 0 auto;
                    transition: color 0.15s, background-color 0.15s;
                }
                .rekomen-hapus:hover {
                    color: #ff5b52;
                    background-color: rgba(255, 91, 82, 0.2);
                }
                @keyframes rekomenFadeIn {
                    from { opacity: 0; transform: translateY(-4px); }
                    to { opacity: 1; transform: translateY(0); }
                }
            </style>

            <form method="post" action="/mahasiswa/pengajuan" class="form-kartu" novalidate>
                @csrf

                <input type="hidden" name="jenis" value="{{ $jenis }}">

                <div class="kartu-sarana mb-4">
                    <div class="gambar {{ $infoDipilih['gambar'] ?? null ? '' : 'kosong' }}">
                        @if (!empty($infoDipilih['gambar']))
                            <img src="{{ asset($infoDipilih['gambar']) }}" alt="{{ $ruanganDipilih ?? $inventarisDipilih }}">
                        @else
                            <span>{{ $ruanganDipilih ?? $inventarisDipilih }}</span>
                        @endif
                    </div>
                    <div class="isi">
                        <span class="kategori">{{ $jenis === 'ruangan' ? 'Ruangan' : 'Inventaris' }}</span>
                        <h5>{{ $ruanganDipilih ?? $inventarisDipilih }}</h5>
                        @if ($deskripsiDipilih)
                            <p>{{ $deskripsiDipilih }}</p>
                        @endif

                        @if (!empty($infoDipilih['lokasi']) || !empty($infoDipilih['kapasitas']))
                            <ul class="kartu-detail">
                                @if (!empty($infoDipilih['lokasi']))
                                    <li><span class="kartu-detail-label">Lokasi</span>{{ $infoDipilih['lokasi'] }}</li>
                                @endif
                                @if (!empty($infoDipilih['kapasitas']))
                                    <li><span class="kartu-detail-label">Kapasitas</span>{{ $infoDipilih['kapasitas'] }}</li>
                                @endif
                            </ul>
                        @endif

                        @if (!empty($infoDipilih['fasilitas']))
                            <div class="kartu-fasilitas-wrap">
                                <div class="kartu-fasilitas-judul">Fasilitas</div>
                                <ul class="kartu-fasilitas-list">
                                    @foreach ($infoDipilih['fasilitas'] as $f)
                                        <li>{{ $f }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>

                @if ($jenis === 'ruangan')
                    <input type="hidden" name="ruangan" value="{{ $ruanganDipilih }}">
                    @error('ruangan')<div class="text-danger small mb-3">{{ $message }}</div>@enderror
                @else
                    <input type="hidden" name="inventaris" value="{{ $inventarisDipilih }}">
                    @error('inventaris')<div class="text-danger small mb-3">{{ $message }}</div>@enderror

                    <div class="mb-3">
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input type="number" name="jumlah" id="jumlah" min="1" max="100" value="{{ old('jumlah', 1) }}" class="form-control @error('jumlah') is-invalid @enderror">
                        <div id="error_jumlah" class="text-danger small mt-1 @error('jumlah') @else d-none @enderror">
                            @error('jumlah'){{ $message }}@enderror
                        </div>
                    </div>
                @endif

                {{-- Jadwal Terpakai --}}
                <div id="panelJadwal" class="card border rounded-3 p-3 mb-4 bg-light-subtle d-none">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" class="text-primary" style="flex-shrink:0">
                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM2 2a1 1 0 0 0-1 1v1h14V3a1 1 0 0 0-1-1H2zm13 3H1v9a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V5z"/>
                        </svg>
                        <span class="fw-semibold small text-dark" id="judulJadwal"></span>
                    </div>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-1" id="isiJadwal" style="max-height:180px;overflow-y:auto;"></ul>
                </div>

                <div class="mb-3">
                    <label for="nama_peminjam" class="form-label">Nama</label>
                    <div class="position-relative">
                        <input type="text" name="nama_peminjam" id="nama_peminjam" value="{{ old('nama_peminjam') }}" autocomplete="off" class="form-control @error('nama_peminjam') is-invalid @enderror">
                        <div id="popup_rekomen_nama" class="rekomen-bubble d-none">
                            <div id="list_rekomen_nama_items"></div>
                        </div>
                    </div>
                    <div id="error_nama" class="text-danger small mt-1 @error('nama_peminjam') @else d-none @enderror">
                        @error('nama_peminjam'){{ $message }}@else Nama tidak boleh mengandung angka.@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nrp" class="form-label">NRP</label>
                    <div class="position-relative">
                        <input type="text" name="nrp" id="nrp" value="{{ old('nrp') }}" maxlength="9" inputmode="numeric" pattern="\d{9}" autocomplete="off" list="list_nrp" class="form-control @error('nrp') is-invalid @enderror">
                        <datalist id="list_nrp">
                            @foreach ($riwayatNrp ?? [] as $itemNrp)
                                <option value="{{ $itemNrp }}"></option>
                            @endforeach
                        </datalist>
                        <div id="popup_rekomen_nrp" class="rekomen-nrp-bubble d-none">
                            <div id="list_rekomen_nrp_items"></div>
                        </div>
                    </div>
                    <div id="error_nrp" class="text-danger small mt-1 @error('nrp') @else d-none @enderror">
                        @error('nrp'){{ $message }}@else NRP harus berupa angka.@enderror
                    </div>
                </div>

                {{-- Tabel jadwal: Peminjaman | Pengembalian | Keterangan --}}
                <div class="mb-3 table-responsive">
                    <table class="table table-bordered text-center align-middle mb-0 tabel-jadwal">
                        <thead>
                            <tr>
                                <th colspan="2" class="bg-light">Peminjaman</th>
                                <th colspan="2" class="bg-light">Pengembalian</th>
                            </tr>
                            <tr>
                                <th class="fw-normal small text-nowrap">Hari / Tanggal</th>
                                <th class="fw-normal small">Jam</th>
                                <th class="fw-normal small text-nowrap">Hari / Tanggal</th>
                                <th class="fw-normal small">Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                                        min="{{ now()->toDateString() }}"
                                        max="{{ now()->addYear()->format('Y-12-31') }}"
                                        value="{{ old('tanggal_pinjam') }}"
                                        class="form-control form-control-sm @error('tanggal_pinjam') is-invalid @enderror">
                                    <div id="label_tanggal_pinjam" class="small text-muted mt-1 fst-italic"></div>
                                    <div id="error_tanggal_pinjam" class="text-danger small mt-1 @error('tanggal_pinjam') @else d-none @enderror">
                                        @error('tanggal_pinjam'){{ $message }}@enderror
                                    </div>
                                </td>
                                <td>
                                    <input type="time" name="jam_mulai" id="jam_mulai"
                                        min="08:00" max="22:00"
                                        value="{{ old('jam_mulai') }}"
                                        class="form-control form-control-sm @error('jam_mulai') is-invalid @enderror">
                                    <div id="error_jam_mulai" class="text-danger small mt-1 @error('jam_mulai') @else d-none @enderror">
                                        @error('jam_mulai'){{ $message }}@enderror
                                    </div>
                                </td>
                                <td>
                                    <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                                        min="{{ now()->toDateString() }}"
                                        max="{{ now()->addYear()->format('Y-12-31') }}"
                                        value="{{ old('tanggal_kembali') }}"
                                        class="form-control form-control-sm @error('tanggal_kembali') is-invalid @enderror">
                                    <div id="label_tanggal_kembali" class="small text-muted mt-1 fst-italic"></div>
                                    <div id="error_tanggal_kembali" class="text-danger small mt-1 @error('tanggal_kembali') @else d-none @enderror">
                                        @error('tanggal_kembali'){{ $message }}@enderror
                                    </div>
                                </td>
                                <td>
                                    <input type="time" name="jam_selesai" id="jam_selesai"
                                        min="08:00" max="22:00"
                                        value="{{ old('jam_selesai') }}"
                                        class="form-control form-control-sm @error('jam_selesai') is-invalid @enderror">
                                    <div id="error_jam_selesai" class="text-danger small mt-1 @error('jam_selesai') @else d-none @enderror">
                                        @error('jam_selesai'){{ $message }}@enderror
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="hasilCek" class="alert d-none mb-3" role="alert"></div>


                <div class="mb-4">
                    <label for="ukm" class="form-label">UKM / Organisasi</label>
                    <select name="ukm" id="ukm" class="form-select @error('ukm') is-invalid @enderror" onchange="toggleUkmLainnya(this.value)">
                        <option value="" disabled {{ old('ukm') ? '' : 'selected' }}>-- Pilih UKM / Organisasi --</option>
                        @foreach (['BEM (Badan Eksekutif Mahasiswa)', 'BYTE (Basketball Society Team)', 'FCU (Futsal Club UBHINUS)', 'HIC (Hardware Interactive Club)', 'HIMPERIAL', 'IMAKRISKA (Ikatan Mahasiswa & Kristen Katolik)', 'ISI (Ikatan Studi Islam)', 'KE (Kepak Elang)', 'KOMPENI (Komunitas Mahasiswa Pecinta Seni)', 'Lainnya'] as $ukm)
                            <option value="{{ $ukm }}" {{ old('ukm') === $ukm ? 'selected' : '' }}>{{ $ukm }}</option>
                        @endforeach
                    </select>
                    <div id="error_ukm" class="text-danger small mt-1 @error('ukm') @else d-none @enderror">
                        @error('ukm'){{ $message }}@enderror
                    </div>
                </div>

                <div class="mb-4 {{ old('ukm') === 'Lainnya' ? '' : 'd-none' }}" id="wrapUkmLainnya">
                    <label for="ukm_lainnya" class="form-label">Nama UKM / Organisasi</label>
                    <input type="text" name="ukm_lainnya" id="ukm_lainnya" value="{{ old('ukm_lainnya') }}" class="form-control @error('ukm_lainnya') is-invalid @enderror">
                    <div id="error_ukm_lainnya" class="text-danger small mt-1 @error('ukm_lainnya') @else d-none @enderror">
                        @error('ukm_lainnya'){{ $message }}@enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label for="keperluan" class="form-label">Keperluan</label>
                    <textarea name="keperluan" id="keperluan" rows="4" maxlength="200" class="form-control @error('keperluan') is-invalid @enderror">{{ old('keperluan') }}</textarea>
                    <div class="d-flex justify-content-between mt-1">
                        <div id="error_keperluan" class="text-danger small @error('keperluan') @else d-none @enderror">
                            @error('keperluan'){{ $message }}@enderror
                        </div>
                        <small class="text-muted" id="hitungKeperluan">0 / 200</small>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="/mahasiswa/katalog" class="btn btn-ub-outline">Kembali ke katalog</a>
                    <button type="submit" class="btn btn-ub">Kirim pengajuan</button>
                </div>
            </form>

        @endif

    </div>

    @include('components.prosedur-peminjaman')

</div>

@if (! $terkunci)
<script>
    const chips           = document.querySelectorAll('[data-filter]');
    const kartu           = document.querySelectorAll('.kartu-pengajuan');
    const pesan           = document.getElementById('pesanFilter');
    const teksFilter      = document.getElementById('teksFilter');
    const kartuKosongSemua = document.getElementById('kartuKosongSemua');

    // Peta pesan kosong per status tab (selain "Semua")
    const pesanKosong = @json($pesanKosongTab);

    function applyFilter(filter) {
        // Hitung kartu yang cocok dengan filter
        let terlihat = 0;
        kartu.forEach(k => {
            let cocok = false;
            if (filter === 'semua') {
                cocok = true;
            } else if (filter === 'Disetujui') {
                // Tab Disetujui menampilkan yang Disetujui, Menunggu Pengembalian, dan Selesai
                cocok = ['Disetujui', 'Menunggu Pengembalian', 'Selesai'].includes(k.dataset.status);
            } else {
                cocok = k.dataset.status === filter;
            }

            k.style.display = cocok ? '' : 'none';
            if (cocok) terlihat++;
        });

        if (filter === 'semua') {
            // Tab "Semua": tampilkan kembali kartu kosong bawaan (jika tidak ada pengajuan)
            if (kartuKosongSemua) kartuKosongSemua.style.display = '';
            if (pesan) pesan.classList.add('d-none');
        } else {
            // Tab selain "Semua": sembunyikan kartu kosong bawaan,
            // tampilkan pesan per-tab jika tidak ada kartu yang cocok
            if (kartuKosongSemua) kartuKosongSemua.style.display = 'none';
            if (pesan) {
                if (terlihat === 0) {
                    if (teksFilter) teksFilter.textContent = pesanKosong[filter] ?? 'Belum ada pengajuan dengan status ini.';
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
@endif

@if ($terkunci)
<script>
    // Hari otomatis: tampilkan nama hari lengkap saat tanggal dipilih
    const hariId = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    const bulanId = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

    function tanggalLengkap(val) {
        if (!val || val.length !== 10) return false;
        const parts = val.split('-');
        if (parts.length !== 3) return false;
        const thn = parseInt(parts[0], 10);
        const bln = parseInt(parts[1], 10);
        const tgl = parseInt(parts[2], 10);
        if (isNaN(thn) || thn < 2000 || thn > 2100) return false;
        if (isNaN(bln) || bln < 1 || bln > 12) return false;
        if (isNaN(tgl) || tgl < 1 || tgl > 31) return false;
        const d = new Date(val + 'T00:00:00');
        return !isNaN(d.getTime());
    }

    function formatHariTeks(nilaiTanggal) {
        if (!tanggalLengkap(nilaiTanggal)) return '';
        const d = new Date(nilaiTanggal + 'T00:00:00');
        return hariId[d.getDay()] + ', ' + d.getDate() + ' ' + bulanId[d.getMonth()] + ' ' + d.getFullYear();
    }

    function formatHari(nilaiTanggal, elLabel) {
        if (!elLabel) return;
        elLabel.textContent = formatHariTeks(nilaiTanggal);
    }

    const lblTglPinjam   = document.getElementById('label_tanggal_pinjam');
    const lblTglKembali  = document.getElementById('label_tanggal_kembali');

    // ── Elemen Input & Error ──
    const namaInput = document.getElementById('nama_peminjam');
    const namaError = document.getElementById('error_nama');
    const nrpInput = document.getElementById('nrp');
    const nrpError = document.getElementById('error_nrp');
    const jumlahInput = document.getElementById('jumlah');
    const jumlahError = document.getElementById('error_jumlah');
    const ukmSelect = document.getElementById('ukm');
    const ukmError = document.getElementById('error_ukm');
    const ukmLainnyaInput = document.getElementById('ukm_lainnya');
    const ukmLainnyaError = document.getElementById('error_ukm_lainnya');
    const keperluanEl = document.getElementById('keperluan');
    const keperluanError = document.getElementById('error_keperluan');
    const hitungEl = document.getElementById('hitungKeperluan');

    const form = document.querySelector('form.form-kartu');
    const tglPinjam = document.getElementById('tanggal_pinjam');
    const tglKembali = document.getElementById('tanggal_kembali');
    const elJamMulai = document.getElementById('jam_mulai');
    const elJamSelesai = document.getElementById('jam_selesai');
    const hasil = document.getElementById('hasilCek');
    const panel = document.getElementById('panelJadwal');
    const judul = document.getElementById('judulJadwal');
    const isi = document.getElementById('isiJadwal');
    const kirim = form.querySelector('button[type="submit"]');

    let timer = null;
    let urut = 0;
    let statusBentrok = false;
    let pesanBentrok = '';
    let jadwalTerpakaiList = [];

    // ── 1. Validasi Nama ──
    function validasiNama(tampilkan = true, isSubmit = false) {
        if (!namaInput) return true;
        const val = namaInput.value.trim();
        let error = '';

        if (isSubmit && !val) {
            error = 'Nama harus diisi.';
        } else if (val && /\d/.test(val)) {
            error = 'Nama tidak boleh mengandung angka.';
        } else if (val && val.length > 100) {
            error = 'Nama maksimal 100 karakter.';
        }

        if (tampilkan) {
            if (error) {
                namaInput.classList.add('is-invalid');
                if (namaError) {
                    namaError.textContent = error;
                    namaError.classList.remove('d-none');
                }
            } else {
                namaInput.classList.remove('is-invalid');
                if (namaError) {
                    namaError.textContent = '';
                    namaError.classList.add('d-none');
                }
            }
        }
        return !error;
    }

    // ── Rekomendasi Nama ──
    const popupRekomenNama = document.getElementById('popup_rekomen_nama');
    const listRekomenNamaItems = document.getElementById('list_rekomen_nama_items');
    const serverNama = @json($riwayatNama ?? []);
    const serverMapNamaNrp = @json($riwayatMapNamaNrp ?? []);

    function ambilDaftarRiwayatNama() {
        let riwayat = [];
        let deleted = [];
        try {
            const raw = localStorage.getItem('pinjam_kampus_riwayat_nama');
            if (raw) riwayat = JSON.parse(raw);
        } catch (e) {}
        if (!Array.isArray(riwayat)) riwayat = [];

        try {
            const rawDel = localStorage.getItem('pinjam_kampus_riwayat_nama_deleted');
            if (rawDel) deleted = JSON.parse(rawDel);
        } catch (e) {}
        if (!Array.isArray(deleted)) deleted = [];

        // Bersihkan entri lama jika melebihi 100 karakter, ada angka, atau sudah disilang (dihapus)
        riwayat = riwayat.filter(n => typeof n === 'string' && n.trim().length >= 2 && n.trim().length <= 100 && !/\d/.test(n) && !deleted.includes(n.trim()));

        // Masukkan nama dari riwayat yang pernah disubmit di database/server
        serverNama.forEach(n => {
            if (typeof n === 'string') {
                const clean = n.trim();
                if (clean.length >= 2 && clean.length <= 100 && !/\d/.test(clean) && !deleted.includes(clean) && !riwayat.includes(clean)) {
                    riwayat.push(clean);
                }
            }
        });

        const wasCleared = localStorage.getItem('pinjam_kampus_riwayat_nama_cleared');
        if (riwayat.length === 0 && !wasCleared && !deleted.includes("Jovan Ni'am Fairuz Zaky")) {
            riwayat.push("Jovan Ni'am Fairuz Zaky");
        }

        return riwayat;
    }

    function simpanNamaKeRiwayat(namaVal) {
        if (!namaVal || !namaVal.trim()) return;
        const clean = namaVal.trim();
        // Cegah penyimpanan jika melebihi 100 karakter, ada angka, atau terlalu pendek
        if (clean.length < 2 || clean.length > 100 || /\d/.test(clean)) return;

        try {
            let riwayat = ambilDaftarRiwayatNama();
            const idx = riwayat.indexOf(clean);
            if (idx !== -1) {
                riwayat.splice(idx, 1);
            }
            riwayat.unshift(clean);
            if (riwayat.length > 10) riwayat = riwayat.slice(0, 10);
            localStorage.setItem('pinjam_kampus_riwayat_nama', JSON.stringify(riwayat));
            localStorage.removeItem('pinjam_kampus_riwayat_nama_cleared');

            // Hapus dari blacklist deleted jika user submit kembali nama ini
            let deleted = [];
            try {
                const rawDel = localStorage.getItem('pinjam_kampus_riwayat_nama_deleted');
                if (rawDel) deleted = JSON.parse(rawDel);
            } catch (e) {}
            if (Array.isArray(deleted) && deleted.includes(clean)) {
                deleted = deleted.filter(d => d !== clean);
                localStorage.setItem('pinjam_kampus_riwayat_nama_deleted', JSON.stringify(deleted));
            }
        } catch (e) {}
    }

    function hapusNamaDariRiwayat(namaHapus) {
        try {
            let riwayat = ambilDaftarRiwayatNama();
            riwayat = riwayat.filter(n => n !== namaHapus);
            localStorage.setItem('pinjam_kampus_riwayat_nama', JSON.stringify(riwayat));

            // Simpan ke daftar nama yang dihapus (disilang) agar rekomendasi tidak muncul lagi
            let deleted = [];
            try {
                const rawDel = localStorage.getItem('pinjam_kampus_riwayat_nama_deleted');
                if (rawDel) deleted = JSON.parse(rawDel);
            } catch (e) {}
            if (!Array.isArray(deleted)) deleted = [];
            if (!deleted.includes(namaHapus)) {
                deleted.push(namaHapus);
                localStorage.setItem('pinjam_kampus_riwayat_nama_deleted', JSON.stringify(deleted));
            }

            // Hapus asosiasi nama-nrp terkait bila ada
            const mapRaw = localStorage.getItem('pinjam_kampus_map_nama_nrp');
            if (mapRaw) {
                let mapData = JSON.parse(mapRaw);
                delete mapData[namaHapus.toLowerCase()];
                localStorage.setItem('pinjam_kampus_map_nama_nrp', JSON.stringify(mapData));
            }
        } catch (e) {}

        bukaRekomenNama();
    }

    function bukaRekomenNama() {
        if (!popupRekomenNama || !listRekomenNamaItems || !namaInput) return;
        const riwayat = ambilDaftarRiwayatNama();
        const currentVal = namaInput.value.trim().toLowerCase();

        const filterList = currentVal
            ? riwayat.filter(n => n.toLowerCase().includes(currentVal))
            : riwayat;

        if (filterList.length === 0 || (filterList.length === 1 && filterList[0].toLowerCase() === currentVal)) {
            tutupRekomenNama();
            return;
        }

        listRekomenNamaItems.replaceChildren();
        filterList.forEach(n => {
            const item = document.createElement('div');
            item.className = 'rekomen-item';

            const teks = document.createElement('span');
            teks.className = 'rekomen-teks';
            teks.textContent = n;
            teks.title = n;

            const hapusBtn = document.createElement('span');
            hapusBtn.className = 'rekomen-hapus';
            hapusBtn.innerHTML = '&times;';
            hapusBtn.title = 'Hapus dari daftar rekomendasi';
            hapusBtn.setAttribute('aria-label', 'Hapus ' + n);

            hapusBtn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                e.stopPropagation();
                hapusNamaDariRiwayat(n);
            });
            hapusBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
            });

            item.appendChild(teks);
            item.appendChild(hapusBtn);

            item.addEventListener('mousedown', (e) => {
                if (e.target === hapusBtn || hapusBtn.contains(e.target)) return;
                e.preventDefault();
                pilihNama(n);
            });
            listRekomenNamaItems.appendChild(item);
        });

        popupRekomenNama.classList.remove('d-none');
    }

    function tutupRekomenNama() {
        if (popupRekomenNama) {
            popupRekomenNama.classList.add('d-none');
        }
    }

    function pilihNama(n) {
        if (!namaInput) return;
        namaInput.value = n;
        tutupRekomenNama();
        validasiNama(true, false);
        simpanNamaKeRiwayat(n);
        cobaRekomendasiNrpDariNama();
    }

    if (namaInput) {
        namaInput.addEventListener('focus', bukaRekomenNama);
        namaInput.addEventListener('click', bukaRekomenNama);
        namaInput.addEventListener('input', function () {
            cobaRekomendasiNrpDariNama();
            if (namaInput.classList.contains('is-invalid') || /\d/.test(this.value) || this.value.length > 100) {
                validasiNama(true, false);
            }
            bukaRekomenNama();
        });
        namaInput.addEventListener('change', function () {
            cobaRekomendasiNrpDariNama();
            validasiNama(true, false);
        });
        namaInput.addEventListener('blur', function () {
            setTimeout(tutupRekomenNama, 200);
            cobaRekomendasiNrpDariNama();
            const val = this.value.trim();
            if (val && validasiNama(false, false)) {
                simpanNamaKeRiwayat(val);
            }
        });
    }

    // ── Rekomendasi NRP ──
    const popupRekomenNrp = document.getElementById('popup_rekomen_nrp');
    const listRekomenNrpItems = document.getElementById('list_rekomen_nrp_items');
    const listNrp = document.getElementById('list_nrp');
    const serverNrp = @json($riwayatNrp ?? []);

    function ambilDaftarRiwayatNrp() {
        let riwayat = [];
        let deleted = [];
        try {
            const raw = localStorage.getItem('pinjam_kampus_riwayat_nrp');
            if (raw) riwayat = JSON.parse(raw);
        } catch (e) {}
        if (!Array.isArray(riwayat)) riwayat = [];

        try {
            const rawDel = localStorage.getItem('pinjam_kampus_riwayat_nrp_deleted');
            if (rawDel) deleted = JSON.parse(rawDel);
        } catch (e) {}
        if (!Array.isArray(deleted)) deleted = [];

        riwayat = riwayat.filter(n => typeof n === 'string' && /^\d{9}$/.test(n) && !deleted.includes(n));

        serverNrp.forEach(n => {
            const str = String(n).trim();
            if (/^\d{9}$/.test(str) && !deleted.includes(str) && !riwayat.includes(str)) {
                riwayat.push(str);
            }
        });

        const wasCleared = localStorage.getItem('pinjam_kampus_riwayat_nrp_cleared');
        if (riwayat.length === 0 && !wasCleared && !deleted.includes('251111015')) {
            riwayat.push('251111015');
        }

        return riwayat;
    }

    function simpanNrpKeRiwayat(nrpVal, namaVal) {
        if (!nrpVal || !/^\d{9}$/.test(nrpVal)) return;
        try {
            let riwayat = ambilDaftarRiwayatNrp();
            const idx = riwayat.indexOf(nrpVal);
            if (idx !== -1) {
                riwayat.splice(idx, 1);
            }
            riwayat.unshift(nrpVal);
            if (riwayat.length > 10) riwayat = riwayat.slice(0, 10);
            localStorage.setItem('pinjam_kampus_riwayat_nrp', JSON.stringify(riwayat));
            localStorage.removeItem('pinjam_kampus_riwayat_nrp_cleared');

            let deleted = [];
            try {
                const rawDel = localStorage.getItem('pinjam_kampus_riwayat_nrp_deleted');
                if (rawDel) deleted = JSON.parse(rawDel);
            } catch (e) {}
            if (Array.isArray(deleted) && deleted.includes(nrpVal)) {
                deleted = deleted.filter(d => d !== nrpVal);
                localStorage.setItem('pinjam_kampus_riwayat_nrp_deleted', JSON.stringify(deleted));
            }

            if (namaVal && namaVal.trim()) {
                const cleanNama = namaVal.trim();
                if (cleanNama.length <= 100 && !/\d/.test(cleanNama)) {
                    const mapRaw = localStorage.getItem('pinjam_kampus_map_nama_nrp');
                    let mapData = mapRaw ? JSON.parse(mapRaw) : {};
                    mapData[cleanNama.toLowerCase()] = nrpVal;
                    localStorage.setItem('pinjam_kampus_map_nama_nrp', JSON.stringify(mapData));
                }
            }
        } catch (e) {}

        sinkronDatalist();
    }

    function hapusNrpDariRiwayat(nrpHapus) {
        try {
            let riwayat = ambilDaftarRiwayatNrp();
            riwayat = riwayat.filter(n => n !== nrpHapus);
            localStorage.setItem('pinjam_kampus_riwayat_nrp', JSON.stringify(riwayat));

            let deleted = [];
            try {
                const rawDel = localStorage.getItem('pinjam_kampus_riwayat_nrp_deleted');
                if (rawDel) deleted = JSON.parse(rawDel);
            } catch (e) {}
            if (!Array.isArray(deleted)) deleted = [];
            if (!deleted.includes(nrpHapus)) {
                deleted.push(nrpHapus);
                localStorage.setItem('pinjam_kampus_riwayat_nrp_deleted', JSON.stringify(deleted));
            }
        } catch (e) {}

        sinkronDatalist();
        bukaRekomenNrp();
    }

    function sinkronDatalist() {
        if (!listNrp) return;
        const riwayat = ambilDaftarRiwayatNrp();
        listNrp.replaceChildren();
        riwayat.forEach(n => {
            const opt = document.createElement('option');
            opt.value = n;
            listNrp.appendChild(opt);
        });
    }

    function bukaRekomenNrp() {
        if (!popupRekomenNrp || !listRekomenNrpItems || !nrpInput) return;
        const riwayat = ambilDaftarRiwayatNrp();
        const currentVal = nrpInput.value.trim();

        const filterList = currentVal
            ? riwayat.filter(n => n.startsWith(currentVal))
            : riwayat;

        if (filterList.length === 0 || (filterList.length === 1 && filterList[0] === currentVal)) {
            tutupRekomenNrp();
            return;
        }

        listRekomenNrpItems.replaceChildren();
        filterList.forEach(n => {
            const item = document.createElement('div');
            item.className = 'rekomen-nrp-item';

            const teks = document.createElement('span');
            teks.className = 'rekomen-teks';
            teks.textContent = n;
            teks.title = n;

            const hapusBtn = document.createElement('span');
            hapusBtn.className = 'rekomen-hapus';
            hapusBtn.innerHTML = '&times;';
            hapusBtn.title = 'Hapus dari daftar rekomendasi';
            hapusBtn.setAttribute('aria-label', 'Hapus ' + n);

            hapusBtn.addEventListener('mousedown', (e) => {
                e.preventDefault();
                e.stopPropagation();
                hapusNrpDariRiwayat(n);
            });
            hapusBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
            });

            item.appendChild(teks);
            item.appendChild(hapusBtn);

            item.addEventListener('mousedown', (e) => {
                if (e.target === hapusBtn || hapusBtn.contains(e.target)) return;
                e.preventDefault();
                pilihNrp(n);
            });
            listRekomenNrpItems.appendChild(item);
        });

        popupRekomenNrp.classList.remove('d-none');
    }

    function tutupRekomenNrp() {
        if (popupRekomenNrp) {
            popupRekomenNrp.classList.add('d-none');
        }
    }

    function pilihNrp(n) {
        if (!nrpInput) return;
        nrpInput.value = n;
        tutupRekomenNrp();
        validasiNrp(true, false);
        simpanNrpKeRiwayat(n, namaInput ? namaInput.value : '');
        cobaRekomendasiNamaDariNrp(n);
    }

    function cobaRekomendasiNrpDariNama() {
        if (!namaInput || !nrpInput) return;
        const namaVal = namaInput.value.trim().toLowerCase();
        if (!namaVal) return;
        try {
            if (serverMapNamaNrp && serverMapNamaNrp[namaVal] && !nrpInput.value) {
                nrpInput.value = serverMapNamaNrp[namaVal];
                validasiNrp(true, false);
                return;
            }
            const mapRaw = localStorage.getItem('pinjam_kampus_map_nama_nrp');
            const mapData = mapRaw ? JSON.parse(mapRaw) : {};
            if (mapData[namaVal] && !nrpInput.value) {
                nrpInput.value = mapData[namaVal];
                validasiNrp(true, false);
                return;
            }
            if (namaVal.includes('jovan') && !nrpInput.value) {
                nrpInput.value = '251111015';
                validasiNrp(true, false);
            }
        } catch (e) {}
    }

    function cobaRekomendasiNamaDariNrp(nrpVal) {
        if (!namaInput || namaInput.value.trim() || !nrpVal) return;
        try {
            for (const [nm, nr] of Object.entries(serverMapNamaNrp || {})) {
                if (nr === nrpVal) {
                    namaInput.value = nm.split(' ').map(s => s.charAt(0).toUpperCase() + s.slice(1)).join(' ');
                    validasiNama(true, false);
                    return;
                }
            }
            const mapRaw = localStorage.getItem('pinjam_kampus_map_nama_nrp');
            const mapData = mapRaw ? JSON.parse(mapRaw) : {};
            for (const [nm, nr] of Object.entries(mapData)) {
                if (nr === nrpVal) {
                    namaInput.value = nm.split(' ').map(s => s.charAt(0).toUpperCase() + s.slice(1)).join(' ');
                    validasiNama(true, false);
                    return;
                }
            }
            if (nrpVal === '251111015' && !namaInput.value.trim()) {
                namaInput.value = "Jovan Ni'am Fairuz Zaky";
                validasiNama(true, false);
            }
        } catch (e) {}
    }

    // ── 2. Validasi NRP ──
    function validasiNrp(tampilkan = true, isSubmit = false) {
        if (!nrpInput) return true;
        const val = nrpInput.value.trim();
        let error = '';

        if (isSubmit && !val) {
            error = 'NRP harus diisi.';
        } else if (val && /\D/.test(val)) {
            error = 'NRP harus berupa angka.';
        } else if (isSubmit && val && val.length !== 9) {
            error = 'NRP harus berupa 9 digit angka.';
        }

        if (tampilkan) {
            if (error) {
                nrpInput.classList.add('is-invalid');
                if (nrpError) {
                    nrpError.textContent = error;
                    nrpError.classList.remove('d-none');
                }
            } else {
                nrpInput.classList.remove('is-invalid');
                if (nrpError) {
                    nrpError.textContent = '';
                    nrpError.classList.add('d-none');
                }
            }
        }
        return !error;
    }

    if (nrpInput) {
        nrpInput.addEventListener('focus', bukaRekomenNrp);
        nrpInput.addEventListener('click', bukaRekomenNrp);
        nrpInput.addEventListener('input', function () {
            if (nrpInput.classList.contains('is-invalid') || /\D/.test(this.value)) {
                validasiNrp(true, false);
            }
            bukaRekomenNrp();
        });
        nrpInput.addEventListener('blur', function () {
            setTimeout(tutupRekomenNrp, 200);
            if (this.value.trim()) {
                validasiNrp(true, false);
                if (this.value.trim().length === 9 && /^\d{9}$/.test(this.value.trim())) {
                    simpanNrpKeRiwayat(this.value.trim(), namaInput ? namaInput.value : '');
                    cobaRekomendasiNamaDariNrp(this.value.trim());
                }
            }
        });
    }

    document.addEventListener('click', function (e) {
        if (popupRekomenNrp && !popupRekomenNrp.contains(e.target) && e.target !== nrpInput) {
            tutupRekomenNrp();
        }
        if (popupRekomenNama && !popupRekomenNama.contains(e.target) && e.target !== namaInput) {
            tutupRekomenNama();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            tutupRekomenNama();
            tutupRekomenNrp();
        }
    });

    // ── 3. Validasi Jumlah (Inventaris) ──
    function validasiJumlah(tampilkan = true, isSubmit = false) {
        if (!jumlahInput) return true;
        const val = parseInt(jumlahInput.value, 10);
        let error = '';

        if (isSubmit && (!jumlahInput.value || isNaN(val) || val < 1)) {
            error = 'Jumlah minimal 1.';
        } else if (val > 100) {
            error = 'Jumlah maksimal 100.';
        }

        if (tampilkan) {
            if (error) {
                jumlahInput.classList.add('is-invalid');
                if (jumlahError) {
                    jumlahError.textContent = error;
                    jumlahError.classList.remove('d-none');
                }
            } else {
                jumlahInput.classList.remove('is-invalid');
                if (jumlahError) {
                    jumlahError.textContent = '';
                    jumlahError.classList.add('d-none');
                }
            }
        }
        return !error;
    }

    if (jumlahInput) {
        jumlahInput.addEventListener('input', () => validasiJumlah(true, false));
        jumlahInput.addEventListener('change', () => validasiJumlah(true, false));
    }

    // ── 4. Toggle & Validasi UKM ──
    function toggleUkmLainnya(val) {
        const wrap = document.getElementById('wrapUkmLainnya');
        const input = document.getElementById('ukm_lainnya');
        if (val === 'Lainnya') {
            wrap.classList.remove('d-none');
            input.required = true;
        } else {
            wrap.classList.add('d-none');
            input.required = false;
            input.value = '';
            if (input.classList.contains('is-invalid')) {
                input.classList.remove('is-invalid');
                if (ukmLainnyaError) {
                    ukmLainnyaError.textContent = '';
                    ukmLainnyaError.classList.add('d-none');
                }
            }
        }
        validasiUkm(true, false);
    }

    function validasiUkm(tampilkan = true, isSubmit = false) {
        if (!ukmSelect) return true;
        const val = ukmSelect.value;
        let errorUkm = '';
        let errorLainnya = '';

        if (isSubmit && !val) {
            errorUkm = 'Pilih UKM / Organisasi.';
        } else if (val === 'Lainnya' && ukmLainnyaInput) {
            const valLainnya = ukmLainnyaInput.value.trim();
            if (isSubmit && !valLainnya) {
                errorLainnya = 'Nama UKM / Organisasi harus diisi.';
            }
        }

        if (tampilkan) {
            if (errorUkm) {
                ukmSelect.classList.add('is-invalid');
                if (ukmError) {
                    ukmError.textContent = errorUkm;
                    ukmError.classList.remove('d-none');
                }
            } else {
                ukmSelect.classList.remove('is-invalid');
                if (ukmError) {
                    ukmError.textContent = '';
                    ukmError.classList.add('d-none');
                }
            }

            if (ukmLainnyaInput) {
                if (errorLainnya) {
                    ukmLainnyaInput.classList.add('is-invalid');
                    if (ukmLainnyaError) {
                        ukmLainnyaError.textContent = errorLainnya;
                        ukmLainnyaError.classList.remove('d-none');
                    }
                } else {
                    ukmLainnyaInput.classList.remove('is-invalid');
                    if (ukmLainnyaError) {
                        ukmLainnyaError.textContent = '';
                        ukmLainnyaError.classList.add('d-none');
                    }
                }
            }
        }

        return !errorUkm && !errorLainnya;
    }

    if (ukmSelect) {
        ukmSelect.addEventListener('change', () => validasiUkm(true, false));
    }
    if (ukmLainnyaInput) {
        ukmLainnyaInput.addEventListener('input', () => validasiUkm(true, false));
    }

    // ── 5. Counter & Validasi Keperluan ──
    if (keperluanEl && hitungEl) {
        function updateHitung() {
            hitungEl.textContent = keperluanEl.value.length + ' / 200';
        }
        updateHitung();
        keperluanEl.addEventListener('input', updateHitung);
    }

    function validasiKeperluan(tampilkan = true, isSubmit = false) {
        if (!keperluanEl) return true;
        const val = keperluanEl.value.trim();
        let error = '';

        if (isSubmit && !val) {
            error = 'Keperluan harus diisi.';
        } else if (isSubmit && val && val.length < 5) {
            error = 'Keperluan minimal 5 karakter.';
        }

        if (tampilkan) {
            if (error) {
                keperluanEl.classList.add('is-invalid');
                if (keperluanError) {
                    keperluanError.textContent = error;
                    keperluanError.classList.remove('d-none');
                }
            } else {
                keperluanEl.classList.remove('is-invalid');
                if (keperluanError) {
                    keperluanError.textContent = '';
                    keperluanError.classList.add('d-none');
                }
            }
        }

        return !error;
    }

    if (keperluanEl) {
        keperluanEl.addEventListener('input', function () {
            if (this.classList.contains('is-invalid')) {
                validasiKeperluan(true, false);
            }
        });
    }

    function nilai(nama) {
        const el = form.querySelector('[name="' + nama + '"]');
        return el && !el.disabled ? el.value : '';
    }

    // ── 6. Cek Bentrok Lokal ──
    function cekBentrokLokal() {
        const tp = nilai('tanggal_pinjam');
        const jm = nilai('jam_mulai');
        const js = nilai('jam_selesai');
        if (!tp || !jm || !js || !jadwalTerpakaiList.length) return null;

        const labelTgl = (lblTglPinjam ? lblTglPinjam.textContent.trim() : '') || formatHariTeks(tp);
        for (const j of jadwalTerpakaiList) {
            if (j.tanggal === labelTgl) {
                if (jm < j.selesai && js > j.mulai) {
                    return j;
                }
            }
        }
        return null;
    }

    function tampil(sarana, d) {
        judul.textContent = 'Jadwal terpakai ' + sarana;
        isi.replaceChildren();

        jadwalTerpakaiList = d.jadwal || [];

        // Hanya tampilkan panel jika sarana adalah A 1.1 dan terdapat jadwal terpakai
        if (sarana === 'A 1.1' && d.jadwal.length) {
            d.jadwal.forEach(j => {
                const li = document.createElement('li');
                li.className = 'd-flex align-items-center justify-content-between py-1 px-2 rounded bg-white border border-light-subtle small';
                li.innerHTML = '<span class="text-dark fw-medium">' + j.tanggal + '</span>' +
                               '<span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-semibold px-2 py-1">' + j.mulai + ' – ' + j.selesai + '</span>';
                isi.appendChild(li);
            });
            panel.classList.remove('d-none');
        } else {
            panel.classList.add('d-none');
        }

        hasil.classList.remove('alert-success', 'alert-danger');
        if (d.status === 'bentrok') {
            statusBentrok = true;
            pesanBentrok = d.pesan || 'Jadwal bentrok dengan peminjaman lain.';
            hasil.textContent = d.pesan;
            hasil.classList.add('alert-danger');
            hasil.classList.remove('d-none');

            // Khusus jadwal bentrok: validasi hanya muncul di kotak bawah (#hasilCek), tidak di bawah jam
            validasiJam(true, false);
        } else if (d.status === 'tersedia') {
            statusBentrok = false;
            pesanBentrok = '';
            hasil.textContent = d.pesan;
            hasil.classList.add('alert-success');
            hasil.classList.remove('d-none');
            validasiJam(true, false);
        } else {
            statusBentrok = false;
            pesanBentrok = '';
            hasil.classList.add('d-none');
        }
    }

    function perbaikiTahun(el) {
        if (!el || !el.value) return;
        const parts = el.value.split('-');
        if (parts[0] && parts[0].length > 4) {
            parts[0] = parts[0].slice(0, 4);
            el.value = parts.join('-');
        }
    }

    function tanggalValidTanpaError() {
        const tp = nilai('tanggal_pinjam');
        const tk = nilai('tanggal_kembali');
        if (!tp || !tk || tp.length !== 10 || tk.length !== 10) return false;
        const sekarang = new Date();
        const y = sekarang.getFullYear();
        const m = String(sekarang.getMonth() + 1).padStart(2, '0');
        const d = String(sekarang.getDate()).padStart(2, '0');
        const hariIni = `${y}-${m}-${d}`;
        const thnHariIni = y;
        const thnMaks = y + 1;

        const thnTp = parseInt(tp.split('-')[0], 10);
        const thnTk = parseInt(tk.split('-')[0], 10);
        if (isNaN(thnTp) || thnTp > thnMaks || thnTp < thnHariIni || tp < hariIni) return false;
        if (isNaN(thnTk) || thnTk > thnMaks || thnTk < thnHariIni || tk < hariIni) return false;
        if (tk < tp) return false;

        const d1 = new Date(tp + 'T00:00:00');
        const d2 = new Date(tk + 'T00:00:00');
        const selisihHari = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
        if (selisihHari > 14) return false;

        return true;
    }

    function perbaruiBatasKembali() {
        const tp = nilai('tanggal_pinjam');
        if (tp && tp.length === 10) {
            tglKembali.min = tp;
            const d14 = new Date(tp + 'T00:00:00');
            if (!isNaN(d14.getTime())) {
                d14.setDate(d14.getDate() + 14);
                const y14 = d14.getFullYear();
                const m14 = String(d14.getMonth() + 1).padStart(2, '0');
                const day14 = String(d14.getDate()).padStart(2, '0');
                tglKembali.max = `${y14}-${m14}-${day14}`;
            }
        }
    }

    // ── 7. Validasi Tanggal Pinjam ──
    function validasiPinjam(tampilkan = true, isSubmit = false) {
        const tp = nilai('tanggal_pinjam');
        const elTp = document.getElementById('tanggal_pinjam');
        const errTp = document.getElementById('error_tanggal_pinjam');

        const sekarang = new Date();
        const y = sekarang.getFullYear();
        const m = String(sekarang.getMonth() + 1).padStart(2, '0');
        const d = String(sekarang.getDate()).padStart(2, '0');
        const hariIni = `${y}-${m}-${d}`;
        const thnHariIni = y;
        const thnMaks = y + 1;

        let error = '';

        if (isSubmit && !tp) {
            error = 'Tanggal pinjam harus diisi.';
        } else if (tp) {
            const parts = tp.split('-');
            const thn = parseInt(parts[0], 10);
            if (parts[0].length !== 4 || isNaN(thn)) {
                if (isSubmit || tampilkan) {
                    error = 'Format tahun tidak valid.';
                }
            } else if (thn > thnMaks) {
                error = `Tahun maksimal ${thnMaks}.`;
            } else if (thn < thnHariIni || tp < hariIni) {
                error = 'Tanggal pinjam tidak boleh sebelum hari ini.';
            }
        }

        if (tampilkan) {
            if (error) {
                if (elTp) elTp.classList.add('is-invalid');
                if (errTp) {
                    errTp.textContent = error;
                    errTp.classList.remove('d-none');
                }
            } else {
                if (elTp) elTp.classList.remove('is-invalid');
                if (errTp) {
                    errTp.textContent = '';
                    errTp.classList.add('d-none');
                }
            }
        } else if (!error && elTp) {
            elTp.classList.remove('is-invalid');
            if (errTp) {
                errTp.textContent = '';
                errTp.classList.add('d-none');
            }
        }

        return !error;
    }

    // ── 8. Validasi Tanggal Kembali ──
    function validasiKembali(tampilkan = true, isSubmit = false) {
        const tp = nilai('tanggal_pinjam');
        const tk = nilai('tanggal_kembali');
        const elTk = document.getElementById('tanggal_kembali');
        const errTk = document.getElementById('error_tanggal_kembali');

        const sekarang = new Date();
        const y = sekarang.getFullYear();
        const m = String(sekarang.getMonth() + 1).padStart(2, '0');
        const d = String(sekarang.getDate()).padStart(2, '0');
        const hariIni = `${y}-${m}-${d}`;
        const thnHariIni = y;
        const thnMaks = y + 1;

        let error = '';

        if (isSubmit && !tk) {
            error = 'Tanggal kembali harus diisi.';
        } else if (tk) {
            const parts = tk.split('-');
            const thn = parseInt(parts[0], 10);
            if (parts[0].length !== 4 || isNaN(thn)) {
                if (isSubmit || tampilkan) {
                    error = 'Format tahun tidak valid.';
                }
            } else if (thn > thnMaks) {
                error = `Tahun maksimal ${thnMaks}.`;
            } else if (thn < thnHariIni || tk < hariIni) {
                error = 'Tanggal kembali tidak boleh sebelum hari ini.';
            } else if (tp && tk < tp) {
                error = 'Tanggal kembali tidak boleh sebelum tanggal pinjam.';
            } else if (tp && tk >= tp) {
                const d1 = new Date(tp + 'T00:00:00');
                const d2 = new Date(tk + 'T00:00:00');
                const selisihHari = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
                if (selisihHari > 14) {
                    error = 'Maksimal peminjaman 14 hari.';
                }
            }
        }

        if (tampilkan) {
            if (error) {
                if (elTk) elTk.classList.add('is-invalid');
                if (errTk) {
                    errTk.textContent = error;
                    errTk.classList.remove('d-none');
                }
            } else {
                if (elTk) elTk.classList.remove('is-invalid');
                if (errTk) {
                    errTk.textContent = '';
                    errTk.classList.add('d-none');
                }
            }
        } else if (!error && elTk) {
            elTk.classList.remove('is-invalid');
            if (errTk) {
                errTk.textContent = '';
                errTk.classList.add('d-none');
            }
        }

        return !error;
    }

    function validasiTanggal(tampilkan = true, isSubmit = false) {
        perbaikiTahun(tglPinjam);
        perbaikiTahun(tglKembali);
        const okP = validasiPinjam(tampilkan, isSubmit);
        const okK = validasiKembali(tampilkan, isSubmit);
        return okP && okK;
    }

    // ── 9. Validasi Jam ──
    function validasiJam(tampilkan = true, isSubmit = false) {
        const jm = nilai('jam_mulai');
        const js = nilai('jam_selesai');
        const elJm = document.getElementById('jam_mulai');
        const elJs = document.getElementById('jam_selesai');
        const errJm = document.getElementById('error_jam_mulai');
        const errJs = document.getElementById('error_jam_selesai');

        let errorMulai = '';
        let errorSelesai = '';

        // 1. Validasi Jam Mulai
        if (isSubmit && !jm) {
            errorMulai = 'Jam mulai harus diisi.';
        } else if (jm) {
            if (jm < '08:00') {
                errorMulai = 'Jam layanan minimal 08.00.';
            } else if (jm > '22:00') {
                errorMulai = 'Jam layanan maksimal 22.00.';
            }
        }

        // 2. Validasi Jam Selesai
        if (isSubmit && !js) {
            errorSelesai = 'Jam selesai harus diisi.';
        } else if (js) {
            if (js < '08:00') {
                errorSelesai = 'Jam layanan minimal 08.00.';
            } else if (js > '22:00') {
                errorSelesai = 'Maksimal pengembalian jam 22.00.';
            }
        }

        // 3. Validasi Relasi Jam Mulai & Jam Selesai
        if (jm && js && !errorMulai && !errorSelesai) {
            if (js <= jm) {
                errorSelesai = 'Jam selesai harus lebih besar dari jam mulai.';
            } else {
                const [h1, m1] = jm.split(':').map(Number);
                const [h2, m2] = js.split(':').map(Number);
                const diff = (h2 * 60 + m2) - (h1 * 60 + m1);
                if (diff < 60) {
                    errorSelesai = 'Durasi peminjaman minimal 1 jam.';
                }
            }
        }

        // 4. Deteksi Bentrok Jadwal (khusus bentrok: hanya tampil di kotak alert bawah, tidak di bawah jam)
        if (!errorMulai && !errorSelesai) {
            const konflikLokal = cekBentrokLokal();
            if (konflikLokal) {
                statusBentrok = true;
                pesanBentrok = 'A 1.1 sudah dipakai pada ' + konflikLokal.tanggal + ', pukul ' + konflikLokal.mulai + '–' + konflikLokal.selesai + '. Pilih tanggal atau jam lain.';
                if (hasil) {
                    hasil.textContent = pesanBentrok;
                    hasil.classList.remove('alert-success');
                    hasil.classList.add('alert-danger');
                    hasil.classList.remove('d-none');
                }
            } else {
                statusBentrok = false;
                pesanBentrok = '';
                if (hasil && hasil.classList.contains('alert-danger')) {
                    hasil.classList.remove('alert-danger');
                    hasil.classList.add('d-none');
                    hasil.textContent = '';
                }
            }
        } else {
            statusBentrok = false;
        }

        if (tampilkan) {
            if (errorMulai) {
                if (elJm) elJm.classList.add('is-invalid');
                if (errJm) {
                    errJm.textContent = errorMulai;
                    errJm.classList.remove('d-none');
                }
            } else {
                if (elJm) elJm.classList.remove('is-invalid');
                if (errJm) {
                    errJm.textContent = '';
                    errJm.classList.add('d-none');
                }
            }

            if (errorSelesai) {
                if (elJs) elJs.classList.add('is-invalid');
                if (errJs) {
                    errJs.textContent = errorSelesai;
                    errJs.classList.remove('d-none');
                }
            } else {
                if (elJs) elJs.classList.remove('is-invalid');
                if (errJs) {
                    errJs.textContent = '';
                    errJs.classList.add('d-none');
                }
            }
        }

        return !errorMulai && !errorSelesai && !statusBentrok;
    }

    async function cek() {
        const jenis = nilai('jenis');
        const sarana = jenis === 'ruangan' ? nilai('ruangan') : nilai('inventaris');

        if (!sarana) return;

        const tanggalValid = tanggalValidTanpaError();
        if (!tanggalValid) {
            hasil.classList.add('d-none');
        }

        const tp = tanggalValid ? nilai('tanggal_pinjam') : '';
        const tk = tanggalValid ? nilai('tanggal_kembali') : '';
        const jm = tanggalValid ? nilai('jam_mulai') : '';
        const js = tanggalValid ? nilai('jam_selesai') : '';

        const saya = ++urut;
        const q = new URLSearchParams({
            jenis: jenis,
            sarana: sarana,
            tanggal_pinjam: tp,
            tanggal_kembali: tk,
            jam_mulai: jm,
            jam_selesai: js,
            jumlah: nilai('jumlah') || 1
        });

        try {
            const res = await fetch('/mahasiswa/pengajuan/cek?' + q.toString(), { headers: { 'Accept': 'application/json' } });
            if (!res.ok || saya !== urut) return;
            tampil(sarana, await res.json());
        } catch (e) {
            // Abaikan: server tetap memvalidasi saat formulir dikirim.
        }
    }

    function jadwalkan() {
        clearTimeout(timer);
        timer = setTimeout(cek, 300);
    }

    if (tglPinjam) {
        tglPinjam.addEventListener('input', () => {
            perbaikiTahun(tglPinjam);
            formatHari(tglPinjam.value, lblTglPinjam);
            if (tglPinjam.value && tglPinjam.value.length === 10) {
                perbaruiBatasKembali();
            }
            if (tglPinjam.classList.contains('is-invalid')) {
                validasiPinjam(true, false);
            } else {
                validasiPinjam(false, false);
            }
        });

        tglPinjam.addEventListener('change', () => {
            perbaikiTahun(tglPinjam);
            formatHari(tglPinjam.value, lblTglPinjam);
            perbaruiBatasKembali();
            validasiPinjam(true, false);
            if (tglKembali && tglKembali.value) {
                validasiKembali(true, false);
            }
            validasiJam(true, false);
        });

        tglPinjam.addEventListener('blur', () => {
            validasiPinjam(true, false);
            if (tglKembali && tglKembali.value) {
                validasiKembali(true, false);
            }
        });
        formatHari(tglPinjam.value, lblTglPinjam);
    }

    if (tglKembali) {
        tglKembali.addEventListener('input', () => {
            perbaikiTahun(tglKembali);
            formatHari(tglKembali.value, lblTglKembali);
            if (tglKembali.classList.contains('is-invalid')) {
                validasiKembali(true, false);
            } else {
                validasiKembali(false, false);
            }
        });

        tglKembali.addEventListener('change', () => {
            perbaikiTahun(tglKembali);
            formatHari(tglKembali.value, lblTglKembali);
            validasiKembali(true, false);
            validasiJam(true, false);
        });

        tglKembali.addEventListener('blur', () => {
            validasiKembali(true, false);
        });
        formatHari(tglKembali.value, lblTglKembali);
    }

    if (elJamMulai) {
        elJamMulai.addEventListener('input', () => {
            const konflik = cekBentrokLokal();
            if (konflik) {
                statusBentrok = true;
                pesanBentrok = 'A 1.1 sudah dipakai pada ' + konflik.tanggal + ', pukul ' + konflik.mulai + '–' + konflik.selesai + '. Pilih tanggal atau jam lain.';
                hasil.textContent = pesanBentrok;
                hasil.classList.remove('alert-success');
                hasil.classList.add('alert-danger');
                hasil.classList.remove('d-none');
            } else {
                statusBentrok = false;
            }
            validasiJam(true, false);
        });
        elJamMulai.addEventListener('change', () => {
            validasiJam(true, false);
        });
    }

    if (elJamSelesai) {
        elJamSelesai.addEventListener('input', () => {
            const konflik = cekBentrokLokal();
            if (konflik) {
                statusBentrok = true;
                pesanBentrok = 'A 1.1 sudah dipakai pada ' + konflik.tanggal + ', pukul ' + konflik.mulai + '–' + konflik.selesai + '. Pilih tanggal atau jam lain.';
                hasil.textContent = pesanBentrok;
                hasil.classList.remove('alert-success');
                hasil.classList.add('alert-danger');
                hasil.classList.remove('d-none');
            } else {
                statusBentrok = false;
            }
            validasiJam(true, false);
        });
        elJamSelesai.addEventListener('change', () => {
            validasiJam(true, false);
        });
    }

    form.addEventListener('input', jadwalkan);
    form.addEventListener('change', jadwalkan);

    // ── 10. Validasi Keseluruhan Saat Submit ──
    function validasiSemua(isSubmit = true) {
        let firstInvalidEl = null;

        function tandai(ok, el) {
            if (!ok && !firstInvalidEl && el) {
                firstInvalidEl = el;
            }
            return ok;
        }

        const okNama = tandai(validasiNama(true, isSubmit), namaInput);
        const okNrp = tandai(validasiNrp(true, isSubmit), nrpInput);
        const okJumlah = jumlahInput ? tandai(validasiJumlah(true, isSubmit), jumlahInput) : true;
        const okTp = tandai(validasiPinjam(true, isSubmit), tglPinjam);
        const okJm = tandai(validasiJam(true, isSubmit), elJamMulai);
        const okTk = tandai(validasiKembali(true, isSubmit), tglKembali);
        const okUkm = tandai(validasiUkm(true, isSubmit), ukmSelect);
        const okKep = tandai(validasiKeperluan(true, isSubmit), keperluanEl);

        const isValid = okNama && okNrp && okJumlah && okTp && okJm && okTk && okUkm && okKep && !statusBentrok;

        if (!isValid) {
            if (firstInvalidEl) {
                firstInvalidEl.focus();
            } else if (statusBentrok && hasil) {
                hasil.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }

        return isValid;
    }

    form.addEventListener('submit', (e) => {
        const ok = validasiSemua(true);
        if (!ok) {
            e.preventDefault();
        } else {
            if (namaInput && namaInput.value.trim()) {
                simpanNamaKeRiwayat(namaInput.value.trim());
            }
            if (nrpInput && nrpInput.value.trim().length === 9) {
                simpanNrpKeRiwayat(nrpInput.value.trim(), namaInput ? namaInput.value : '');
            }
        }
    });

    perbaruiBatasKembali();
    validasiTanggal(false, false);
    cek();
    sinkronDatalist();
    cobaRekomendasiNrpDariNama();
    if (nrpInput && nrpInput.value) {
        cobaRekomendasiNamaDariNrp(nrpInput.value.trim());
    }
</script>
@endif
@endsection
