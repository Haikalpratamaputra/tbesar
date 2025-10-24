<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Impor facade Auth
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Tangani permintaan masuk.
     * Middleware ini akan memeriksa apakah pengguna yang terautentikasi memiliki salah satu peran yang ditentukan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles  Daftar peran yang diizinkan (contoh: 'admin', 'editor')
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Periksa apakah pengguna sudah login (terautentikasi).
        // Meskipun rute ini biasanya sudah dilindungi oleh middleware 'auth',
        // pemeriksaan ini tetap baik sebagai validasi tambahan.
        if (!Auth::check()) {
            // Jika belum login, arahkan ke halaman login.
            return redirect()->route('login');
        }

        // 2. Ambil objek pengguna yang sedang login.
        $user = Auth::user();

        // 3. Periksa apakah peran pengguna ada dalam daftar peran yang diizinkan untuk rute ini.
        // Metode hasRole() kita di model User akan sangat berguna di sini.
        // Jika Anda belum membuat metode hasRole() di model User, Anda bisa menggunakan:
        // if (!in_array($user->role, $roles)) { ... }
        $hasPermission = false;
        foreach ($roles as $role) {
            if ($user->hasRole($role)) { // Menggunakan metode hasRole() dari model User
                $hasPermission = true;
                break;
            }
        }

        // 4. Jika pengguna tidak memiliki peran yang diizinkan, tolak akses.
        if (!$hasPermission) {
            // Tampilkan halaman 403 Forbidden (Akses Ditolak).
            // Anda bisa menyesuaikan pesan atau mengarahkan ke halaman lain jika diinginkan.
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        // 5. Jika pengguna memiliki peran yang sesuai, lanjutkan permintaan.
        return $next($request);
    }
}
