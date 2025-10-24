@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-info text-white">
            <h2 class="mb-0">Detail Gedung</h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center mb-3">
                    @if($gedung->gambar_utama)
                        <img src="{{ asset($gedung->gambar_utama) }}" alt="Gambar Utama Gedung" class="img-fluid rounded" style="max-height: 300px; object-fit: cover;">
                    @else
                        <img src="https://placehold.co/300x200/cccccc/ffffff?text=Tidak+Ada+Gambar" alt="Tidak Ada Gambar" class="img-fluid rounded">
                    @endif
                    <p class="mt-2 text-muted">Gambar Utama</p>
                </div>
                <div class="col-md-8">
                    <h4 class="card-title">{{ $gedung->nama_gedung }}</h4>
                    <p class="card-text">
                        <strong>Alamat:</strong> {{ $gedung->alamat }}<br>
                        <strong>Kapasitas:</strong> {{ number_format($gedung->kapasitas) }} orang<br>
                        <strong>Harga per Hari:</strong> Rp {{ number_format($gedung->harga_per_hari, 0, ',', '.') }}<br>
                        <strong>Status Ketersediaan:</strong>
                        <span class="badge @if($gedung->status_ketersediaan == 'tersedia') bg-success @elseif($gedung->status_ketersediaan == 'tidak_tersedia') bg-danger @else bg-warning @endif">
                            {{ ucfirst(str_replace('_', ' ', $gedung->status_ketersediaan)) }}
                        </span>
                    </p>
                    <hr>
                    <h5>Deskripsi:</h5>
                    <p>{{ $gedung->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                    <hr>
                    <h5>Fasilitas:</h5>
                    @if($gedung->fasilitas->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($gedung->fasilitas as $fasilitas)
                                <li class="list-group-item">
                                    @if($fasilitas->ikon)
                                        @if(Str::startsWith($fasilitas->ikon, 'fa-'))
                                            <i class="fas {{ $fasilitas->ikon }} me-2 text-primary"></i>
                                        @else
                                            <img src="{{ asset($fasilitas->ikon) }}" alt="{{ $fasilitas->nama_fasilitas }}" style="width: 20px; height: 20px;" class="me-2">
                                        @endif
                                    @endif
                                    {{ $fasilitas->nama_fasilitas }}
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p>Tidak ada fasilitas yang terdaftar untuk gedung ini.</p>
                    @endif
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('gedung.index') }}" class="btn btn-secondary">Kembali ke Daftar Gedung</a>
            <a href="{{ route('gedung.edit', $gedung->id) }}" class="btn btn-warning">Edit Gedung</a>
        </div>
    </div>
</div>
@endsection
