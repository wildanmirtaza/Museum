<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Museum - Data Pengunjung')</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Vite Assets (includes Bootstrap) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <style>
        :root {
            --sidebar-width: 250px;
            --sidebar-collapsed-width: 70px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        input:not([type="checkbox"]):not([type="radio"]):not([type="button"]):not([type="submit"]):not([type="reset"]),
        textarea {
            cursor: text;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid #dee2e6;
            transition: width 0.3s ease;
            z-index: 1040;
            overflow-x: hidden;
            display: block !important;
            visibility: visible !important;
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            white-space: nowrap;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
            transition: opacity 0.3s;
        }

        .sidebar-logo i {
            font-size: 1.5rem;
            color: #3b82f6;
        }

        .sidebar-section-title {
            padding: 0.75rem 1.5rem 0.25rem;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
            margin-bottom: 0.5rem;
        }

        .sidebar.collapsed .sidebar-logo {
            display: none;
        }

        .sidebar.collapsed .sidebar-header {
            justify-content: center;
        }

        .sidebar.collapsed .sidebar-toggle {
            margin: 0 auto;
        }

        .sidebar.collapsed .sidebar-section-title {
            display: none;
            margin-bottom: 1rem;
        }

        .sidebar-toggle {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
            color: #64748b;
            transition: transform 0.3s;
            display: block !important;
            visibility: visible !important;
        }

        .sidebar-toggle:hover {
            background-color: #e5e7eb;
            border-radius: 0.25rem;
        }

        .sidebar.collapsed .sidebar-toggle i {
            transform: rotate(180deg);
        }

        .sidebar-nav {
            padding: 1rem 0;
        }

        .nav-item {
            margin: 0.25rem 0.75rem;
        }

        .nav-link {
            padding: 0.75rem 1rem;
            color: #64748b;
            text-decoration: none;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .nav-link:hover {
            background-color: #e5e7eb;
            color: #3b82f6;
        }

        .nav-link.active {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }

        .nav-link i {
            width: 24px;
            text-align: center;
            font-size: 1.1rem;
        }

        .sidebar.collapsed .nav-link span {
            opacity: 0;
            width: 0;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s ease;
            min-height: 100vh;
            background: #f3f4f6;
        }

        .sidebar.collapsed~.main-wrapper {
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Top Navbar */
        .top-navbar {
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            padding: 1rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        /* Global Card Styling */
        .card {
            background: #fafbfc;
            border-color: #e5e7eb;
        }

        .card-header {
            background: #fafbfc;
        }

        .table-light {
            background: #f3f4f6;
        }

        /* Mobile Styles */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0 !important;
            }

            .sidebar-toggle {
                display: none !important;
            }

            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1039;
                opacity: 0;
                transition: opacity 0.3s ease-in-out;
            }

            .overlay.show {
                display: block;
                opacity: 1;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <i class="fas fa-landmark"></i>
                <span>Museum Kartini</span>
            </div>
            <button class="sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-chevron-left"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="sidebar-section-title mt-3">Pengunjung</div>
            <div class="nav-item">
                <a href="{{ route('pengunjung.hari-ini') }}"
                    class="nav-link {{ request()->routeIs('pengunjung.hari-ini') ? 'active' : '' }}">
                    <i class="fas fa-calendar-day"></i>
                    <span>Pengunjung Hari Ini</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('pengunjung.index') }}"
                    class="nav-link {{ request()->routeIs('pengunjung.index') ? 'active' : '' }}">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Pengunjung</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('pengunjung.statistik') }}"
                    class="nav-link {{ request()->routeIs('pengunjung.statistik') ? 'active' : '' }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Statistik Institusi</span>
                </a>
            </div>

            <div class="sidebar-section-title mt-3">Peminjaman</div>
            <div class="nav-item">
                <a href="{{ route('peminjaman-ruang.index') }}"
                    class="nav-link {{ request()->routeIs('peminjaman-ruang.*') ? 'active' : '' }}">
                    <i class="fas fa-handshake"></i>
                    <span>Peminjaman Ruang</span>
                </a>
            </div>

            <div class="sidebar-section-title mt-3">Buku</div>
            <div class="nav-item">
                <a href="{{ route('koleksi-buku.index') }}"
                    class="nav-link {{ request()->routeIs('koleksi-buku.*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i>
                    <span>Koleksi Buku</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg top-navbar">
            <div class="container-fluid">
                <button class="btn btn-link d-md-none text-dark" id="menuToggleMobile">
                    <i class="fas fa-bars fa-lg"></i>
                </button>

                <nav aria-label="breadcrumb" class="d-none d-md-block">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Museum Kartini</a></li>
                        <li class="breadcrumb-item active">@yield('breadcrumb', 'Dashboard')</li>
                    </ol>
                </nav>

                <div class="ms-auto">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-link dropdown-toggle text-decoration-none text-dark" type="button"
                                data-bs-toggle="dropdown">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                        style="width: 36px; height: 36px; font-size: 0.875rem;">
                                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                                    </div>
                                    <span class="d-none d-sm-inline">{{ auth()->user()->name ?? 'Admin' }}</span>
                                </div>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <div class="px-3 py-2 text-muted small">
                                        {{ auth()->user()->email ?? 'admin@museum.com' }}
                                    </div>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="{{ url('/profile') }}"><i
                                            class="fas fa-user me-2"></i>Profil</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="{{ url('/logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ url('/login') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-sign-in-alt me-1"></i>Login
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="container-fluid p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script>
        function autoDismissAlerts() {
            const alerts = document.querySelectorAll('.alert.alert-dismissible');
            if (!alerts.length) return;

            setTimeout(() => {
                alerts.forEach((alertEl) => {
                    const bsAlert = bootstrap.Alert.getOrCreateInstance(alertEl);
                    bsAlert.close();
                });
            }, 4000);
        }

        function initSidebar() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const menuToggleMobile = document.getElementById('menuToggleMobile');
            const overlay = document.getElementById('overlay');

            if (!sidebar) return;

            // Remove collapsed class by default
            sidebar.classList.remove('collapsed');

            // Load saved sidebar state (desktop only)
            if (window.innerWidth > 768) {
                const isCollapsed = localStorage.getItem('sidebarCollapsed');
                if (isCollapsed === 'true') {
                    sidebar.classList.add('collapsed');
                } else if (isCollapsed === null) {
                    // First time load - keep sidebar open
                    sidebar.classList.remove('collapsed');
                    localStorage.setItem('sidebarCollapsed', 'false');
                }
            }

            // Desktop sidebar toggle
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    sidebar.classList.toggle('collapsed');
                    localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
                });
            }

            // Mobile menu toggle
            if (menuToggleMobile) {
                menuToggleMobile.addEventListener('click', (e) => {
                    e.preventDefault();
                    sidebar.classList.toggle('show');
                    if (overlay) overlay.classList.toggle('show');
                });
            }

            // Close sidebar when clicking overlay
            if (overlay) {
                overlay.addEventListener('click', () => {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                });
            }

            // Close sidebar when clicking menu link on mobile
            if (window.innerWidth <= 768) {
                document.querySelectorAll('.nav-link').forEach(link => {
                    link.addEventListener('click', () => {
                        sidebar.classList.remove('show');
                        if (overlay) overlay.classList.remove('show');
                    });
                });
            }
        }

        // Initialize sidebar and auto-dismiss alerts when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                initSidebar();
                autoDismissAlerts();
            });
        } else {
            initSidebar();
            autoDismissAlerts();
        }
    </script>

    @stack('scripts')
</body>

</html>
