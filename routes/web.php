<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\Staf\BerandaStafController;
use App\Http\Controllers\Staf\PengajuanStafController;
use App\Http\Controllers\Staf\RuanganStafController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// ─── Login bersama (mahasiswa & staf) ─────────────────────────
Route::get('/login',  [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'proses']);
Route::get('/keluar', [LoginController::class, 'keluar']);

// ─── Mahasiswa ────────────────────────────────────────────────
Route::middleware('cek.mahasiswa')->group(function () {
    Route::get('/mahasiswa/beranda',           [BerandaController::class,     'mahasiswa']);
    Route::get('/mahasiswa/katalog',           [KatalogController::class,     'mahasiswa']);
    Route::get('/mahasiswa/pengajuan',         [PengajuanController::class,   'mahasiswa']);
    Route::post('/mahasiswa/pengajuan',        [PengajuanController::class,   'simpan']);
    Route::get('/mahasiswa/pengajuan/cek',     [PengajuanController::class,   'cek']);
    Route::get('/mahasiswa/pengembalian',      [PengembalianController::class,'mahasiswa']);
    Route::post('/mahasiswa/pengembalian/{id}',[PengembalianController::class,'konfirmasi']);
    Route::get('/mahasiswa/riwayat',           [RiwayatController::class,     'mahasiswa']);
});

// ─── Staf ─────────────────────────────────────────────────────
Route::middleware('cek.staf')->group(function () {
    Route::get('/staf/beranda',                                  [BerandaStafController::class,  'index']);
    Route::get('/staf/pengajuan',                                [PengajuanStafController::class,'index']);
    Route::post('/staf/pengajuan/{id}/setujui',                  [PengajuanStafController::class,'setujui']);
    Route::post('/staf/pengajuan/{id}/tolak',                    [PengajuanStafController::class,'tolak']);
    Route::post('/staf/pengajuan/{id}/terima-pengembalian',      [PengajuanStafController::class,'terimaPengembalian']);
    Route::delete('/staf/pengajuan/hapus-bulk',                  [PengajuanStafController::class,'hapusBulk']);
    Route::delete('/staf/pengajuan/{id}/hapus',                  [PengajuanStafController::class,'hapus']);
    Route::get('/staf/ruangan',                                  [RuanganStafController::class,  'index']);
    Route::post('/staf/ruangan/{id}/status',                     [RuanganStafController::class,  'ubahStatus']);
});

