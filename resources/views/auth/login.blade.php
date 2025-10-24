@extends('layouts.app') {{-- Menggunakan layout 'layouts.app' yang sudah kita sesuaikan --}}

@section('title', 'Login Aplikasi Sewa Gedung') {{-- Judul halaman yang lebih spesifik --}}

@section('content')
<div class="container py-5"> {{-- Menambahkan padding vertikal --}}
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5"> {{-- Menggunakan col-md-7 dan col-lg-5 untuk tampilan yang lebih terpusat --}}
            <div class="card auth-card shadow-lg border-0"> {{-- Menambahkan shadow dan menghilangkan border untuk estetika --}}
                <div class="card-header bg-primary text-white text-center py-3 rounded-top"> {{-- Header lebih menarik --}}
                    <h4 class="mb-0">{{ __('Masuk ke Akun Anda') }}</h4> {{-- Teks lebih spesifik --}}
                    <i class="fas fa-user-circle fa-2x mt-2"></i> {{-- Ikon lebih besar dan di tengah --}}
                </div>

                <div class="card-body p-4">
                    {{-- Menampilkan pesan sukses atau gagal dari session --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if(session('failed'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('failed') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.proses') }}"> {{-- Sesuaikan dengan nama rute 'login.proses' --}}
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Alamat Email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                {{-- Menghapus atribut 'name' yang duplikat --}}
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                       placeholder="Masukkan alamat email Anda">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('Kata Sandi') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                {{-- Menghapus atribut 'name' yang duplikat --}}
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="current-password"
                                       placeholder="Masukkan kata sandi Anda">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember"
                                       id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    {{ __('Ingat Saya') }}
                                </label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="text-primary text-decoration-none" href="{{ route('password.request') }}">
                                    {{ __('Lupa Kata Sandi?') }}
                                </a>
                            @endif
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill"> {{-- Tombol login lebih menarik --}}
                                <i class="fas fa-sign-in-alt me-2"></i>{{ __('Masuk') }}
                            </button>
                        </div>

                        <hr class="my-4">

                        <div class="text-center">
                            <p class="mb-0 text-muted">Belum punya akun?</p> {{-- Teks lebih baik --}}
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary mt-2 rounded-pill"> {{-- Sesuaikan dengan rute 'register' --}}
                                <i class="fas fa-user-plus me-2"></i>{{ __('Buat Akun Baru') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Custom CSS untuk halaman login (jika Anda ingin membuatnya terpisah dari app.blade.php) --}}
{{-- Atau bisa digabung ke app.blade.php jika desainnya konsisten --}}
<style>
    body {
        background-color: var(--soft-gray); /* Menggunakan warna dari app.blade.php */
    }
    .auth-card {
        border-radius: 12px;
        overflow: hidden; /* Penting untuk rounded corners pada card-header */
    }
    .auth-card .card-header {
        border-bottom: none;
    }
    .auth-card .card-body {
        background-color: white;
    }
    .input-group-text {
        background-color: var(--primary-blue-light);
        color: white;
        border-color: var(--primary-blue-light);
    }
    .form-control:focus + .input-group-text {
        border-color: var(--primary-blue-light);
        box-shadow: 0 0 0 0.25rem rgba(74, 137, 220, 0.25);
    }
    .btn-primary.rounded-pill {
        font-weight: 600;
        letter-spacing: 0.5px;
    }
</style>
@endsection
