<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lost & Found - Universitas Amikom Yogyakarta')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4a148c; /* Deep Purple from logo */
            --secondary-color: #ffb300; /* Yellow/Gold from logo */
            --accent-color: #f57c00; /* Orange from logo */
            --bg-soft-purple: #faf5ff;
            --text-dark: #1e1b4b;
        }

        body { 
            font-family: 'Manrope', sans-serif; 
            background: linear-gradient(135deg, #f8fafc 0%, #faf5ff 100%);
            color: var(--text-dark);
            padding-top: 80px; /* Space for fixed navbar */
            min-height: 100vh;
        }

        /* Bootstrap Primary Color Overrides */
        .text-primary { color: var(--primary-color) !important; }
        .bg-primary { background-color: var(--primary-color) !important; }
        .border-primary { border-color: var(--primary-color) !important; }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: var(--secondary-color) !important;
            border-color: var(--secondary-color) !important;
            color: #000 !important;
        }
        .btn-outline-primary {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
        }

        /* Navbar Customization */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #f3f4f6;
            padding: 15px 0;
        }
        .navbar-brand { 
            font-weight: 800; 
            color: var(--primary-orange) !important; 
            font-size: 1.5rem;
        }
        .nav-link {
            font-weight: 600;
            color: #4b5563 !important;
            padding: 8px 16px !important;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        .nav-link:hover, .nav-item.active .nav-link {
            background: var(--primary-color);
            color: var(--secondary-color) !important;
            box-shadow: 0 4px 10px rgba(74, 20, 140, 0.2);
        }

        /* Buttons & Forms */
        .btn-primary-custom {
            background: var(--primary-color);
            border: none;
            color: white;
            border-radius: 50px;
            font-weight: 700;
            padding: 10px 24px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-primary-custom:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(255, 179, 0, 0.3);
            color: #000; /* Black text on yellow for contrast */
        }
        .form-control, .form-select {
            border-radius: 50px;
            padding: 12px 20px;
            border: 1px solid #e2e8f0;
            background-color: rgba(255, 255, 255, 0.9);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25);
            background-color: #fff;
        }

        /* Cards */
        .card-custom {
            border: none;
            border-radius: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            background: white;
            transition: transform 0.3s ease;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Badges */
        .badge-custom {
            border-radius: 50px;
            padding: 6px 12px;
            font-weight: 600;
            font-size: 0.8rem;
        }
        .badge-lost { background-color: #ffe4e6; color: #e11d48; } /* Rose */
        .badge-found { background-color: #ccfbf1; color: #0d9488; } /* Teal */
        
        .pill-category {
            background-color: white;
            border: 1px solid #e2e8f0;
            color: #475569;
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .pill-category:hover, .pill-category.active {
            background: var(--accent-color);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(245, 124, 0, 0.2);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" width="30" height="30" class="me-2 rounded-circle" style="object-fit: cover;">
                Lost & Found
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    @guest
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a class="btn btn-primary-custom w-100" href="{{ route('register') }}">Daftar</a>
                        </li>
                    @else
                        @if(Auth::user()->isAdmin())
                            <li class="nav-item ms-lg-2"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        @endif
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a class="btn btn-primary-custom w-100" href="{{ route('items.create') }}">
                                <i class="fas fa-plus me-1"></i> Lapor Barang
                            </a>
                        </li>
                        <li class="nav-item ms-lg-3 mt-3 mt-lg-0 dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center p-0" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <img src="{{ Auth::user()->avatar_url }}" alt="Profile" class="rounded-circle me-2" width="36" height="36" style="object-fit:cover;">
                                <span class="d-lg-none ms-2">{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-4 mt-2">
                                <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i>Profil Saya</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('items.my') }}"><i class="fas fa-list-check me-2"></i>Laporan Saya</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="fas fa-sign-out-alt me-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <main class="min-vh-100">
        @if(session('success'))
            <div class="container mt-4">
                <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="container mt-4">
                <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark text-white pt-5 pb-4 mt-5">
        <div class="container text-center">
            <h4 class="fw-bold text-white mb-3">
                <img src="{{ asset('images/logo.jpeg') }}" alt="Logo" width="24" height="24" class="me-2 rounded-circle bg-white p-1" style="object-fit: cover;">
                Lost & Found
            </h4>
            <p class="text-secondary mb-4">Membantu komunitas Amikom menemukan kembali barang yang hilang<br>dengan saling peduli dan berbagi informasi.</p>
            <hr class="border-secondary">
            <p class="text-secondary small mb-0">&copy; {{ date('Y') }} Universitas Amikom Yogyakarta.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript Lost & Fine -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Fitur Auto-Close Alert: Menghilangkan notifikasi sukses/error otomatis setelah 4 detik
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    // Menggunakan library Bootstrap untuk menutup alert dengan halus
                    let bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 4000); // 4000 ms = 4 detik
            });

            // 2. Efek Animasi Stagger pada Kartu Barang (Card)
            // Membuat kartu barang muncul satu per satu dengan halus saat halaman dimuat
            const cards = document.querySelectorAll('.card-custom');
            cards.forEach((card, index) => {
                // Set kondisi awal: transparan dan agak turun ke bawah
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'all 0.6s ease ' + (index * 0.1) + 's'; // Delay bertahap
                
                // Beri sedikit waktu tunggu lalu ubah ke posisi normal
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                    
                    // KUNCI PERBAIKAN: 
                    // Hapus inline style transisi dan transformasi setelah animasi selesai berjalan
                    // agar CSS hover default (.card-custom:hover) bisa berfungsi kembali saat disentuh mouse
                    setTimeout(() => {
                        card.style.transition = '';
                        card.style.transform = '';
                    }, 600); // 600ms adalah durasi animasi
                }, 150);
            });
        });
    </script>
</body>
</html>
