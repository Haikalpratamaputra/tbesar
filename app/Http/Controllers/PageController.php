<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gedung; // Impor model Gedung jika ingin menampilkan data gedung di halaman utama

class PageController extends Controller
{
    /**
     * Menampilkan halaman beranda aplikasi.
     * Halaman ini bisa menampilkan daftar gedung populer atau informasi umum.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Contoh: Mengambil beberapa gedung terbaru atau populer untuk ditampilkan di beranda
        // Anda bisa menyesuaikan query ini sesuai kebutuhan
        $gedungTerbaru = Gedung::orderBy('created_at', 'desc')->limit(4)->get();

        return view('pages.home', compact('gedungTerbaru'));
    }

    /**
     * Menampilkan halaman "Tentang Kami".
     *
     * @return \Illuminate\View\View
     */
    public function about()
    {
        return view('pages.about');
    }

    // Anda bisa menambahkan metode lain untuk halaman statis lainnya (misalnya, contact(), faq())
}

