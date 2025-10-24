@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-success text-white">
            <h2 class="mb-0">Buat Pemesanan Baru</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('pemesanan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @auth
                    {{-- Bagian ini hanya untuk ADMIN agar bisa memilih user lain --}}
                    @if(Auth::user()->role === 'admin')
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Pemesan</label>
                            <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                                <option value="">Pilih Pemesan</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                @endauth

                <div class="mb-3">
                    <label for="gedung_id" class="form-label">Pilih Gedung</label>
                    <select name="gedung_id" id="gedung_id" class="form-select @error('gedung_id') is-invalid @enderror" required>
                        <option value="">Pilih Gedung</option>
                        @foreach($gedung as $g)
                            <option value="{{ $g->id }}" {{ old('gedung_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->nama_gedung }} (Rp {{ number_format($g->harga_per_hari, 0, ',', '.') }}/hari)
                            </option>
                        @endforeach
                    </select>
                    @error('gedung_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tanggal_pemesanan" class="form-label">Tanggal Pemesanan</label>
                    <input type="date" name="tanggal_pemesanan" id="tanggal_pemesanan" class="form-control @error('tanggal_pemesanan') is-invalid @enderror" value="{{ old('tanggal_pemesanan') }}" required min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
                    @error('tanggal_pemesanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                        <input type="time" name="waktu_mulai" id="waktu_mulai" class="form-control @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai') }}" required>
                        @error('waktu_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                        <input type="time" name="waktu_selesai" id="waktu_selesai" class="form-control @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai') }}" required>
                        @error('waktu_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="catatan_klien" class="form-label">Catatan Klien (opsional)</label>
                    <textarea name="catatan_klien" id="catatan_klien" class="form-control @error('catatan_klien') is-invalid @enderror" rows="3">{{ old('catatan_klien') }}</textarea>
                    @error('catatan_klien')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bukti_pembayaran" class="form-label">Unggah Bukti Pembayaran (opsional)</label>
                    <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror">
                    @error('bukti_pembayaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Anda bisa mengunggah bukti pembayaran nanti. Maksimal 2MB.</small>
                </div>

                <button type="submit" class="btn btn-primary">Ajukan Pemesanan</button>
                <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
