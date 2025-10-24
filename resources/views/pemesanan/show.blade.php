@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Detail Pemesanan #{{ $pemesanan->id }}</h2>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="card-text"><strong>Pemesanan Oleh:</strong> {{ $pemesanan->user->name }}</p>
                    <p class="card-text"><strong>Email Pemesan:</strong> {{ $pemesanan->user->email }}</p>
                    <p class="card-text"><strong>Gedung yang Dipesan:</strong> {{ $pemesanan->gedung->nama_gedung }}</p>
                    <p class="card-text"><strong>Alamat Gedung:</strong> {{ $pemesanan->gedung->alamat }}</p>
                </div>
                <div class="col-md-6">
                    <p class="card-text"><strong>Tanggal Pemesanan:</strong> {{ \Carbon\Carbon::parse($pemesanan->tanggal_pemesanan)->format('d F Y') }}</p>
                    <p class="card-text"><strong>Waktu:</strong> {{ \Carbon\Carbon::parse($pemesanan->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($pemesanan->waktu_selesai)->format('H:i') }}</p>
                    <p class="card-text"><strong>Total Harga:</strong> Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</p>
                    <p class="card-text">
                        <strong>Status:</strong>
                        <span class="badge @if($pemesanan->status == 'pending') bg-warning text-dark @elseif($pemesanan->status == 'dikonfirmasi') bg-success @elseif($pemesanan->status == 'ditolak' || $pemesanan->status == 'dibatalkan') bg-danger @else bg-info @endif">
                            {{ ucfirst($pemesanan->status) }}
                        </span>
                    </p>
                </div>
            </div>

            <hr>

            <h5>Catatan:</h5>
            <p><strong>Dari Klien:</strong> {{ $pemesanan->catatan_klien ?? '-' }}</p>
            <p><strong>Dari Admin:</strong> {{ $pemesanan->catatan_admin ?? '-' }}</p>

            <hr>

            <h5>Bukti Pembayaran:</h5>
            @if($pemesanan->bukti_pembayaran)
                <div class="text-center">
                    <img src="{{ asset($pemesanan->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="img-fluid rounded border p-1" style="max-width: 400px; height: auto;">
                    <p class="text-muted mt-2">Klik gambar untuk melihat lebih jelas</p>
                </div>
            @else
                <p>Belum ada bukti pembayaran diunggah.</p>
            @endif
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">Kembali ke Daftar Pemesanan</a>
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('pemesanan.edit', $pemesanan->id) }}" class="btn btn-warning">Edit Pemesanan</a>
                @else {{-- Asumsi ini untuk klien yang ingin upload bukti bayar --}}
                    {{-- Anda bisa membuat route terpisah untuk upload bukti bayar jika ingin --}}
                    {{-- Atau arahkan ke halaman edit dengan field bukti bayar saja yang bisa diisi --}}
                    <a href="{{ route('pemesanan.edit', $pemesanan->id) }}" class="btn btn-warning">Unggah/Ubah Bukti Pembayaran</a>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
