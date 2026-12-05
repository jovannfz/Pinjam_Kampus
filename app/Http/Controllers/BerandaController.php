<?php

namespace App\Http\Controllers;

class BerandaController extends Controller
{
    public function mahasiswa()
    {
        // Ambil nama dari email sesi: "mahasiswa@mhs.ubhinus.ac.id" → "Mahasiswa"
        $email = session('peminjam', '');
        $nama  = $email ? ucfirst(explode('@', $email)[0]) : '';

        return view('mahasiswa.beranda', compact('nama'));
    }

    public function staf()
    {
        return view('staf.beranda');
    }
}