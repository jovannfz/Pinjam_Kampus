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
    $menuStaf = [
        'Beranda'   => '/staf/beranda',
        'Pengajuan' => '/staf/pengajuan',
        'Ruangan'   => '/staf/ruangan',
        'Keluar'    => '/keluar',
    ];
@endphp

<nav class="navbar navbar-expand-md navbar-ub">
    <div class="container">
        <a class="navbar-brand" href="/staf/beranda">
            <img src="{{ asset('img/ubhinus.png') }}" alt="UBHINUS" class="brand-logo">
        </a>
        <span class="badge bg-warning text-dark ms-2 d-none d-md-inline-flex align-items-center" style="font-size:.7rem">
            Panel Staf
        </span>
        <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#menuStaf">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="menuStaf">
            <div class="navbar-nav">
                @foreach ($menuStaf as $label => $url)
                    <a class="nav-link {{ request()->is(ltrim($url, '/')) ? 'active' : '' }}"
                       href="{{ $url }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </div>
</nav>

<main class="flex-grow-1 d-flex">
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

