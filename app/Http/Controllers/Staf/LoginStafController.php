<?php

namespace App\Http\Controllers\Staf;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginStafController extends Controller
{
    // Kredensial staf (untuk demo / UTS — tidak pakai tabel users)
    private string $emailBenar = 'staf@ubhinus.ac.id';
    private string $sandiBenar = '123';

    public function index()
    {
        // Jika sudah login sebagai staf, langsung ke beranda staf
        if (session('staf')) {
            return redirect('/staf/beranda');
        }

        return view('staf.login');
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

        if ($email !== $this->emailBenar || $sandi !== $this->sandiBenar) {
            return back()
                ->withInput($request->only('email'))
                ->with('galat', 'Email atau kata sandi salah.');
        }

        session(['staf' => $email]);

        return redirect('/staf/beranda');
    }

    public function keluar()
    {
        session()->forget('staf');

        return redirect('/staf/login');
    }
}

