@extends('layouts.staf')
@section('title', 'Beranda Staf')

@section('content')
<div class="beranda">

    <section class="katalog-hero">
        <div class="container">
            <h1>Beranda Staf</h1>
            <p>Ringkasan pengajuan peminjaman sarana dan prasarana kampus.</p>
        </div>
    </section>

    <div class="container katalog">

        @if (session('sukses'))
            <div class="alert alert-success mb-4">{{ session('sukses') }}</div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-6 col-md">
                <a href="/staf/pengajuan?tab=Menunggu" class="text-decoration-none">
                    <div class="border rounded-4 bg-white p-3 text-center h-100">
                        <div class="fs-1 fw-bold text-warning">{{ $jumlahMenunggu }}</div>
                        <div class="small text-muted">Menunggu persetujuan</div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md">
                <a href="/staf/pengajuan?tab=Menunggu Pengembalian" class="text-decoration-none">
                    <div class="border rounded-4 bg-white p-3 text-center h-100">
                        <div class="fs-1 fw-bold text-warning">{{ $jumlahPengembalian }}</div>
                        <div class="small text-muted">Menunggu Verifikasi Pengembalian</div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md">
                <a href="/staf/pengajuan?tab=Disetujui" class="text-decoration-none">
                    <div class="border rounded-4 bg-white p-3 text-center h-100">
                        <div class="fs-1 fw-bold text-success">{{ $jumlahDisetujui }}</div>
                        <div class="small text-muted">Sedang berjalan</div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md">
                <a href="/staf/pengajuan?tab=Selesai" class="text-decoration-none">
                    <div class="border rounded-4 bg-white p-3 text-center h-100">
                        <div class="fs-1 fw-bold text-secondary">{{ $jumlahSelesai }}</div>
                        <div class="small text-muted">Selesai</div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md">
                <a href="/staf/pengajuan?tab=Ditolak" class="text-decoration-none">
                    <div class="border rounded-4 bg-white p-3 text-center h-100">
                        <div class="fs-1 fw-bold text-danger">{{ $jumlahDitolak }}</div>
                        <div class="small text-muted">Ditolak</div>
                    </div>
                </a>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Pengajuan terbaru — Menunggu persetujuan</h5>
            <a href="/staf/pengajuan?tab=Menunggu" class="btn btn-ub btn-sm">Lihat semua</a>
        </div>

        @forelse ($terbaru as $p)
            <div class="border rounded-4 bg-white p-3 p-md-4 mb-3">
                <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                    <div>
                        <div class="small text-muted fw-bold text-uppercase">{{ $p['peminjam'] }}</div>
                        <div class="fw-bold fs-5">{{ $p['sarana'] }}</div>
                        <div class="small text-muted">{{ $p['periode'] }}</div>
                        <div class="small text-muted mt-1">{{ $p['dibuat'] }}</div>
                    </div>
                    <a href="/staf/pengajuan?tab=Menunggu" class="btn btn-ub btn-sm align-self-start">
                        Tinjau
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center border rounded-4 bg-white py-4 px-4">
                <p class="text-muted mb-0">Tidak ada pengajuan yang menunggu persetujuan.</p>
            </div>
        @endforelse

    </div>
</div>
@endsection

