
@php
    $status      = $s['status'] ?? 'tersedia';
    $statusLabel = match($status) {
        'dipinjam'  => 'Dipinjam',
        'perbaikan' => 'Dalam Perbaikan',
        default     => 'Tersedia',
    };
    $statusKelas = match($status) {
        'dipinjam'  => 'badge-dipinjam',
        'perbaikan' => 'badge-perbaikan',
        default     => 'badge-tersedia',
    };
    $bisaDiajukan = $status !== 'perbaikan';
@endphp

<div class="kartu-sarana">
    <div class="gambar {{ $s['gambar'] ? '' : 'kosong' }}">
        @if ($s['gambar'])
            <img src="{{ $s['gambar'] }}" alt="{{ $s['nama'] }}" loading="lazy">
        @else
            <span>{{ $s['nama'] }}</span>
        @endif
    </div>
    <div class="isi">
        <div class="kartu-atas">
            <span class="kategori">{{ $s['kategori'] }}</span>
            <span class="kartu-status-badge {{ $statusKelas }}">{{ $statusLabel }}</span>
        </div>
        <h5>{{ $s['nama'] }}</h5>
        <p>{{ $s['deskripsi'] }}</p>

        @if (!empty($s['lokasi']) || !empty($s['kapasitas']) || !empty($s['jam']))
            <ul class="kartu-detail">
                @if (!empty($s['lokasi']))
                    <li><span class="kartu-detail-label">Lokasi</span>{{ $s['lokasi'] }}</li>
                @endif
                @if (!empty($s['kapasitas']))
                    <li><span class="kartu-detail-label">Kapasitas</span>{{ $s['kapasitas'] }}</li>
                @endif
                @if (!empty($s['jam']))
                    <li><span class="kartu-detail-label">Jam layanan</span>{{ $s['jam'] }}</li>
                @endif
            </ul>
        @endif

        @if (!empty($s['fasilitas']))
            <div class="kartu-fasilitas-wrap">
                <div class="kartu-fasilitas-judul">Fasilitas</div>
                <ul class="kartu-fasilitas-list">
                    @foreach ($s['fasilitas'] as $f)
                        <li>{{ $f }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bawah">
            @if ($bisaDiajukan)
                @if ($s['kategori'] === 'Ruangan')
                    <a href="/mahasiswa/pengajuan?jenis=ruangan&ruangan={{ urlencode($s['nama']) }}" class="btn btn-ub">Ajukan</a>
                @else
                    <a href="/mahasiswa/pengajuan?jenis=inventaris&sarana={{ urlencode($s['nama']) }}" class="btn btn-ub">Ajukan</a>
                @endif
            @else
                <button class="btn btn-ub" disabled style="opacity:.5;cursor:not-allowed;">Ajukan</button>
            @endif
        </div>
    </div>
</div>
