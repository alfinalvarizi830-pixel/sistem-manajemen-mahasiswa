<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            background-color: #f8fafc;
        }
        [data-bs-theme="dark"] body {
            background-color: #121212;
            color: #e0e0e0;
        }
        [data-bs-theme="dark"] .bg-white {
            background-color: #1e1e1e !important;
            color: #e0e0e0 !important;
            border-color: #333 !important;
        }
        [data-bs-theme="dark"] .navbar-light .navbar-brand,
        [data-bs-theme="dark"] .text-secondary {
            color: #e0e0e0 !important;
        }

        /* SIDEBAR STYLING - ICON ONLY COLLAPSED */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            transition: all 0.3s ease-in-out;
            z-index: 1040;
            border-right: 1px solid #e5e7eb;
            overflow-x: hidden;
        }

        [data-bs-theme="dark"] .sidebar {
            background-color: #1e1e1e;
            border-right-color: #333;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 1030;
            opacity: 0;
            transition: opacity 0.3s ease-in-out;
        }

        .sidebar-header {
            margin-bottom: 25px;
            padding: 0 25px;
            white-space: nowrap;
            transition: opacity 0.3s;
        }

        .sidebar-title {
            font-size: 14px;
            letter-spacing: 1px;
            color: #10b981;
        }

        .sidebar a {
            padding: 8px 25px;
            text-decoration: none;
            font-size: 15px;
            color: #4b5563;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            white-space: nowrap;
        }

        [data-bs-theme="dark"] .sidebar a {
            color: #d1d5db;
        }

        .sidebar a .icon-box {
            width: 42px;
            height: 42px;
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 6px;
            margin-right: 15px;
            transition: all 0.3s;
            flex-shrink: 0;
        }

        [data-bs-theme="dark"] .sidebar a .icon-box {
            background-color: #2d3748;
        }

        .sidebar a i {
            font-size: 18px;
            color: #1f2937;
        }

        [data-bs-theme="dark"] .sidebar a i {
            color: #e2e8f0;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: transparent;
        }

        .sidebar a:hover .icon-box, .sidebar a.active .icon-box {
            background-color: #e2e8f0;
        }

        [data-bs-theme="dark"] .sidebar a:hover .icon-box, 
        [data-bs-theme="dark"] .sidebar a.active .icon-box {
            background-color: #4a5568;
        }

        .menu-text {
            transition: opacity 0.3s;
            font-weight: 500;
        }

        [data-bs-theme="dark"] #sidebarToggle {
            background-color: #1e1e1e !important;
            border-color: #333 !important;
        }

        /* Desktop Behavior */
        @media (min-width: 769px) {
            .sidebar {
                transform: translateX(0);
            }
            .sidebar.collapsed {
                width: 90px;
            }
            .sidebar.collapsed .sidebar-header {
                opacity: 0;
                pointer-events: none;
            }
            .sidebar.collapsed .menu-text {
                opacity: 0;
                pointer-events: none;
            }
            .sidebar.collapsed a {
                padding-left: 24px;
            }
            .main-content {
                margin-left: 250px;
                padding: 30px;
                width: calc(100% - 250px);
                transition: all 0.3s ease-in-out;
            }
            .main-content.expanded {
                margin-left: 90px;
                width: calc(100% - 90px);
            }
        }

        /* Mobile Behavior */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 15px;
                width: 100%;
                transition: all 0.3s ease-in-out;
            }
            .sidebar-overlay.show {
                display: block;
                opacity: 1;
            }
        }

        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
    </style>
    @yield('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="d-flex">
    <!-- SIDEBAR KONSISTEN -->
    <div class="sidebar">
        
        <div class="sidebar-header">
            <span class="sidebar-title fw-bold">MENU</span>
        </div>

        <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
            <div class="icon-box"><i class="fas fa-home"></i></div>
            <span class="menu-text">Dashboard</span>
        </a>

        <a href="{{ route('mahasiswa.index') }}" class="{{ request()->routeIs('mahasiswa.*') ? 'active' : '' }}">
            <div class="icon-box"><i class="fas fa-user-friends"></i></div>
            <span class="menu-text">Mahasiswa</span>
        </a>

        <a href="{{ route('prodi.index') }}" class="{{ request()->routeIs('prodi.*') ? 'active' : '' }}">
            <div class="icon-box"><i class="fas fa-book"></i></div>
            <span class="menu-text">Prodi</span>
        </a>

        @if(auth()->user()->role == 'admin')
    <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <div class="icon-box"><i class="fas fa-file-alt"></i></div>
        <span class="menu-text">Data Keluhan</span>
    </a>
@endif

        @if(auth()->user()->role == 'mahasiswa')
       <a href="{{ route('mahasiswa.laporan.riwayat') }}" class="{{ request()->routeIs('mahasiswa.laporan.riwayat') ? 'active' : '' }}">
        <div class="icon-box"><i class="fas fa-history"></i></div>
        <span class="menu-text">Riwayat Keluhan</span>
        </a>
        @endif

    </div>

    <!-- ISI HALAMAN -->
    <div class="main-content">
        <!-- TOP NAVBAR -->
        <nav class="navbar navbar-light bg-white shadow-sm mb-4 px-3 d-flex justify-content-between align-items-center rounded">
            <div class="d-flex align-items-center">
                <button id="sidebarToggle" class="btn bg-white border text-success p-2 me-3 shadow-sm rounded-3">
                    <i class="fas fa-list fs-5"></i>
                </button>
                <span class="navbar-brand mb-0 h5 fw-bold text-secondary">
                    Sistem Informasi Mahasiswa
                </span>
            </div>

            <div class="dropdown">
                <div class="d-flex align-items-center" id="profileDropdownAdmin" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <div class="text-end me-3">
                        <span class="d-block text-secondary fw-semibold" style="line-height: 1.2;">{{ auth()->user()->nama ?? auth()->user()->name ?? 'Admin' }}</span>
                        <small class="text-muted text-capitalize" style="font-size: 0.8rem;">{{ auth()->user()->role ?? 'admin' }}</small>
                    </div>
                    
                    <div class="position-relative">
                        @if(auth()->check() && isset(auth()->user()->foto) && auth()->user()->foto)
                            <img src="{{ asset('storage/' . auth()->user()->foto) }}" alt="Profile" class="rounded-circle object-fit-cover border border-2 border-primary" style="width: 40px; height: 40px;">
                        @else
                            <img src="{{ asset('default-avatar.png') }}" alt="Profile" class="rounded-circle object-fit-cover border border-2 border-secondary" style="width: 40px; height: 40px;" onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->nama ?? auth()->user()->name ?? 'Admin') }}&background=random'">
                        @endif
                        <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-light rounded-circle" style="width: 12px; height: 12px;"></span>
                    </div>
                </div>
                
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3" aria-labelledby="profileDropdownAdmin">
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2" href="#">
                            <i class="fas fa-user-circle me-2 fs-5"></i>Profile
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center py-2" href="#" id="darkModeToggle">
                            <i class="fas fa-moon me-2 fs-5" id="darkModeIcon"></i> <span id="darkModeText">Dark Mode</span>
                        </a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0 p-0">
                            @csrf
                            <button type="submit" class="dropdown-item d-flex align-items-center py-2">
                                <i class="fas fa-sign-out-alt me-2 fs-5"></i> Log Out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const darkModeToggle = document.getElementById('darkModeToggle');
        const darkModeIcon = document.getElementById('darkModeIcon');
        const darkModeText = document.getElementById('darkModeText');
        const html = document.documentElement;

        // Sidebar Toggle Logic
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        const mainContent = document.querySelector('.main-content');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const toggleIcon = sidebarToggle ? sidebarToggle.querySelector('i') : null;

        function toggleSidebar() {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-open');
                sidebarOverlay.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
            }
            
            // Animasi ikon
            if (toggleIcon) {
                if (sidebar.classList.contains('mobile-open') || (!sidebar.classList.contains('collapsed') && window.innerWidth > 768)) {
                    toggleIcon.classList.remove('fa-bars', 'fa-list');
                    toggleIcon.classList.add('fa-times');
                } else {
                    toggleIcon.classList.remove('fa-times');
                    toggleIcon.classList.add('fa-list');
                }
            }
        }

        if (sidebarToggle) {
            // Set ikon awal sesuai state
            if (window.innerWidth > 768 && !sidebar.classList.contains('collapsed')) {
                toggleIcon.classList.remove('fa-bars', 'fa-list');
                toggleIcon.classList.add('fa-times');
            }

            sidebarToggle.addEventListener('click', function(e) {
                e.preventDefault();
                toggleSidebar();
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                toggleSidebar();
            });
        }

        // Swipe Gesture (Fitur Geser di Mobile)
        let touchstartX = 0;
        let touchendX = 0;

        document.addEventListener('touchstart', e => {
            touchstartX = e.changedTouches[0].screenX;
        });

        document.addEventListener('touchend', e => {
            touchendX = e.changedTouches[0].screenX;
            handleGesture();
        });

        function handleGesture() {
            if (window.innerWidth <= 768) {
                if (touchendX < touchstartX - 50) {
                    // Geser ke kiri (tutup)
                    if (sidebar.classList.contains('mobile-open')) {
                        toggleSidebar();
                    }
                }
                if (touchendX > touchstartX + 50) {
                    // Geser ke kanan (buka dari kiri tepi)
                    if (!sidebar.classList.contains('mobile-open') && touchstartX < 30) {
                        toggleSidebar();
                    }
                }
            }
        }
        
        // Cek localStorage
        if (localStorage.getItem('theme') === 'dark') {
            html.setAttribute('data-bs-theme', 'dark');
            if(darkModeIcon) {
                darkModeIcon.classList.remove('fa-moon');
                darkModeIcon.classList.add('fa-sun');
            }
            if(darkModeText) darkModeText.innerText = 'Light Mode';
        }

        if(darkModeToggle) {
            darkModeToggle.addEventListener('click', function(e) {
                e.preventDefault();
                
                if (html.getAttribute('data-bs-theme') === 'dark') {
                    html.removeAttribute('data-bs-theme');
                    localStorage.setItem('theme', 'light');
                    darkModeIcon.classList.remove('fa-sun');
                    darkModeIcon.classList.add('fa-moon');
                    darkModeText.innerText = 'Dark Mode';
                } else {
                    html.setAttribute('data-bs-theme', 'dark');
                    localStorage.setItem('theme', 'dark');
                    darkModeIcon.classList.remove('fa-moon');
                    darkModeIcon.classList.add('fa-sun');
                    darkModeText.innerText = 'Light Mode';
                }
            });
        }
    });
</script>

@yield('scripts')
</body>
</html>