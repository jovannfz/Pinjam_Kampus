@extends('layouts.app')
@section('title', 'Katalog')

@section('content')
<div class="beranda">

    <section class="katalog-hero">
        <div class="container">
            <h1>Katalog Sarana dan Prasarana</h1>
            <p>UBHINUS menyediakan berbagai fasilitas. Pilih yang Anda butuhkan, lalu ajukan peminjaman.</p>
        </div>
    </section>

    <div class="container katalog">
        <div class="katalog-bar">
            <div class="katalog-filter">
                <button type="button" class="chip active" data-kategori="semua" data-status="semua">Semua</button>
                <button type="button" class="chip" data-kategori="Ruangan" data-status="semua">Ruangan</button>
                <button type="button" class="chip" data-kategori="Inventaris" data-status="semua">Inventaris</button>
                <button type="button" class="chip" data-kategori="semua" data-status="tersedia">Tersedia</button>
            </div>

            <div class="katalog-kanan">
                <div class="katalog-cari-wrap position-relative">
                    <span class="katalog-cari-ikon position-absolute top-50 start-0 translate-middle-y ps-3 text-muted" style="pointer-events:none;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.099zm-5.242 1.156a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11z"/>
                        </svg>
                    </span>
                    <input type="search" id="cari" class="form-control katalog-cari ps-5" placeholder="Cari ruangan atau inventaris…">
                </div>
            </div>
        </div>

        <div class="row g-4" id="daftar">
            @forelse ($sarana as $s)
                <div class="col-12 col-md-6 col-lg-4 item"
                     data-kategori="{{ $s['kategori'] }}"
                     data-nama="{{ strtolower($s['nama']) }}"
                     data-status="{{ $s['status'] ?? 'tersedia' }}">
                    @include('komponen.kartu-sarana', ['s' => $s])
                </div>
            @empty
                <p class="text-center text-muted">Belum ada sarana.</p>
            @endforelse
        </div>

        <p id="kosong" class="text-center text-muted mt-4 d-none">
            Tidak ada hasil di <span id="label-kategori">Semua</span>. Coba pilih Semua.
        </p>
    </div>

    @include('components.prosedur-peminjaman')

</div>

<script>
    const chips    = document.querySelectorAll('.chip');
    const items    = document.querySelectorAll('.item');
    const cari     = document.getElementById('cari');
    const kosong   = document.getElementById('kosong');
    const labelKat = document.getElementById('label-kategori');

    let kategori     = 'semua';
    let statusFilter = 'semua';

    function filter() {
        const q = cari.value.trim().toLowerCase();
        let n = 0;
        items.forEach(el => {
            const okKategori = kategori === 'semua' || el.dataset.kategori === kategori;
            const okStatus   = statusFilter === 'semua' || el.dataset.status === statusFilter;
            const okCari     = el.dataset.nama.includes(q);
            const ok = okKategori && okStatus && okCari;
            el.classList.toggle('d-none', !ok);
            if (ok) n++;
        });
        labelKat.textContent = kategori === 'semua' && statusFilter === 'tersedia'
            ? 'Tersedia' : (kategori === 'semua' ? 'Semua' : kategori);
        kosong.classList.toggle('d-none', n > 0);
    }

    chips.forEach(c => c.addEventListener('click', () => {
        chips.forEach(x => x.classList.remove('active'));
        c.classList.add('active');
        kategori     = c.dataset.kategori;
        statusFilter = c.dataset.status;
        filter();
    }));

    cari.addEventListener('input', filter);
</script>
@endsection
