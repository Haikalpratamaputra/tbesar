@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Fasilitas</h2>
        <a href="{{ route('fasilitas.create') }}" class="btn btn-success">Tambah Fasilitas Baru</a>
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
                    <th>Nama Fasilitas</th>
                    <th>Ikon</th>
                    <th style="width: 200px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fasilitas as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_fasilitas }}</td>
                    <td>
                        @if($item->ikon)
                            @if(Str::startsWith($item->ikon, 'fa-'))
                                <i class="fas {{ $item->ikon }} fa-lg"></i> {{-- Contoh untuk Font Awesome --}}
                            @else
                                <img src="{{ asset($item->ikon) }}" alt="Ikon" style="width: 30px; height: 30px; object-fit: cover;">
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('fasilitas.show', $item->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('fasilitas.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('fasilitas.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Tidak ada data fasilitas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
