<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekStaf
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('staf')) {
            return redirect('/login')->with('galat', 'Silakan login terlebih dahulu.');
        }

        return $next($request);
    }
}
