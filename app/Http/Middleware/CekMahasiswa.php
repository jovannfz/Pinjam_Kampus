<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekMahasiswa
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('peminjam')) {
            return redirect('/login')->with('galat', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
