<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    // Daftar akun yang dikenali: email => [sandi, peran, tujuan]
    private array $akun = [
        'mahasiswa@mhs.ubhinus.ac.id' => [
            'sandi'  => '123',
            'peran'  => 'mahasiswa',
            'tujuan' => '/mahasiswa/beranda',
        ],
        'staf@ubhinus.ac.id' => [
            'sandi'  => '123',
            'peran'  => 'staf',
            'tujuan' => '/staf/beranda',
        ],
    ];

    public function index()
    {
        // Jika sudah login, langsung ke halaman yang sesuai
        if (session('staf')) {
            return redirect('/staf/beranda');
        }
        if (session('peminjam')) {
            return redirect('/mahasiswa/beranda');
        }

        return view('login');
    }

    public function proses(Request $request)
    {
        $email = strtolower(trim((string) $request->email));
        $sandi = (string) $request->password;

        if ($email === '' || $sandi === '') {
            return back()
                ->withInput($request->only('email'))
                ->with('galat', 'Email atau kata sandi belum diisi.');
        }

        // Format email harus @mhs.ubhinus.ac.id atau @ubhinus.ac.id
        if (!preg_match('/^[a-zA-Z0-9._%+-]+@(mhs\.ubhinus\.ac\.id|ubhinus\.ac\.id)$/i', $email)) {
            return back()
                ->withInput($request->only('email'))
                ->with('galat', 'Format email harus @mhs.ubhinus.ac.id atau @ubhinus.ac.id.');
        }

        $akun = $this->akun[$email] ?? null;

        // Jika akun belum terdaftar secara statis, izinkan login jika password '123' sesuai domain
        if (! $akun && $sandi === '123') {
            if (str_ends_with($email, '@mhs.ubhinus.ac.id')) {
                $akun = [
                    'sandi'  => '123',
                    'peran'  => 'mahasiswa',
                    'tujuan' => '/mahasiswa/beranda',
                ];
            } elseif (str_ends_with($email, '@ubhinus.ac.id')) {
                $akun = [
                    'sandi'  => '123',
                    'peran'  => 'staf',
                    'tujuan' => '/staf/beranda',
                ];
            }
        }

        if (! $akun || $akun['sandi'] !== $sandi) {
            return back()
                ->withInput($request->only('email'))
                ->with('galat', 'Email atau kata sandi salah.');
        }

        // Simpan sesi sesuai peran
        if ($akun['peran'] === 'staf') {
            session(['staf' => $email]);
        } else {
            session(['peminjam' => $email]);
        }

        return redirect($akun['tujuan']);
    }

    public function keluar()
    {
        session()->flush();

        return redirect('/login');
    }
}

