@extends('layouts.app')

@section('title', 'Beranda - Aplikasi Sewa Gedung')

@section('content')
<div class="container py-4">
    <div class="jumbotron jumbotron-fluid text-center bg-light p-5 rounded shadow-sm mb-5">
        <h1 class="display-4 text-primary">Selamat Datang di Sewa Gedung Serbaguna</h1>
        <p class="lead">Temukan gedung impian Anda untuk setiap acara. Mudah, Cepat, dan Terpercaya.</p>
        <hr class="my-4">
        <p>Jelajahi pilihan gedung kami dan jadikan acara Anda tak terlupakan.</p>
        <a class="btn btn-primary btn-lg" href="{{ route('gedung.index') }}" role="button">Jelajahi Gedung <i class="fas fa-arrow-right ms-2"></i></a>
    </div>

    <h3 class="mb-4 text-center text-secondary">Gedung Terbaru Kami</h3>
    @if($gedungTerbaru->count() > 0)
        <div class="row">
            @foreach($gedungTerbaru as $gedung)
            <div class="col-md-6 col-lg-3 mb-4 animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card h-100 shadow-sm border-0">
                    @if($gedung->gambar_utama)
                        <img src="{{ asset($gedung->gambar_utama) }}" class="card-img-top" alt="{{ $gedung->nama_gedung }}" style="height: 180px; object-fit: cover;">
                    @else
                        <img src="https://placehold.co/300x180/cccccc/ffffff?text=No+Image" class="card-img-top" alt="Tidak ada gambar" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary">{{ $gedung->nama_gedung }}</h5>
                        <p class="card-text text-muted small mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i> {{ Str::limit($gedung->alamat, 30) }}
                        </p>
                        <p class="card-text text-muted small mb-3">
                            <i class="fas fa-users me-1"></i> Kapasitas: {{ number_format($gedung->kapasitas) }} orang
                        </p>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">Rp {{ number_format($gedung->harga_per_hari, 0, ',', '.') }}<small class="text-muted">/hari</small></span>
                            <a href="{{ route('gedung.show', $gedung->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('gedung.index') }}" class="btn btn-lg btn-secondary">Lihat Semua Gedung <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    @else
        <p class="text-center">Belum ada gedung yang terdaftar saat ini.</p>
    @endif
</div>
@endsection
