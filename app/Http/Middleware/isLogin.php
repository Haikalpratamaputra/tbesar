<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Impor facade Auth
use Symfony\Component\HttpFoundation\Response;

class isLogin
{
    /**
     * Tangani permintaan masuk.
     * Middleware ini akan memeriksa apakah pengguna sudah login.
     * Jika sudah login, mereka akan diarahkan ke halaman dashboard.
     * Jika belum, permintaan akan diteruskan.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Memeriksa apakah pengguna sudah terautentikasi (sudah login)
        if (Auth::check()) {
            // Jika pengguna sudah login, arahkan mereka ke halaman dashboard
            // route('dashboard') adalah rute yang telah kita definisikan di web.php
            return redirect()->route('dashboard');
        }

        // Jika pengguna belum login, lanjutkan permintaan ke rute atau middleware berikutnya
        return $next($request);
    }
}
