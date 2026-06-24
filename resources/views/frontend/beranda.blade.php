<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Manajemen Mahasiswa</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- AOS Animation --}}
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>

        html{
            scroll-behavior: smooth;
        }

        body{
            font-family: 'Segoe UI', sans-serif;
            background: #f5f7fb;
            overflow-x: hidden;
        }

        .custom-navbar{
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            transition: 0.3s;
        }

        .nav-custom{
            font-weight: 600;
            position: relative;
            transition: 0.3s;
        }

        .nav-custom::after{
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0%;
            height: 3px;
            background: #0d6efd;
            transition: 0.3s;
            border-radius: 10px;
        }

        .nav-custom:hover::after,
        .nav-custom.active::after{
            width: 100%;
        }

        .hero-carousel img{
            height: 100vh;
            object-fit: cover;
            filter: brightness(0.45);
        }

        .hero-content{
            position: absolute;
            top: 50%;
            left: 10%;
            transform: translateY(-50%);
            z-index: 10;
            color: white;
            max-width: 700px;
        }

        .hero-title{
            font-size: 68px;
            font-weight: 800;
            line-height: 1.1;
        }

        .section-title{
            font-size: 42px;
            font-weight: 800;
            color: #0d6efd;
        }

        .feature-card{
            transition: 0.4s;
            border-radius: 24px;
            overflow: hidden;
        }

        .feature-card:hover{
            transform: translateY(-10px);
        }

        .stats-box{
            border-radius: 24px;
            transition: 0.3s;
        }

        .stats-box:hover{
            transform: scale(1.05);
        }

        .facility-img{
            height: 230px;
            object-fit: cover;
        }

        .testimonial-card{
            border-radius: 24px;
            transition: 0.3s;
        }

        .testimonial-card:hover{
            transform: translateY(-5px);
        }

        .icon-btn{
            width: 45px;
            height: 45px;
        }

        .login-btn{
            transition: 0.3s;
        }

        .login-btn:hover{
            transform: translateY(-3px);
        }

        .news-card img{
            height: 220px;
            object-fit: cover;
        }

        footer{
            background: #0f172a;
        }

        #backToTop{
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 50px;
            height: 50px;
            display: none;
            z-index: 999;
        }

        @media(max-width:768px){

            .hero-title{
                font-size: 42px;
            }

            .hero-content{
                left: 5%;
                right: 5%;
            }

        }

    </style>

</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-light fixed-top custom-navbar py-3 shadow-sm">

    <div class="container">

        <a class="navbar-brand fw-bold text-primary fs-4" href="#">
            <i class="bi bi-mortarboard-fill me-2"></i>
            SIMAHA
        </a>

        <button class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <i class="bi bi-list fs-2"></i>

        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav mx-auto gap-lg-3 text-center">

                <li class="nav-item">
                    <a class="nav-link nav-custom active" href="#beranda">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-custom" href="#statistik">
                        Statistik
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-custom" href="#fasilitas">
                        Fasilitas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-custom" href="#berita">
                        Berita
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link nav-custom" href="#testimoni">
                        Testimoni
                    </a>
                </li>

            </ul>

            <div class="d-flex align-items-center gap-3 justify-content-center mt-4 mt-lg-0">

                <button class="btn btn-light rounded-circle shadow-sm icon-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#searchModal">

                    <i class="bi bi-search"></i>

                </button>

                <button class="btn btn-light rounded-circle shadow-sm position-relative icon-btn">

                    <i class="bi bi-bell"></i>

                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                    </span>

                </button>

                <a href="{{ route('login') }}"
                   class="btn btn-primary rounded-pill px-4 py-2 shadow-sm login-btn">

                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Login

                </a>

            </div>

        </div>

    </div>

</nav>

{{-- HERO --}}
<section id="beranda">

<div id="heroCarousel"
     class="carousel slide hero-carousel"
     data-bs-ride="carousel">

    <div class="carousel-inner">

        <div class="carousel-item active">

            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1470&auto=format&fit=crop"
                 class="d-block w-100">

        </div>

        <div class="carousel-item">

            <img src="https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=1470&auto=format&fit=crop"
                 class="d-block w-100">

        </div>

        <div class="carousel-item">

            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=1470&auto=format&fit=crop"
                 class="d-block w-100">

        </div>

    </div>

    {{-- HERO CONTENT --}}
    <div class="hero-content" data-aos="fade-up">

        <h1 class="hero-title mb-4">
            Sistem Informasi Akademik Modern
        </h1>

        <p class="fs-5 opacity-75 mb-4">

            Platform digital berbasis Laravel untuk pengelolaan data mahasiswa,
            program studi, dashboard statistik, dan laporan akademik kampus.

        </p>

        <a href="{{ route('login') }}"
           class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow">

            <i class="bi bi-arrow-right-circle me-2"></i>
            Masuk Login

        </a>

    </div>

</div>

</section>

{{-- STATISTIK --}}
<section id="statistik" class="py-5 bg-white">

    <div class="container">

        <div class="row g-4 text-center">

            <div class="col-md-3">

                <div class="stats-box bg-primary text-white p-4 shadow-sm">

                    <h1 class="fw-bold">5000+</h1>
                    <p class="mb-0">Mahasiswa Aktif</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="stats-box bg-success text-white p-4 shadow-sm">

                    <h1 class="fw-bold">25</h1>
                    <p class="mb-0">Program Studi</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="stats-box bg-warning text-white p-4 shadow-sm">

                    <h1 class="fw-bold">120+</h1>
                    <p class="mb-0">Dosen Profesional</p>

                </div>

            </div>

            <div class="col-md-3">

                <div class="stats-box bg-danger text-white p-4 shadow-sm">

                    <h1 class="fw-bold">50+</h1>
                    <p class="mb-0">Prestasi Nasional</p>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- FASILITAS --}}
<section id="fasilitas" class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Fasilitas Kampus
            </h2>

            <p class="text-muted">
                Mendukung kegiatan belajar modern dan nyaman
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card border-0 shadow-sm feature-card">

                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1471&auto=format&fit=crop"
                         class="card-img-top facility-img">

                    <div class="card-body p-4">

                        <h4 class="fw-bold">
                            Smart Classroom
                        </h4>

                        <p class="text-muted">
                            Ruang kelas modern dengan teknologi digital.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow-sm feature-card">

                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1470&auto=format&fit=crop"
                         class="card-img-top facility-img">

                    <div class="card-body p-4">

                        <h4 class="fw-bold">
                            Laboratorium
                        </h4>

                        <p class="text-muted">
                            Lab komputer lengkap untuk praktik mahasiswa.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow-sm feature-card">

                    <img src="https://images.unsplash.com/photo-1498243691581-b145c3f54a5a?q=80&w=1470&auto=format&fit=crop"
                         class="card-img-top facility-img">

                    <div class="card-body p-4">

                        <h4 class="fw-bold">
                            Perpustakaan Digital
                        </h4>

                        <p class="text-muted">
                            Akses ribuan buku dan jurnal online.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- BERITA --}}
<section id="berita" class="py-5 bg-white">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Berita Kampus
            </h2>

            <p class="text-muted">
                Informasi dan kegiatan terbaru kampus
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden news-card">

                    <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=1470&auto=format&fit=crop">

                    <div class="card-body p-4">

                        <h5 class="fw-bold">
                            Seminar Teknologi AI
                        </h5>

                        <p class="text-muted">
                            Seminar nasional mengenai perkembangan AI modern.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden news-card">

                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1470&auto=format&fit=crop">

                    <div class="card-body p-4">

                        <h5 class="fw-bold">
                            Kompetisi Mahasiswa
                        </h5>

                        <p class="text-muted">
                            Mahasiswa meraih juara tingkat nasional.
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

               

            </div>

        </div>

    </div>

</section>

{{-- TESTIMONI --}}
<section id="testimoni" class="py-5">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">
                Testimoni Mahasiswa
            </h2>

        </div>

        <div class="row g-4">

            <div class="col-md-4">

                <div class="card border-0 shadow-sm p-4 testimonial-card">

                    <p class="text-muted">
                        “Sistemnya sangat membantu pengelolaan akademik jadi lebih cepat.”
                    </p>

                    <h6 class="fw-bold mb-0">
                        Rifaldi 
                    </h6>

                    <small class="text-muted">
                        Akuntansi
                    </small>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow-sm p-4 testimonial-card">

                    <p class="text-muted">
                        “Tampilan modern dan mudah digunakan oleh mahasiswa.”
                    </p>

                    <h6 class="fw-bold mb-0">
                        Andi
                    </h6>

                    <small class="text-muted">
                        Sistem Informasi
                    </small>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card border-0 shadow-sm p-4 testimonial-card">

                    <p class="text-muted">
                        “Dashboard statistik sangat membantu monitoring data.”
                    </p>

                    <h6 class="fw-bold mb-0">
                        Rina
                    </h6>

                    <small class="text-muted">
                        Ilmu Komunikasi
                    </small>

                </div>

            </div>

        </div>

    </div>

</section>

{{-- CTA --}}
<section class="py-5 bg-primary text-white text-center">

    <div class="container">

        <h2 class="fw-bold mb-4">
            Mulai Kelola Data Akademik Sekarang
        </h2>

        <a href="{{ route('login') }}"
           class="btn btn-light btn-lg rounded-pill px-5">

            Login Dashboard

        </a>

    </div>

</section>

{{-- FOOTER --}}
<footer id="kontak" class="text-white py-5">

    <div class="container">

        <div class="row">

            <div class="col-md-6">

                <h4 class="fw-bold mb-3">
                    SIMAHA
                </h4>

                <p class="opacity-75">
                    Sistem Manajemen Data Mahasiswa 
                </p>

            </div>

            <div class="col-md-6 text-md-end">

                <p class="opacity-75 mb-1">
                    © {{ date('Y') }} SIMAHA
                </p>

                <p class="opacity-75">
                    All Rights Reserved
                </p>

            </div>

        </div>

    </div>

</footer>

{{-- SEARCH MODAL --}}
<div class="modal fade" id="searchModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4">

            <div class="modal-body p-4">

                <h4 class="fw-bold mb-4">
                    Cari Informasi
                </h4>

                <input type="text"
                       class="form-control form-control-lg rounded-4"
                       placeholder="Cari berita, fasilitas, dll...">

            </div>

        </div>

    </div>

</div>

{{-- BACK TO TOP --}}
<button id="backToTop"
        class="btn btn-primary rounded-circle shadow-lg">

    <i class="bi bi-arrow-up"></i>

</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>

    AOS.init({
        duration: 1000
    });

    // BACK TO TOP
    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', () => {

        if(window.scrollY > 300){

            backToTop.style.display = 'block';

        }else{

            backToTop.style.display = 'none';

        }

    });

    backToTop.addEventListener('click', () => {

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    });

</script>

</body>
</html>