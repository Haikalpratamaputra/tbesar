@extends('layouts.app') {{-- Menggunakan layout 'layouts.app' --}}

@section('title', 'Daftar Akun Baru - Aplikasi Sewa Gedung') {{-- Judul halaman yang lebih spesifik --}}

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5"> {{-- Menggunakan col-md-7 dan col-lg-5 untuk tampilan yang lebih terpusat --}}
            <div class="card auth-card shadow-lg border-0"> {{-- Menambahkan shadow dan menghilangkan border --}}
                <div class="card-header bg-primary text-white text-center py-3 rounded-top"> {{-- Header lebih menarik --}}
                    <h4 class="mb-0">{{ __('Buat Akun Baru') }}</h4>
                    <i class="fas fa-user-plus fa-2x mt-2"></i> {{-- Ikon lebih besar dan di tengah --}}
                </div>

                <div class="card-body p-4">
                    {{-- Pesan sukses/gagal akan ditampilkan via SweetAlert di layouts.app --}}
                    
                    <form method="POST" action="{{ route('register.store') }}"> {{-- Sesuaikan dengan nama rute 'register.store' --}}
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">{{ __('Nama Lengkap') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                       placeholder="Masukkan nama lengkap Anda">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Alamat Email') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" required autocomplete="email"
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
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="new-password"
                                       placeholder="Buat kata sandi Anda">
                                <button class="btn btn-outline-secondary toggle-password" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <small class="form-text text-muted">Minimal 8 karakter</small>
                        </div>

                        <div class="mb-3">
                            <label for="password-confirm" class="form-label">{{ __('Konfirmasi Kata Sandi') }}</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <input id="password-confirm" type="password" class="form-control"
                                       name="password_confirmation" required autocomplete="new-password"
                                       placeholder="Konfirmasi kata sandi Anda">
                                <button class="btn btn-outline-secondary toggle-password" type="button" id="togglePasswordConfirm">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            {{-- Validasi untuk password_confirmation otomatis ditangani oleh 'confirmed' di validasi password --}}
                            {{-- Namun, jika ada error spesifik, bisa ditampilkan di sini --}}
                            @error('password_confirmation')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input @error('terms') is-invalid @enderror" id="terms" name="terms" required {{ old('terms') ? 'checked' : '' }}>
                            <label class="form-check-label" for="terms">
                                Saya setuju dengan <a href="#" class="text-primary text-decoration-none">Ketentuan Layanan</a> dan <a href="#" class="text-primary text-decoration-none">Kebijakan Privasi</a>
                            </label>
                            @error('terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill">
                                <i class="fas fa-user-plus me-2"></i>{{ __('Daftar') }}
                            </button>
                        </div>

                        <hr class="my-4">

                        <div class="text-center">
                            <p class="mb-0 text-muted">Sudah punya akun?</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary mt-2 rounded-pill"> {{-- Sesuaikan dengan rute 'login' --}}
                                <i class="fas fa-sign-in-alt me-2"></i>{{ __('Masuk') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Custom CSS untuk halaman register (jika Anda ingin membuatnya terpisah dari app.blade.php) --}}
{{-- Atau bisa digabung ke app.blade.php jika desainnya konsisten --}}
<style>
    body {
        background-color: var(--background-body); /* Menggunakan warna dari app.blade.php */
    }
    .auth-card {
        border-radius: 12px;
        overflow: hidden;
    }
    .auth-card .card-header {
        border-bottom: none;
    }
    .auth-card .card-body {
        background-color: white;
    }
    .input-group-text {
        background-color: var(--primary-soft-blue);
        color: white;
        border-color: var(--primary-soft-blue);
        border-right: none;
    }
    .input-group .form-control {
        border-right: none; /* Hilangkan border kanan input agar menyatu dengan button */
    }
    .input-group .btn-outline-secondary {
        border-left: none; /* Hilangkan border kiri button agar menyatu dengan input */
        color: var(--dark-gray); /* Warna ikon mata */
    }
    .input-group .btn-outline-secondary:hover {
        background-color: var(--light-gray);
    }
    .form-control:focus + .input-group-text {
        border-color: var(--primary-soft-blue);
        box-shadow: 0 0 0 0.25rem rgba(106, 155, 216, 0.25);
    }
    .btn-primary.rounded-pill {
        font-weight: 600;
        letter-spacing: 0.5px;
    }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi untuk toggle visibility password
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const passwordInput = this.parentElement.querySelector('input[type="password"], input[type="text"]');
                const icon = this.querySelector('i');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });

        // Contoh validasi tambahan untuk checkbox terms jika diperlukan di sisi klien
        // const registerForm = document.querySelector('form[action="{{ route('register.store') }}"]');
        // if (registerForm) {
        //     registerForm.addEventListener('submit', function(event) {
        //         const termsCheckbox = document.getElementById('terms');
        //         if (!termsCheckbox.checked) {
        //             alert('Anda harus menyetujui Ketentuan Layanan dan Kebijakan Privasi.');
        //             event.preventDefault(); // Mencegah form disubmit
        //         }
        //     });
        // }
    });
</script>
@endpush
