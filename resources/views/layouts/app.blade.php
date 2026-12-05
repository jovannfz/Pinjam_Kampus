<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - UBHINUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

@php
    $menu = [
        'Beranda'      => '/mahasiswa/beranda',
        'Katalog'      => '/mahasiswa/katalog',
        'Pengajuan'    => '/mahasiswa/pengajuan',
        'Pengembalian' => '/mahasiswa/pengembalian',
        'Riwayat'      => '/mahasiswa/riwayat',
        'Keluar'       => '/keluar',
    ];
@endphp

<nav class="navbar navbar-expand-md navbar-ub">
    <div class="container">
        <a class="navbar-brand" href="/mahasiswa/beranda">
            <img src="{{ asset('img/ubhinus.png') }}" alt="UBHINUS" class="brand-logo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="menuUtama">
            <div class="navbar-nav">
                @foreach ($menu as $label => $url)
                    <a class="nav-link {{ $url !== '#' && request()->is(ltrim($url, '/')) ? 'active' : '' }}" href="{{ $url }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1 d-flex flex-column">
    @if(!empty($notifikasiPengembalian))
        <div class="container pt-3">
            @foreach($notifikasiPengembalian as $notif)
                <div class="alert {{ $notif['tipe'] === 'terlambat' ? 'alert-danger border-danger' : 'alert-warning border-warning' }} alert-dismissible fade show d-flex align-items-center justify-content-between flex-wrap gap-2 shadow-sm rounded-4 mb-2" role="alert">
                    <div class="d-flex align-items-center gap-3">
                        <span class="fs-4">{{ $notif['tipe'] === 'terlambat' ? '⚠️' : '⏰' }}</span>
                        <div>
                            <div class="fw-bold fs-6">
                                {{ $notif['tipe'] === 'terlambat' ? 'Waktu Pengembalian Berakhir!' : 'Peringatan H-1 Jam Pengembalian' }}
                            </div>
                            <div class="small">{{ $notif['pesan'] }}</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 ms-auto ms-sm-0">
                        <a href="/mahasiswa/pengembalian" class="btn btn-sm {{ $notif['tipe'] === 'terlambat' ? 'btn-danger' : 'btn-warning text-dark' }} fw-bold px-3">
                            Kembalikan Sekarang
                        </a>
                        <button type="button" class="btn-close position-static p-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer-situs">
    <div class="container footer-situs-isi">
        <img src="{{ asset('img/ubhinus.png') }}" alt="UBHINUS" class="footer-logo-img">
        <p>
            Universitas Bhinneka Nusantara d.h STIKI Malang<br>
            Jl. Tidar 100 Malang, Jawa Timur
        </p>
        <p class="mb-0"><strong>Email:</strong> ubhinus@ubhinus.ac.id</p>
    </div>
</footer>

<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>