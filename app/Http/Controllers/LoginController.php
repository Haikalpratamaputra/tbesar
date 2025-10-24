<?php

namespace App\Http\Controllers;

use App\Models\User; // Pastikan model User sudah diimpor
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException; // Impor ValidationException

class LoginController extends Controller
{
    /**
     * Menampilkan form login.
     */
    public function indexLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses percobaan login pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function proses(Request $request)
    {
        // Melakukan validasi input dari form login
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        // Mencoba untuk mengotentikasi pengguna
        if (Auth::attempt($credentials)) {
            // Regenerasi session ID untuk mencegah session fixation attacks
            $request->session()->regenerate();

            // Mengarahkan pengguna ke dashboard setelah login berhasil
            // PERBAIKAN: Mengubah route('dashboard.index') menjadi route('dashboard')
            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang! Login berhasil.');
        }

        // Jika otentikasi gagal, kembalikan ke form login dengan pesan error
        throw ValidationException::withMessages([
            'email' => ['Email atau password yang Anda masukkan salah.'],
        ])->redirectTo(route('login')); // Mengarahkan ke rute 'login'
    }

    /**
     * Memproses logout pengguna.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Melakukan logout pengguna
        Auth::logout();

        // Menginvalidasi session dan meregenerasi token CSRF
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Mengarahkan pengguna kembali ke halaman login dengan pesan sukses
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.'); // Mengarahkan ke rute 'login'
    }

    /**
     * Menampilkan form registrasi.
     */
    public function Register()
    {
        return view('auth.register');
    }

    /**
     * Menyimpan data pengguna baru setelah registrasi dan langsung login.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeRegister(Request $request)
    {
        // Melakukan validasi input dari form registrasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email', // Email harus unik di tabel users
            'password' => 'required|string|min:8|confirmed', // 'confirmed' akan memastikan password_confirmation cocok
            'terms' => 'required|accepted', // Menambahkan validasi untuk checkbox terms
        ]);

        // Membuat pengguna baru di database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Pastikan password di-hash
            'role' => 'client', // Otomatis set role ke 'client' saat registrasi
        ]);

        // Langsung login pengguna setelah registrasi berhasil
        Auth::login($user);

        // Regenerasi session ID untuk mencegah session fixation attacks
        $request->session()->regenerate();

        // Mengarahkan pengguna ke dashboard setelah registrasi dan login berhasil
        // PERBAIKAN: Mengubah route('dashboard.index') menjadi route('dashboard')
        return redirect()->intended(route('dashboard'))->with('success', 'Registrasi berhasil! Selamat datang di aplikasi.');
    }
}
