<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Informasi') }} - @yield('title', 'Sewa Gedung Serbaguna')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" xintegrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Fonts (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @stack('styles')

    <style>
        :root {
            --primary-50: #f0f9ff;
            --primary-100: #e0f2fe;
            --primary-200: #bae6fd;
            --primary-300: #7dd3fc;
            --primary-400: #38bdf8;
            --primary-500: #0ea5e9;
            --primary-600: #0284c7;
            --primary-700: #0369a1;
            --primary-800: #075985;
            --primary-900: #0c4a6e;
            --primary-950: #082f49;

            --secondary-500: #ec4899; /* For notification badges */
            --dark-color: #1e293b;   /* Dark text color */
            --light-color: #f8fafc;  /* Light background color */
            --sidebar-width: 260px;  /* Sidebar width */
            --header-height: 70px;   /* Header height */
            --footer-height: 60px;   /* Footer height */
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); /* Standard transition effect */
            --border-radius: 12px;   /* Standard border radius */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-color);
            color: #334155;
            overflow-x: hidden;
            height: 100vh;
        }

        /* Header - Glass Morphism Effect */
        .navbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width); /* Default: positioned right of sidebar */
            right: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            height: var(--header-height);
            z-index: 1030;
            transition: var(--transition);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0 1rem;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-700) !important;
            transition: var(--transition);
            font-size: 1.35rem; /* Slightly larger brand text */
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .navbar-brand:hover {
            color: var(--primary-900) !important;
            transform: translateX(2px);
        }

        .navbar-brand .logo-icon {
            font-size: 1.5rem;
            color: var(--primary-500);
        }

        /* Navbar links in header */
        .navbar-nav .nav-link {
            color: var(--primary-700) !important;
            font-weight: 500;
            padding: 0.5rem 1rem;
            margin: 0 0.2rem;
            border-radius: 4px;
            transition: var(--transition);
        }
        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: var(--primary-900) !important;
            background-color: var(--primary-100);
        }

        /* Sidebar - Modern Glass Effect */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            width: var(--sidebar-width);
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            z-index: 1025;
            overflow-y: auto;
            padding-top: var(--header-height); /* Offset for fixed header */
            padding-bottom: var(--footer-height);
            border-right: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            flex-direction: column;
        }

        .sidebar-content {
            flex-grow: 1;
            padding: 1rem 0;
        }

        .sidebar .nav-link {
            color: #475569;
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 1rem;
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            text-decoration: none;
        }

        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--primary-500);
            transform: translateX(-100%);
            transition: var(--transition);
            border-radius: 0 var(--border-radius) var(--border-radius) 0;
        }

        .sidebar .nav-link:hover {
            color: var(--primary-700);
            background: rgba(14, 165, 233, 0.1);
            transform: translateX(5px);
        }

        .sidebar .nav-link:hover::before {
            transform: translateX(0);
        }

        .sidebar .nav-link.active {
            color: white;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-700));
            box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.3);
        }

        .sidebar .nav-link.active::before {
            display: none;
        }

        .sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 12px;
            transition: var(--transition);
            font-size: 1.1rem;
        }

        .sidebar .nav-link.active i {
            color: white;
        }

        /* Main Content - Modern Layout */
        .main-content {
            position: fixed;
            top: var(--header-height);
            left: var(--sidebar-width);
            right: 0;
            bottom: var(--footer-height);
            padding: 2rem;
            overflow-y: auto;
            transition: var(--transition);
            background-color: #f1f5f9;
            z-index: 1010;
        }

        /* Footer */
        footer {
            position: fixed;
            bottom: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--footer-height);
            background: white;
            color: #64748b;
            padding: 1rem 2rem;
            transition: var(--transition);
            box-shadow: 0 -1px 3px rgba(0, 0, 0, 0.05);
            z-index: 1030;
            display: flex;
            align-items: center;
        }

        /* Responsive Adjustments */
        @media (max-width: 991.98px) { /* Bootstrap medium breakpoint */
            .sidebar {
                transform: translateX(-100%);
                z-index: 1040;
                padding-top: 0;
                background: rgba(255, 255, 255, 0.95);
            }

            .sidebar.show {
                transform: translateX(0);
                box-shadow: 2px 0 30px rgba(0, 0, 0, 0.2);
            }

            .navbar {
                left: 0; /* Navbar spans full width on mobile */
            }

            .main-content {
                left: 0; /* Main content spans full width on mobile */
                bottom: 0; /* No fixed footer in mobile main content area */
                height: calc(100vh - var(--header-height)); /* Adjust height */
            }

            footer {
                left: 0; /* Footer spans full width on mobile */
                position: relative; /* Make footer relative on mobile to scroll with content */
                width: 100%;
                margin-top: 0;
                display: block; /* Ensure visibility */
            }
             .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0,0,0,0.5);
                z-index: 1035;
            }
        }

        /* Smooth scroll behavior */
        .main-content {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar styles */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-300);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-400);
        }

        /* Card styles - Modern with hover effect */
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            overflow: hidden;
            background: white;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(14, 165, 233, 0.2);
            border-color: rgba(14, 165, 233, 0.2);
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            color: white;
            font-weight: 600;
            border-bottom: none;
        }

        /* Button styles */
        .btn {
            border-radius: var(--border-radius);
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: var(--transition);
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            box-shadow: 0 4px 6px rgba(14, 165, 233, 0.2);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-600), var(--primary-700));
            transform: translateY(-2px);
            box-shadow: 0 6px 8px rgba(14, 165, 233, 0.3);
        }

        /* Dropdown styles */
        .dropdown-menu {
            border-radius: var(--border-radius);
            border: none;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            padding: 0.5rem;
            animation: fadeInDropdown 0.2s ease-out;
        }

        @keyframes fadeInDropdown {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            border-radius: 8px;
            padding: 0.5rem 1rem;
            margin: 0.15rem 0;
            transition: var(--transition);
        }

        .dropdown-item:hover {
            background: var(--primary-100);
            color: var(--primary-700);
        }

        /* Avatar styles */
        .avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            overflow: hidden;
            transition: var(--transition);
        }

        .avatar-sm {
            width: 36px;
            height: 36px;
        }

        .avatar-md {
            width: 48px;
            height: 48px;
        }

        .avatar-initial {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            color: white;
            font-weight: 600;
        }

        /* Badge styles */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
            border-radius: 50rem;
        }

        /* Notification badge */
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.65rem;
            background: var(--secondary-500);
            color: white;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        /* Animation classes */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        .ripple {
            position: relative;
            overflow: hidden;
        }

        .ripple-effect {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        }

        @keyframes ripple {
            to {
                transform: scale(4);
                opacity: 0;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Floating action button */
        .fab {
            position: fixed;
            bottom: calc(var(--footer-height) + 20px);
            right: 20px;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-500), var(--primary-600));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(14, 165, 233, 0.3);
            z-index: 1000;
            transition: var(--transition);
            cursor: pointer;
        }

        .fab:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 6px 25px rgba(14, 165, 233, 0.4);
        }

        /* Modern input styles */
        .form-control {
            border-radius: var(--border-radius);
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary-300);
            box-shadow: 0 0 0 0.25rem rgba(14, 165, 233, 0.15);
        }

        /* Table styles */
        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table thead th {
            background-color: var(--primary-600);
            color: white;
            border-bottom: none;
        }

        .table-hover tbody tr:hover {
            background-color: var(--primary-50);
        }
    </style>
</head>
<body>
    @auth
        <!-- Fixed Header (only for authenticated users) -->
        <header>
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <button class="sidebar-toggle me-2 d-lg-none btn btn-sm btn-primary">
                        <i class="fas fa-bars text-white"></i>
                    </button>
                    <a class="navbar-brand d-none d-lg-flex" href="{{ route('dashboard') }}">
                        <i class="fas fa-building logo-icon"></i>
                        Sewa Gedung Serbaguna
                    </a>
                    <div class="collapse navbar-collapse" id="headerNavbarNav">
                        <ul class="navbar-nav ms-auto">
                            {{-- Authentication Links in Header for desktop (redundant if also in sidebar) --}}
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <div class="avatar avatar-sm me-2">
                                        <div class="avatar-initial"><i class="fas fa-user"></i></div>
                                    </div>
                                    {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form id="logout-form-header" action="{{ route('logout') }}" method="POST" class="d-none">
                                            @csrf
                                        </form>
                                        <a class="dropdown-item" href="#"
                                           onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                                           <i class="fas fa-sign-out-alt me-2"></i> Keluar
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </header>

        <!-- Fixed Sidebar (only for authenticated users) -->
        <div class="sidebar" data-aos="fade-right" data-aos-duration="500">
            <div class="sidebar-content">
                <div class="pt-4 px-3">
                    <div class="text-center mb-4">
                        <div class="avatar avatar-md mx-auto mb-2">
                            <div class="avatar-initial">
                                <i class="fas fa-user-alt"></i>
                            </div>
                        </div>
                        <h6 class="mb-0 fw-bold">{{ Auth::user()->name ?? 'Pengguna' }}</h6>
                        <small class="text-muted">{{ ucfirst(Auth::user()->role ?? 'Tamu') }}</small>
                    </div>

                    <ul class="nav flex-column">
                        <li class="nav-item" data-aos="fade-right" data-aos-delay="50">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item" data-aos="fade-right" data-aos-delay="100">
                            <a class="nav-link {{ request()->routeIs('gedung.*') ? 'active' : '' }}" href="{{ route('gedung.index') }}">
                                <i class="fas fa-building"></i>
                                <span>Gedung</span>
                            </a>
                        </li>
                        <li class="nav-item" data-aos="fade-right" data-aos-delay="150">
                            <a class="nav-link {{ request()->routeIs('fasilitas.*') ? 'active' : '' }}" href="{{ route('fasilitas.index') }}">
                                <i class="fas fa-couch"></i>
                                <span>Fasilitas</span>
                            </a>
                        </li>
                        <li class="nav-item" data-aos="fade-right" data-aos-delay="200">
                            <a class="nav-link {{ request()->routeIs('pemesanan.*') ? 'active' : '' }}" href="{{ route('pemesanan.index') }}">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Pemesanan</span>
                            </a>
                        </li>
                        @if (Auth::user()->hasRole('admin'))
                        <li class="nav-item" data-aos="fade-right" data-aos-delay="250">
                            <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                <i class="fas fa-users"></i>
                                <span>Manajemen Pengguna</span>
                            </a>
                        </li>
                        {{-- Contoh untuk rute laporan admin --}}
                        {{-- <li class="nav-item" data-aos="fade-right" data-aos-delay="300">
                            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.revenue') }}">
                                <i class="fas fa-chart-line"></i>
                                <span>Laporan</span>
                            </a>
                        </li> --}}
                        @endif
                        <li class="nav-item mt-auto" data-aos="fade-right" data-aos-delay="350">
                            <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" class="w-100">
                                @csrf
                                <button type="submit" class="nav-link d-flex align-items-center w-100 text-start">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Scrollable Main Content -->
        <main class="main-content">
            @yield('content')
        </main>

        <!-- Floating Action Button -->
        <div class="fab ripple" id="fabButton">
            <i class="fas fa-plus"></i>
        </div>

        <!-- Fixed Footer -->
        <footer class="animate__animated animate__fadeInUp">
            <div class="container-fluid text-center">
                <p class="mb-0">&copy; {{ date('Y') }} <strong>Sistem Informasi Sewa Gedung Serbaguna.</strong> All rights reserved.</p>
            </div>
        </footer>

    @else <!-- If Not Authenticated -->
        <main class="py-4">
            <div class="container">
                @yield('content')
            </div>
        </main>
    @endauth

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Initialize AOS animation
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.querySelector('.sidebar-toggle');
            const sidebar = document.querySelector('.sidebar');
            
            if (sidebarToggle && sidebar) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    if (sidebar.classList.contains('show')) {
                        const overlay = document.createElement('div');
                        overlay.className = 'sidebar-overlay';
                        document.body.appendChild(overlay);
                        overlay.addEventListener('click', function() {
                            sidebar.classList.remove('show');
                            document.body.removeChild(overlay);
                        });
                    } else {
                        const overlay = document.querySelector('.sidebar-overlay');
                        if (overlay) {
                            document.body.removeChild(overlay);
                        }
                    }
                });
            }

            // Close sidebar when clicking on a link (mobile)
            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 992) {
                        if (sidebar) sidebar.classList.remove('show');
                        const overlay = document.querySelector('.sidebar-overlay');
                        if (overlay) document.body.removeChild(overlay);
                    }
                });
            });

            // Adjust main content and footer position based on sidebar width
            function adjustLayout() {
                // Only adjust if navbar and footer elements exist
                const navbarElement = document.querySelector('.navbar');
                const footerElement = document.querySelector('footer');

                const headerHeight = navbarElement ? navbarElement.offsetHeight : 0;
                const footerHeight = footerElement ? footerElement.offsetHeight : 0;
                
                document.documentElement.style.setProperty('--header-height', `${headerHeight}px`);
                document.documentElement.style.setProperty('--footer-height', `${footerHeight}px`);

                const sidebarElement = document.querySelector('.sidebar');
                if (window.innerWidth >= 992) { // Desktop view
                    if (sidebarElement) sidebarElement.style.transform = 'translateX(0)'; // Ensure sidebar is visible
                    if (navbarElement) navbarElement.style.left = 'var(--sidebar-width)';
                    if (document.querySelector('.main-content')) document.querySelector('.main-content').style.left = 'var(--sidebar-width)';
                    if (footerElement) footerElement.style.left = 'var(--sidebar-width)';
                } else { // Mobile view
                    if (navbarElement) navbarElement.style.left = '0';
                    if (document.querySelector('.main-content')) document.querySelector('.main-content').style.left = '0';
                    if (footerElement) footerElement.style.left = '0';
                }
            }
            
            window.addEventListener('resize', adjustLayout);
            window.addEventListener('load', adjustLayout); // Initial adjustment on load

            // Ripple effect (for elements with .ripple class)
            document.querySelectorAll('.ripple').forEach(element => {
                element.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    ripple.className = 'ripple-effect';
                    
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.width = ripple.style.height = `${size}px`;
                    ripple.style.left = `${x}px`;
                    ripple.style.top = `${y}px`;
                    
                    this.appendChild(ripple);
                    
                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });
            
            // Floating action button click (example)
            const fabButton = document.getElementById('fabButton');
            if(fabButton) {
                fabButton.addEventListener('click', function() {
                    // This is an example, you can replace with your desired FAB action
                    Swal.fire({
                        icon: 'info',
                        title: 'FAB Ditekan!',
                        text: 'Tombol Floating Action Button berfungsi.',
                        showConfirmButton: false,
                        timer: 1500
                    });
                });
            }

            // SweetAlert for session messages
            @if(Session::has('success'))
                Swal.fire({
                    title: "Berhasil!",
                    text: "{{ Session::get('success') }}",
                    icon: "success",
                    confirmButtonText: "OK",
                    timer: 3000,
                    timerProgressBar: true
                });
            @endif

            @if(Session::has('failed'))
                Swal.fire({
                    title: "Gagal!",
                    text: "{{ Session::get('failed') }}",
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
