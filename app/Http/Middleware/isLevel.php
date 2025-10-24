<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Impor facade Auth
use Symfony\Component\HttpFoundation\Response;

class isLevel
{
    /**
     * Tangani permintaan masuk.
     * Middleware ini akan memeriksa apakah pengguna yang terautentikasi memiliki salah satu level/peran yang ditentukan.
     *
     * CATATAN PENTING: Dalam diskusi kita sebelumnya, kita telah mendefinisikan
     * kolom 'role' (bukan 'level') di tabel 'users'. Middleware ini akan
     * menggunakan kolom 'role' untuk pemeriksaan, agar konsisten.
     * Jika Anda memang memiliki kolom 'level' di database, pastikan untuk
     * mengganti `$user->role` menjadi `$user->level` di sini.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$levels  Daftar level/peran yang diizinkan (contoh: 'admin', 'client')
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$levels): Response
    {
        // 1. Periksa apakah pengguna sudah login (terautentikasi).
        if (!Auth::check()) {
            // Jika belum login, arahkan ke halaman login.
            return redirect()->route('login');
        }

        // 2. Ambil objek pengguna yang sedang login.
        $user = Auth::user();

        // 3. Periksa apakah peran pengguna (dari kolom 'role') ada dalam daftar level yang diizinkan.
        // Kita akan menggunakan metode hasRole() yang ada di model User untuk konsistensi.
        $isAuthorized = false;
        foreach ($levels as $level) {
            if ($user->hasRole($level)) { // Menggunakan hasRole() yang memeriksa kolom 'role'
                $isAuthorized = true;
                break;
            }
        }

        // 4. Jika pengguna tidak memiliki level/peran yang diizinkan, tolak akses.
        if (!$isAuthorized) {
            // Tampilkan halaman 403 Forbidden (Akses Ditolak).
            abort(403, 'Anda tidak memiliki level akses yang sesuai untuk halaman ini.');
        }

        // 5. Jika pengguna memiliki level/peran yang sesuai, lanjutkan permintaan.
        return $next($request);
    }
}
