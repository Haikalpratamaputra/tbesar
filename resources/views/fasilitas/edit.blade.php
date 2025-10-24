@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-warning text-white">
            <h2 class="mb-0">Edit Fasilitas</h2>
        </div>
        <div class="card-body">
            {{--
                Menggunakan $fasilitas->id secara langsung.
                Setelah perbaikan di web.php, rute 'fasilitas.update' akan
                mengharapkan parameter bernama 'fasilitas' (singular), dan ini akan cocok.
            --}}
            <form action="{{ route('fasilitas.update', $fasilitas->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Digunakan untuk metode HTTP PUT/PATCH --}}

                <div class="mb-3">
                    <label for="nama_fasilitas" class="form-label">Nama Fasilitas</label>
                    <input type="text" name="nama_fasilitas" id="nama_fasilitas" class="form-control @error('nama_fasilitas') is-invalid @enderror" value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}" required>
                    @error('nama_fasilitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="ikon" class="form-label">Ikon (misal: fa-wifi, atau URL gambar)</label>
                    <input type="text" name="ikon" id="ikon" class="form-control @error('ikon') is-invalid @enderror" value="{{ old('ikon', $fasilitas->ikon) }}">
                    @error('ikon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Contoh: <code>fa-wifi</code> untuk Font Awesome, atau link gambar jika diupload secara terpisah.</small>
                </div>

                <button type="submit" class="btn btn-primary">Perbarui Fasilitas</button>
                <a href="{{ route('fasilitas.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
