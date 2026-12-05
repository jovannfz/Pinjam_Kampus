@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="beranda">

    <section class="beranda-hero">
        <div class="beranda-hero-foto">
            <img src="{{ asset('img/kampus.jpg') }}" alt="Kampus UBHINUS" class="beranda-hero-img">
            <div class="beranda-hero-overlay"></div>
        </div>
        <div class="beranda-hero-konten container">
            <h1>{{ $nama ? 'Selamat datang, ' . $nama : 'Selamat datang' }}</h1>
            <p>Ajukan peminjaman sarana dan prasarana di sini.</p>
            <a href="/mahasiswa/katalog" class="btn btn-light">Buka katalog</a>
        </div>
    </section>

    <section class="container info-bauk">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-item">
                    <h6>Jam layanan</h6>
                    <p>
                        <span class="info-catatan">Senin – Jumat<br>08.00 – 16.00 WIB</span>
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-item">
                    <h6>Fasilitas</h6>
                    <p><span class="info-catatan">Ruang kelas, ruang seminar, dan ruangan atau inventaris lain.</span></p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-item">
                    <h6>Prosedur peminjaman</h6>
                    <p>
                        <span class="info-catatan">Pilih di katalog, ajukan peminjaman, tunggu persetujuan, lalu kembalikan tepat waktu.</span><br>
                        <a href="/mahasiswa/katalog#prosedur" class="info-link">Lihat prosedur lengkap →</a>
                    </p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
