@extends('layouts.app')

@section('title', 'Dashboard - Sewa Gedung Serbaguna')

@section('content')

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><strong>Dashboard Aplikasi</strong></h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        {{-- Tombol-tombol ini biasanya untuk admin, bisa disembunyikan untuk klien --}}
        @auth
        @if (Auth::user()->hasRole('admin')) {{-- Menggunakan helper hasRole() --}}
        <div class="btn-group me-2">
            <button type="button" class="btn btn-sm btn-outline-primary shadow-sm">
                <i class="fas fa-share-alt me-1"></i> Bagikan
            </button>
            <button type="button" class="btn btn-sm btn-outline-primary shadow-sm">
                <i class="fas fa-download me-1"></i> Ekspor Laporan
            </button>
        </div>
        <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle shadow-sm">
            <i class="fas fa-calendar me-1"></i> Minggu Ini
        </button>
        @endif
        @endauth
    </div>
</div>

<div class="row mb-4">
    <!-- Kartu Total Pengguna -->
    <div class="col-md-4 col-lg-3 mb-3">
        <div class="card border-start border-primary border-5 shadow-sm h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.1s">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Pengguna</h6>
                        <h2 class="mb-0">{{ $totalUsers ?? 0 }}</h2> {{-- Ambil dari controller --}}
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
                <hr class="my-2">
                @auth
                {{-- Hanya admin yang bisa melihat daftar pengguna --}}
                @if(Auth::user()->hasRole('admin'))
                    <a href="{{ route('users.index') }}" class="small text-primary text-decoration-none d-flex align-items-center">
                        Lihat detail <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                @else
                    {{-- Untuk klien, tautan ini bisa dihilangkan atau diarahkan ke profil mereka --}}
                    <span class="small text-muted">Akses Admin</span>
                @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Kartu Total Gedung -->
    <div class="col-md-4 col-lg-3 mb-3">
        <div class="card border-start border-info border-5 shadow-sm h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.2s">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Gedung</h6>
                        <h2 class="mb-0">{{ $totalGedung ?? 0 }}</h2> {{-- Ambil dari controller --}}
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded">
                        <i class="fas fa-building fa-2x text-info"></i>
                    </div>
                </div>
                <hr class="my-2">
                <a href="{{ route('gedung.index') }}" class="small text-info text-decoration-none d-flex align-items-center">
                    Lihat detail <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Kartu Total Fasilitas -->
    <div class="col-md-4 col-lg-3 mb-3">
        <div class="card border-start border-success border-5 shadow-sm h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.3s">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Fasilitas</h6>
                        <h2 class="mb-0">{{ $totalFasilitas ?? 0 }}</h2> {{-- Ambil dari controller --}}
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded">
                        <i class="fas fa-couch fa-2x text-success"></i>
                    </div>
                </div>
                <hr class="my-2">
                <a href="{{ route('fasilitas.index') }}" class="small text-success text-decoration-none d-flex align-items-center">
                    Lihat detail <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Kartu Total Pemesanan -->
    <div class="col-md-4 col-lg-3 mb-3">
        <div class="card border-start border-warning border-5 shadow-sm h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.4s">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Pemesanan</h6>
                        <h2 class="mb-0">{{ $totalPemesanan ?? 0 }}</h2> {{-- Ambil dari controller --}}
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded">
                        <i class="fas fa-calendar-alt fa-2x text-warning"></i>
                    </div>
                </div>
                <hr class="my-2">
                <a href="{{ route('pemesanan.index') }}" class="small text-warning text-decoration-none d-flex align-items-center">
                    Lihat detail <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Kartu Khusus Admin --}}
    @auth
    @if (Auth::user()->hasRole('admin')) {{-- Menggunakan helper hasRole() --}}
    <!-- Kartu Pemesanan Pending -->
    <div class="col-md-4 col-lg-3 mb-3">
        <div class="card border-start border-danger border-5 shadow-sm h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.5s">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Pemesanan Pending</h6>
                        <h2 class="mb-0">{{ $pemesananPending ?? 0 }}</h2> {{-- Ambil dari controller --}}
                    </div>
                    <div class="bg-danger bg-opacity-10 p-3 rounded">
                        <i class="fas fa-hourglass-half fa-2x text-danger"></i>
                    </div>
                </div>
                <hr class="my-2">
                <a href="{{ route('pemesanan.index', ['status' => 'pending']) }}" class="small text-danger text-decoration-none d-flex align-items-center">
                    Lihat detail <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Kartu Total Pendapatan -->
    <div class="col-md-4 col-lg-3 mb-3">
        <div class="card border-start border-primary border-5 shadow-sm h-100 animate__animated animate__fadeInUp" style="animation-delay: 0.6s">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2">Total Pendapatan</h6>
                        <h2 class="mb-0">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h2> {{-- Ambil dari controller --}}
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded">
                        <i class="fas fa-dollar-sign fa-2x text-primary"></i>
                    </div>
                </div>
                <hr class="my-2">
                {{-- PERBAIKAN: Mengarahkan ke pemesanan.index dengan filter status completed --}}
                <a href="{{ route('pemesanan.index', ['status' => 'completed']) }}" class="small text-primary text-decoration-none d-flex align-items-center">
                    Lihat detail <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    @endif
    @endauth
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<style>
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 0.5rem;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .border-5 {
        border-width: 5px !important;
    }
</style>
@endpush
