<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Informasi Mahasiswa</title>

    <!-- Bootstrap -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>

        body{
            background-color:#f8f9fa;
            overflow-x:hidden;
        }

        /* ========================= */
        /* SIDEBAR */
        /* ========================= */
        .sidebar{
            min-height:100vh;
            background:#0d6efd;
            color:#fff;
            padding-top:20px;
        }

        .sidebar-title{
            font-size:20px;
            font-weight:700;
            padding:0 20px 20px;
        }

        .sidebar a{
            color:#fff;
            text-decoration:none;
            padding:12px 20px;
            display:flex;
            align-items:center;
            gap:10px;
            transition:0.3s;
            border-radius:10px;
            margin:4px 10px;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.15);
        }

        .active-menu{
            background:#0b5ed7;
        }

        /* ========================= */
        /* CONTENT */
        /* ========================= */
        .main-content{
            padding:20px;
        }

        .navbar{
            border-radius:14px;
        }

        /* ========================= */
        /* PROFILE */
        /* ========================= */
        .profile-avatar{
            width:42px;
            height:42px;
            object-fit:cover;
        }

        /* ========================= */
        /* DARK MODE */
        /* ========================= */
        [data-bs-theme="dark"] body{
            background:#121212;
            color:#e0e0e0;
        }

        [data-bs-theme="dark"] .bg-white{
            background:#1e1e1e !important;
            color:#e0e0e0 !important;
        }

        [data-bs-theme="dark"] .dropdown-menu{
            background:#1e1e1e;
            color:#fff;
        }

        [data-bs-theme="dark"] .dropdown-item{
            color:#fff;
        }

        [data-bs-theme="dark"] .dropdown-item:hover{
            background:#2b2b2b;
        }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">

            <div class="sidebar-title">

                SIMAHA

            </div>

            {{-- ====================================== --}}
            {{-- SIDEBAR ADMIN --}}
            {{-- ====================================== --}}
            @if(auth()->user()->role == 'admin')

                {{-- DASHBOARD --}}
                <a href="{{ route('beranda') }}"
                   class="{{ request()->routeIs('beranda') ? 'active-menu' : '' }}">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

                {{-- MAHASISWA --}}
                <a href="{{ route('mahasiswa.index') }}"
                   class="{{ request()->routeIs('mahasiswa.*') ? 'active-menu' : '' }}">

                    <i class="bi bi-people"></i>
                    Mahasiswa

                </a>

                {{-- PRODI --}}
                <a href="{{ route('prodi.index') }}"
                   class="{{ request()->routeIs('prodi.*') ? 'active-menu' : '' }}">

                    <i class="bi bi-mortarboard"></i>
                    Program Studi

                </a>

                {{-- LAPORAN --}}
                <a href="{{ route('laporan.index') }}"
                   class="{{ request()->routeIs('laporan.*') ? 'active-menu' : '' }}">

                    <i class="bi bi-file-earmark-bar-graph"></i>
                    Laporan

                </a>

     

            @endif


            {{-- ====================================== --}}
            {{-- SIDEBAR MAHASISWA --}}
            {{-- ====================================== --}}
            @if(auth()->user()->role == 'mahasiswa')

                {{-- DASHBOARD --}}
                {{-- SUDAH LANGSUNG KE /dashboard --}}
                <a href="{{ route('dashboard') }}"
                   class="{{ request()->routeIs('dashboard') ? 'active-menu' : '' }}">

                    <i class="bi bi-speedometer2"></i>
                    Dashboard

                </a>

                {{-- KHS --}}
                <a href="{{ route('khs.index') }}"
                   class="{{ request()->is('khs*') ? 'active-menu' : '' }}">

                    <i class="bi bi-journal-text"></i>
                    KHS / Nilai

                </a>

                {{-- JADWAL --}}
                <a href="{{ route('jadwal.kuliah') }}"
                   class="{{ request()->is('jadwal-kuliah*') ? 'active-menu' : '' }}">

                    <i class="bi bi-calendar-week"></i>
                    Jadwal Kuliah

                </a>

                {{-- PENGUMUMAN --}}
                <a href="{{ route('pengumuman.index') }}"
                    class="{{ request()->routeIs('pengumuman.*') ? 'active-menu' : '' }}">

                    <i class="bi bi-megaphone"></i>
                    Pengumuman

                </a>

                {{-- KARTU --}}
                <a href="{{ route('kartu.mahasiswa') }}"
                   class="{{ request()->is('kartu-mahasiswa*') ? 'active-menu' : '' }}">

                    <i class="bi bi-person-badge"></i>
                    Kartu Mahasiswa

                </a>

          {{-- LAPORAN / KELUHAN MAHASISWA --}}
<a href="{{ route('mahasiswa.laporan.create') }}"
   class="{{ request()->is('mahasiswa/laporan*') ? 'active-menu' : '' }}">

   <i class="bi bi-file-earmark-text"></i>
   Laporan

</a>

            @endif

        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 main-content">

            <!-- NAVBAR -->
            <nav class="navbar navbar-light bg-white shadow-sm mb-4 px-4 py-3 d-flex justify-content-between align-items-center">

                <span class="navbar-brand mb-0 fw-bold">

                    Sistem Informasi Mahasiswa

                </span>

                <!-- PROFILE -->
                <div class="dropdown">

                    <div class="d-flex align-items-center"
                         id="profileDropdown"
                         data-bs-toggle="dropdown"
                         style="cursor:pointer;">

                        <div class="text-end me-3">

                            <span class="d-block fw-semibold">

                                {{ auth()->user()->nama ?? auth()->user()->name ?? 'User' }}

                            </span>

                            <small class="text-muted text-capitalize">

                                {{ auth()->user()->role ?? 'mahasiswa' }}

                            </small>

                        </div>

                        <div class="position-relative">

                            <img
                                src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->nama ?? auth()->user()->name ?? 'User') }}"
                                class="rounded-circle border border-2 border-primary profile-avatar"
                                alt="Profile"
                            >

                            <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-light rounded-circle"
                                  style="width:12px;height:12px;">
                            </span>

                        </div>

                    </div>

                    <!-- DROPDOWN -->
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3">

                        {{-- PROFILE --}}
                        <li>

                            <a class="dropdown-item d-flex align-items-center py-2"
                               href="{{ route('profile.index') }}">

                                <i class="bi bi-person me-2"></i>
                                Profile

                            </a>

                        </li>

                        {{-- DARK MODE --}}
                        <li>

                            <a class="dropdown-item d-flex align-items-center py-2"
                               href="#"
                               id="darkModeToggle">

                                <i class="bi bi-moon me-2"
                                   id="darkModeIcon"></i>

                                <span id="darkModeText">
                                    Dark Mode
                                </span>

                            </a>

                        </li>

                        {{-- LOGOUT --}}
                        <li>

                            <form action="{{ route('logout') }}"
                                  method="POST">

                                @csrf

                                <button type="submit"
                                        class="dropdown-item d-flex align-items-center py-2">

                                    <i class="bi bi-box-arrow-right me-2"></i>
                                    Logout

                                </button>

                            </form>

                        </li>

                    </ul>

                </div>

            </nav>

            {{-- CONTENT --}}
            @yield('content')

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DARK MODE -->
<script>

    document.addEventListener("DOMContentLoaded", function(){

        const toggle = document.getElementById('darkModeToggle');
        const icon   = document.getElementById('darkModeIcon');
        const text   = document.getElementById('darkModeText');
        const html   = document.documentElement;

        // Load theme
        if(localStorage.getItem('theme') === 'dark'){

            html.setAttribute('data-bs-theme', 'dark');

            icon.classList.replace('bi-moon', 'bi-sun');

            text.innerText = 'Light Mode';

        }

        // Toggle theme
        toggle.addEventListener('click', function(e){

            e.preventDefault();

            if(html.getAttribute('data-bs-theme') === 'dark'){

                html.removeAttribute('data-bs-theme');

                localStorage.setItem('theme', 'light');

                icon.classList.replace('bi-sun', 'bi-moon');

                text.innerText = 'Dark Mode';

            }else{

                html.setAttribute('data-bs-theme', 'dark');

                localStorage.setItem('theme', 'dark');

                icon.classList.replace('bi-moon', 'bi-sun');

                text.innerText = 'Light Mode';

            }

        });

    });

</script>

{{-- SCRIPT TAMBAHAN --}}
@yield('scripts')

</body>
</html>