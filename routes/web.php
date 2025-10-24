<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\GedungController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Rute Publik (Akses tanpa login)
Route::get('/', [PageController::class, 'index'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');


// Rute Otentikasi (Login, Register).
Route::middleware(['isLogin'])->group(function () {
    Route::get('/login', [LoginController::class, 'indexLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'proses'])->name('login.proses');
    Route::get('/register', [LoginController::class, 'Register'])->name('register');
    Route::post('/register', [LoginController::class, 'storeRegister'])->name('register.store');
});


// Rute logout harus menggunakan metode POST untuk keamanan.
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// Grup Rute yang Membutuhkan Autentikasi (Akses setelah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('pemesanan', PemesananController::class);

    // Grup Rute Khusus Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class)->except(['create', 'store']);

        // **PERBAIKAN PENTING UNTUK FASILITAS:**
        // Secara eksplisit menentukan nama parameter untuk resource 'fasilitas'.
        // Ini akan memaksa Laravel untuk menggunakan 'fasilitas' sebagai nama parameter,
        // mengatasi masalah 'fasilita' yang muncul.
        Route::resource('fasilitas', FasilitasController::class)->parameters([
            'fasilitas' => 'fasilitas' // Memaksa nama parameter menjadi 'fasilitas'
        ]);

        Route::resource('gedung', GedungController::class);
    });
});
