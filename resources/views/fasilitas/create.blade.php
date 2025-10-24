@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h2 class="mb-0">Tambah Fasilitas Baru</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('fasilitas.store') }}" method="POST">
                @csrf {{-- Token CSRF untuk keamanan form --}}

                <div class="mb-3">
                    <label for="nama_fasilitas" class="form-label">Nama Fasilitas</label>
                    <input type="text" name="nama_fasilitas" id="nama_fasilitas" class="form-control @error('nama_fasilitas') is-invalid @enderror" value="{{ old('nama_fasilitas') }}" required>
                    @error('nama_fasilitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="ikon" class="form-label">Ikon (misal: fa-wifi, atau URL gambar)</label>
                    <input type="text" name="ikon" id="ikon" class="form-control @error('ikon') is-invalid @enderror" value="{{ old('ikon') }}">
                    @error('ikon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Contoh: <code>fa-wifi</code> untuk Font Awesome (pastikan sudah terinstal), atau biarkan kosong.</small>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Fasilitas</button>
                <a href="{{ route('fasilitas.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
