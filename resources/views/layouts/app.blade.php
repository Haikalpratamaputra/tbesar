<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sewa Gedung Serbaguna')</title> {{-- Judul default untuk aplikasi --}}

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" xintegrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-soft-blue: #6a9bd8; /* Warna biru muda */
            --primary-blue: #4a89dc;     /* Warna biru utama */
            --primary-dark-blue: #3a70c2;/* Warna biru gelap */
            --light-gray: #f8fafc;       /* Abu-abu sangat muda */
            --dark-gray: #64748b;        /* Abu-abu gelap untuk teks */
            --background-body: #f5f9ff;  /* Warna latar belakang body */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--background-body);
            color: var(--dark-gray);
        }

        .navbar {
            background-color: var(--primary-soft-blue) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Menambahkan bayangan */
        }

        .navbar-brand, .nav-link {
            color: white !important;
            font-weight: 500;
        }

        .navbar-brand {
            font-weight: 700; /* Lebih tebal untuk brand */
            font-size: 1.35rem;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 5px; /* Sedikit melengkung saat hover/active */
        }

        .btn-primary {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark-blue);
            border-color: var(--primary-dark-blue);
            transform: translateY(-1px); /* Efek sedikit naik */
            box-shadow: 0 4px 10px rgba(74, 137, 220, 0.3); /* Bayangan saat hover */
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(106, 155, 216, 0.15);
            border: none;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(106, 155, 216, 0.25);
        }

        .auth-card {
            max-width: 500px;
            margin: 0 auto;
        }

        .input-group-text {
            background-color: var(--primary-soft-blue); /* Warna ikon input group */
            border-right: none;
            color: white;
            border-radius: 0.375rem 0 0 0.375rem; /* Hanya di kiri yang melengkung */
        }

        .form-control:focus {
            border-color: var(--primary-soft-blue);
            box-shadow: 0 0 0 0.2rem rgba(106, 155, 216, 0.25);
        }

        .text-primary {
            color: var(--primary-blue) !important;
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animated {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Dropdown custom styling */
        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .dropdown-item {
            color: var(--text-dark);
        }
        .dropdown-item:hover {
            background-color: var(--light-gray);
            color: var(--primary-blue);
        }
    </style>

    @stack('styles')

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"> {{-- Menggunakan route('home') --}}
                <i class="fas fa-building me-2"></i> {{-- Ikon gedung --}}
                Sewa Gedung Serbaguna
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    {{-- Navigasi untuk halaman utama aplikasi --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    
                    {{-- Navigasi Gedung --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('gedung.*') ? 'active' : '' }}" href="{{ route('gedung.index') }}">
                            <i class="fas fa-building me-1"></i> Gedung
                        </a>
                    </li>
                    {{-- Navigasi Fasilitas --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('fasilitas.*') ? 'active' : '' }}" href="{{ route('fasilitas.index') }}">
                            <i class="fas fa-couch me-1"></i> Fasilitas
                        </a>
                    </li>
                    {{-- Navigasi Pemesanan --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pemesanan.*') ? 'active' : '' }}" href="{{ route('pemesanan.index') }}">
                            <i class="fas fa-calendar-alt me-1"></i> Pemesanan
                        </a>
                    </li>

                    {{-- Link Autentikasi --}}
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Masuk</a> {{-- Menggunakan route('login') --}}
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Daftar</a> {{-- Menggunakan route('register') --}}
                            </li>
                        @endif
                    @else
                        <li class="nav-item dropdown">
                            <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>

                            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="{{ route('dashboard') }}"> {{-- Link ke dashboard --}}
                                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                </a>
                                {{-- Jika ada halaman profil/pengaturan user, bisa ditambahkan di sini --}}
                                {{-- <li><a class="dropdown-item" href="#">Profile Settings</a></li> --}}
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                    <a class="dropdown-item" href="#"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                       <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="bg-dark text-white text-center py-3 mt-5"> {{-- Footer lebih sederhana dan modern --}}
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Sistem Informasi Sewa Gedung Serbaguna. Semua Hak Dilindungi.</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Custom Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Apply fadeIn animation to elements with .animated class
            const animatedElements = document.querySelectorAll('.animated');
            animatedElements.forEach((el, index) => {
                el.style.animationDelay = `${index * 0.1}s`;
            });

            // SweetAlert for success messages
            @if ($message = Session::get('success'))
                Swal.fire({
                    title: "Berhasil!",
                    text: "{{ $message }}",
                    icon: "success",
                    confirmButtonText: "OK",
                    timer: 3000, // Otomatis menutup setelah 3 detik
                    timerProgressBar: true
                });
            @endif

            // SweetAlert for error messages (e.g., from validation 'failed' key)
            @if ($message = Session::get('failed'))
                Swal.fire({
                    title: "Gagal!",
                    text: "{{ $message }}",
                    icon: "error",
                    confirmButtonText: "OK",
                    timer: 5000,
                    timerProgressBar: true
                });
            @endif

            // SweetAlert for validation errors (from $errors bag)
            @if ($errors->any())
                Swal.fire({
                    title: "Ada Kesalahan Input!",
                    html: `
                        <ul class="text-start m-0 p-0" style="list-style-type: none;">
                            @foreach ($errors->all() as $error)
                                <li><i class="fas fa-times-circle text-danger me-2"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    icon: "error",
                    confirmButtonText: "OK"
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
