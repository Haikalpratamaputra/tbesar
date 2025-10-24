@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Gedung</h2>
        <a href="{{ route('gedung.create') }}" class="btn btn-success">Tambah Gedung Baru</a>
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
                    <th>Nama Gedung</th>
                    <th>Alamat</th>
                    <th>Kapasitas</th>
                    <th>Harga/Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gedung as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_gedung }}</td>
                    <td>{{ $item->alamat }}</td>
                    <td>{{ number_format($item->kapasitas) }}</td>
                    <td>Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge @if($item->status_ketersediaan == 'tersedia') bg-success @elseif($item->status_ketersediaan == 'tidak_tersedia') bg-danger @else bg-warning @endif">
                            {{ ucfirst(str_replace('_', ' ', $item->status_ketersediaan)) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('gedung.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('gedung.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('gedung.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus gedung ini? Semua pemesanan terkait juga akan terhapus.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data gedung.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
