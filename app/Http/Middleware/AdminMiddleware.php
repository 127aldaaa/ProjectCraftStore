<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // LOGIKA PENJAGAAN:
        // Cek 1: Apakah sudah login?
        // Cek 2: Apakah emailnya admin?
        if (Auth::check() && Auth::user()->email === 'admin@gmail.com') {
            return $next($request); // Silakan masuk bos!
        }

        // Kalau bukan admin, tendang ke halaman depan
        return redirect('/')->with('error', 'Akses Ditolak! Anda bukan Admin.');
    }
}