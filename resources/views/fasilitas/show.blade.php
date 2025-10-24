@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Detail Fasilitas</h2>
        </div>
        <div class="card-body">
            <h5 class="card-title">{{ $fasilitas->nama_fasilitas }}</h5>
            <p class="card-text">
                <strong>Ikon:</strong>
                @if($fasilitas->ikon)
                    {{-- Asumsi ikon adalah nama kelas Font Awesome atau path gambar --}}
                    @if(Str::startsWith($fasilitas->ikon, 'fa-')) {{-- Contoh untuk Font Awesome --}}
                        <i class="fas {{ $fasilitas->ikon }} fa-2x"></i>
                    @else {{-- Asumsi path gambar jika bukan Font Awesome class --}}
                        <img src="{{ asset($fasilitas->ikon) }}" alt="Ikon Fasilitas" class="img-thumbnail" style="width: 50px; height: 50px;">
                    @endif
                @else
                    Tidak ada ikon.
                @endif
            </p>
        </div>
        <div class="card-footer">
            <a href="{{ route('fasilitas.index') }}" class="btn btn-secondary">Kembali ke Daftar Fasilitas</a>
        </div>
    </div>
</div>
@endsection
