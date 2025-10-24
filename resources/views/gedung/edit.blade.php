@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-warning text-white">
            <h2 class="mb-0">Edit Gedung</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('gedung.update', $gedung->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_gedung" class="form-label">Nama Gedung</label>
                    <input type="text" name="nama_gedung" id="nama_gedung" class="form-control @error('nama_gedung') is-invalid @enderror" value="{{ old('nama_gedung', $gedung->nama_gedung) }}" required>
                    @error('nama_gedung')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="5">{{ old('deskripsi', $gedung->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ old('alamat', $gedung->alamat) }}" required>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kapasitas" class="form-label">Kapasitas (Orang)</label>
                    <input type="number" name="kapasitas" id="kapasitas" class="form-control @error('kapasitas') is-invalid @enderror" value="{{ old('kapasitas', $gedung->kapasitas) }}" required min="1">
                    @error('kapasitas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="harga_per_hari" class="form-label">Harga per Hari (Rp)</label>
                    <input type="number" name="harga_per_hari" id="harga_per_hari" class="form-control @error('harga_per_hari') is-invalid @enderror" value="{{ old('harga_per_hari', $gedung->harga_per_hari) }}" required min="0" step="any">
                    @error('harga_per_hari')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="gambar_utama" class="form-label">Gambar Utama</label>
                    @if($gedung->gambar_utama)
                        <div class="mb-2">
                            <img src="{{ asset($gedung->gambar_utama) }}" alt="Gambar Gedung Saat Ini" class="img-thumbnail" style="max-width: 200px;">
                            <p class="text-muted mt-1">Gambar saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="gambar_utama" id="gambar_utama" class="form-control @error('gambar_utama') is-invalid @enderror">
                    @error('gambar_utama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
                </div>

                <div class="mb-3">
                    <label for="status_ketersediaan" class="form-label">Status Ketersediaan</label>
                    <select name="status_ketersediaan" id="status_ketersediaan" class="form-select @error('status_ketersediaan') is-invalid @enderror" required>
                        <option value="tersedia" {{ old('status_ketersediaan', $gedung->status_ketersediaan) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="tidak_tersedia" {{ old('status_ketersediaan', $gedung->status_ketersediaan) == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                        <option value="dalam_perbaikan" {{ old('status_ketersediaan', $gedung->status_ketersediaan) == 'dalam_perbaikan' ? 'selected' : '' }}>Dalam Perbaikan</option>
                    </select>
                    @error('status_ketersediaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Fasilitas Tersedia</label>
                    @foreach($fasilitas as $itemFasilitas)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="fasilitas_ids[]" value="{{ $itemFasilitas->id }}" id="fasilitas-{{ $itemFasilitas->id }}"
                                {{ in_array($itemFasilitas->id, old('fasilitas_ids', $gedung->fasilitas->pluck('id')->toArray())) ? 'checked' : '' }}>
                            <label class="form-check-label" for="fasilitas-{{ $itemFasilitas->id }}">
                                @if($itemFasilitas->ikon)
                                    @if(Str::startsWith($itemFasilitas->ikon, 'fa-'))
                                        <i class="fas {{ $itemFasilitas->ikon }} me-1"></i>
                                    @else
                                        <img src="{{ asset($itemFasilitas->ikon) }}" alt="{{ $itemFasilitas->nama_fasilitas }}" style="width: 16px; height: 16px;" class="me-1">
                                    @endif
                                @endif
                                {{ $itemFasilitas->nama_fasilitas }}
                            </label>
                        </div>
                    @endforeach
                    @error('fasilitas_ids')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    @error('fasilitas_ids.*')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Perbarui Gedung</button>
                <a href="{{ route('gedung.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
