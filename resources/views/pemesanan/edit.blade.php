@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-warning text-white">
            <h2 class="mb-0">Edit Pemesanan #{{ $pemesanan->id }}</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('pemesanan.update', $pemesanan->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @auth
                    {{-- Bagian ini hanya untuk ADMIN --}}
                    @if(Auth::user()->role === 'admin')
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Pemesan</label>
                            <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id', $pemesanan->user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gedung_id" class="form-label">Gedung</label>
                            <select name="gedung_id" id="gedung_id" class="form-select @error('gedung_id') is-invalid @enderror" required>
                                @foreach($gedung as $g)
                                    <option value="{{ $g->id }}" {{ old('gedung_id', $pemesanan->gedung_id) == $g->id ? 'selected' : '' }}>
                                        {{ $g->nama_gedung }} (Rp {{ number_format($g->harga_per_hari, 0, ',', '.') }}/hari)
                                    </option>
                                @endforeach
                            </select>
                            @error('gedung_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                @endauth

                <div class="mb-3">
                    <label for="tanggal_pemesanan" class="form-label">Tanggal Pemesanan</label>
                    <input type="date" name="tanggal_pemesanan" id="tanggal_pemesanan" class="form-control @error('tanggal_pemesanan') is-invalid @enderror" value="{{ old('tanggal_pemesanan', $pemesanan->tanggal_pemesanan) }}" required>
                    @error('tanggal_pemesanan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
                        <input type="time" name="waktu_mulai" id="waktu_mulai" class="form-control @error('waktu_mulai') is-invalid @enderror" value="{{ old('waktu_mulai', \Carbon\Carbon::parse($pemesanan->waktu_mulai)->format('H:i')) }}" required>
                        @error('waktu_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                        <input type="time" name="waktu_selesai" id="waktu_selesai" class="form-control @error('waktu_selesai') is-invalid @enderror" value="{{ old('waktu_selesai', \Carbon\Carbon::parse($pemesanan->waktu_selesai)->format('H:i')) }}" required>
                        @error('waktu_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="catatan_klien" class="form-label">Catatan Klien</label>
                    <textarea name="catatan_klien" id="catatan_klien" class="form-control @error('catatan_klien') is-invalid @enderror" rows="3">{{ old('catatan_klien', $pemesanan->catatan_klien) }}</textarea>
                    @error('catatan_klien')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @auth
                    {{-- Bagian ini hanya untuk ADMIN --}}
                    @if(Auth::user()->role === 'admin')
                        <div class="mb-3">
                            <label for="total_harga" class="form-label">Total Harga</label>
                            <input type="number" name="total_harga" id="total_harga" class="form-control @error('total_harga') is-invalid @enderror" value="{{ old('total_harga', $pemesanan->total_harga) }}" step="any" required>
                            @error('total_harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status Pemesanan</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="pending" {{ old('status', $pemesanan->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="dikonfirmasi" {{ old('status', $pemesanan->status) == 'dikonfirmasi' ? 'selected' : '' }}>Dikonfirmasi</option>
                                <option value="ditolak" {{ old('status', $pemesanan->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="selesai" {{ old('status', $pemesanan->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ old('status', $pemesanan->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="catatan_admin" class="form-label">Catatan Admin</label>
                            <textarea name="catatan_admin" id="catatan_admin" class="form-control @error('catatan_admin') is-invalid @enderror" rows="3">{{ old('catatan_admin', $pemesanan->catatan_admin) }}</textarea>
                            @error('catatan_admin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif
                @endauth

                <div class="mb-3">
                    <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran</label>
                    @if($pemesanan->bukti_pembayaran)
                        <div class="mb-2">
                            <img src="{{ asset($pemesanan->bukti_pembayaran) }}" alt="Bukti Pembayaran Saat Ini" class="img-thumbnail" style="max-width: 200px;">
                            <p class="text-muted mt-1">Bukti pembayaran saat ini</p>
                        </div>
                    @endif
                    <input type="file" name="bukti_pembayaran" id="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror">
                    @error('bukti_pembayaran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="form-text text-muted">Unggah file gambar (JPEG, PNG, JPG, GIF, SVG, maks 2MB).</small>
                </div>

                <button type="submit" class="btn btn-primary">Perbarui Pemesanan</button>
                <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
