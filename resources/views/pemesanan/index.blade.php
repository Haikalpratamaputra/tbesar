@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Pemesanan</h2>
        <a href="{{ route('pemesanan.create') }}" class="btn btn-success">Buat Pemesanan Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="bg-primary text-white">
                <tr>
                    <th>No.</th>
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <th>Pemesan</th>
                        @endif
                    @endauth
                    <th>Gedung</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th style="width: 200px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pemesanan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <td>{{ $item->user->name }}</td>
                        @endif
                    @endauth
                    <td>{{ $item->gedung->nama_gedung }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pemesanan)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->waktu_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->waktu_selesai)->format('H:i') }}</td>
                    <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge @if($item->status == 'pending') bg-warning text-dark @elseif($item->status == 'dikonfirmasi') bg-success @elseif($item->status == 'ditolak' || $item->status == 'dibatalkan') bg-danger @else bg-info @endif">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('pemesanan.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                        @auth
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('pemesanan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('pemesanan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pemesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @elseif(Auth::id() === $item->user_id && $item->status === 'pending')
                                {{-- Klien bisa upload/ubah bukti pembayaran selama status pending --}}
                                <a href="{{ route('pemesanan.edit', $item->id) }}" class="btn btn-secondary btn-sm">Upload Bukti</a>
                            @endif
                        @endauth
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ Auth::user()->role === 'admin' ? '8' : '7' }}" class="text-center">Tidak ada data pemesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
