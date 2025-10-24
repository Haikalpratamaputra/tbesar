<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Gedung;
use App\Models\Fasilitas;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Data yang selalu tersedia untuk semua user yang terautentikasi
        $totalGedung = Gedung::count();
        $totalFasilitas = Fasilitas::count();

        // Data yang disesuaikan berdasarkan role atau user_id
        if (Auth::user()->role === 'admin') {
            $totalUsers = User::count(); // Admin melihat semua user
            $totalPemesanan = Pemesanan::count(); // Admin melihat semua pemesanan
            $pemesananPending = Pemesanan::where('status', 'pending')->count();
            $totalRevenue = Pemesanan::where('status', 'confirmed') // Asumsi pendapatan dari pemesanan yang dikonfirmasi
                                        ->orWhere('status', 'completed')
                                        ->sum('total_harga');
        } else { // Klien
            $totalUsers = 1; // Klien hanya melihat dirinya sendiri sebagai 'user'
            $totalPemesanan = Pemesanan::where('user_id', Auth::id())->count(); // Klien melihat pemesanannya sendiri
            $pemesananPending = Pemesanan::where('user_id', Auth::id())
                                            ->where('status', 'pending')
                                            ->count();
            $totalRevenue = 0; // Klien tidak melihat total pendapatan aplikasi
        }

        return view('dashboard', compact(
            'totalUsers',
            'totalGedung',
            'totalFasilitas',
            'totalPemesanan',
            'pemesananPending',
            'totalRevenue'
        ));
    }
}