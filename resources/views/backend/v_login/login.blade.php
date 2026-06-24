<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Sistem Manajemen Mahasiswa</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>

        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body{
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f7fe;
            overflow-x: hidden;
        }

        .login-container{
            min-height: 100vh;
        }

        /* ========================================
           LEFT SIDE
        ======================================== */

        .login-left{
            position: relative;
            background:
                linear-gradient(
                    rgba(13,110,253,0.85),
                    rgba(13,110,253,0.85)
                ),
                url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1470&auto=format&fit=crop');

            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 80px;
            color: white;
            overflow: hidden;
        }

        .login-left::before{
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255,255,255,0.08);
            border-radius: 50%;
            top: -150px;
            right: -120px;
            filter: blur(20px);
        }

        .login-left::after{
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            bottom: -120px;
            left: -80px;
            filter: blur(10px);
        }

        .overlay-content{
            position: relative;
            z-index: 2;
            max-width: 560px;
            text-align: center;
            animation: fadeUp 0.8s ease;
        }

        .overlay-content h1{
            font-size: 58px;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 24px;
        }

        .overlay-content p{
            font-size: 19px;
            line-height: 1.9;
            opacity: 0.95;
        }

        /* STATS */

        .hero-stats{
            margin-top: 55px;
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .hero-stats div{
            min-width: 130px;
            padding: 20px 24px;
            border-radius: 18px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.12);
        }

        .hero-stats h2{
            font-weight: 800;
            margin-bottom: 5px;
        }

        .hero-stats small{
            opacity: 0.9;
        }

        /* ========================================
           RIGHT SIDE
        ======================================== */

        .login-right{
            background: white;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 40px;
        }

        .login-card{
            width: 100%;
            max-width: 430px;
            animation: fadeUp 0.8s ease;
        }

        /* BACK LINK */

        .back-link{
            display: inline-block;
            margin-bottom: 18px;
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .back-link:hover{
            color: #0d6efd;
        }

        /* LOGO */

        .logo-box{
            width: 95px;
            height: 95px;
            margin: 0 auto 20px auto;
            border-radius: 28px;
            background: linear-gradient(135deg, #0d6efd, #4f8cff);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(13,110,253,0.3);
        }

        .logo-box i{
            font-size: 42px;
            color: white;
        }

        /* TITLE */

        .login-title{
            font-size: 34px;
            font-weight: 800;
            color: #0f172a;
            text-align: center;
            margin-bottom: 10px;
        }

        .login-subtitle{
            text-align: center;
            color: #64748b;
            margin-bottom: 30px;
            font-size: 17px;
        }

        /* FORM */

        .form-label{
            font-weight: 600;
            margin-bottom: 10px;
        }

        .input-group-text{
            border-radius: 16px 0 0 16px;
            border: 1px solid #dbe3f0;
            background: #f8fafc;
        }

        .form-control{
            height: 58px;
            border-radius: 0 16px 16px 0;
            border: 1px solid #dbe3f0;
            background: #f8fafc;
            transition: 0.3s;
        }

        .form-control:focus{
            background: white;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13,110,253,0.2);
        }

        /* BUTTON */

        .btn-login{
            height: 58px;
            border-radius: 16px;
            font-size: 17px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-login:hover{
            transform: translateY(-2px);
        }

        .google-btn{
            height: 58px;
            border-radius: 16px;
            border: 1px solid #dbe3f0;
            background: white;
            font-weight: 600;
            transition: 0.3s;
        }

        .google-btn:hover{
            background: #f8fafc;
        }

        /* CAMERA */

        #reader{
            width: 100%;
            margin-top: 18px;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #dbe3f0;
        }

        /* DIVIDER */

        .divider{
            display: flex;
            align-items: center;
            margin: 22px 0;
        }

        .divider::before,
        .divider::after{
            content: '';
            flex: 1;
            height: 1px;
            background: #dbe3f0;
        }

        .divider span{
            margin: 0 15px;
            color: #94a3b8;
            font-size: 14px;
        }

        /* ALERT */

        .alert{
            border-radius: 16px;
        }

        /* FOOTER */

        .footer-text{
            margin-top: 30px;
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
        }

        /* ANIMATION */

        @keyframes fadeUp{

            from{
                opacity: 0;
                transform: translateY(30px);
            }

            to{
                opacity: 1;
                transform: translateY(0);
            }

        }

        /* RESPONSIVE */

        @media(max-width: 991px){

            .login-left{
                display: none;
            }

            .login-right{
                padding: 30px 20px;
            }

            .login-title{
                font-size: 30px;
            }

            body{
                overflow-y: auto;
            }

        }

    </style>

</head>

<body>

<div class="container-fluid">

    <div class="row login-container">

        {{-- LEFT SIDE --}}
        <div class="col-lg-7 login-left">

            <div class="overlay-content">

                <h1>
                    Kelola Data Mahasiswa Lebih Mudah
                </h1>

                <p>
                    Sistem informasi akademik modern berbasis Laravel
                    untuk pengelolaan mahasiswa, program studi,
                    laporan akademik, dan dashboard statistik kampus.
                </p>

                {{-- STATS --}}
                <div class="hero-stats">

                    <div>
                        <h2>5000+</h2>
                        <small>Mahasiswa</small>
                    </div>

                    <div>
                        <h2>25</h2>
                        <small>Program Studi</small>
                    </div>

                    <div>
                        <h2>120+</h2>
                        <small>Dosen</small>
                    </div>

                </div>

            </div>

        </div>

        {{-- RIGHT SIDE --}}
        <div class="col-lg-5 login-right">

            <div class="login-card">

                {{-- BACK --}}
                <a href="{{ route('home') }}" class="back-link">
                    <i class="bi bi-arrow-left me-2"></i>
                    Kembali ke Beranda
                </a>

                {{-- LOGO --}}
                <div class="text-center mb-3">

                    <div class="logo-box">
                        <i class="bi bi-mortarboard-fill"></i>
                    </div>

                </div>

                {{-- TITLE --}}
                <h2 class="login-title">
                    Selamat Datang
                </h2>

                <p class="login-subtitle">
                    Silakan login ke akun Anda
                </p>

                {{-- ERROR --}}
                @if ($errors->any())

                    <div class="alert alert-danger">

                        <i class="bi bi-exclamation-circle me-2"></i>
                        {{ $errors->first() }}

                    </div>

                @endif

                {{-- FORM --}}
                <form action="{{ route('login.authenticate') }}" method="POST">

                    @csrf

                    {{-- EMAIL / NIM --}}
                    <div class="mb-3">

                        <label class="form-label">
                            Email / NIM
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input
                                type="text"
                                name="nim"
                                class="form-control"
                                placeholder="Masukkan email atau NIM"
                                value="{{ old('nim') }}"
                                autocomplete="username"
                                required
                            >

                        </div>

                    </div>

                    {{-- PASSWORD --}}
                    <div class="mb-4">

                        <label class="form-label">
                            Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >

                        </div>

                    </div>

                    {{-- LOGIN BUTTON --}}
                    <button
                        type="submit"
                        class="btn btn-primary w-100 btn-login shadow-sm"
                    >

                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Masuk

                    </button>

                    {{-- DIVIDER --}}
                    <div class="divider">
                        <span>ATAU</span>
                    </div>

                    {{-- GOOGLE LOGIN --}}
                    <a
                        href="{{ route('auth.redirect') }}"
                        class="btn google-btn w-100 d-flex align-items-center justify-content-center"
                    >

                        <img
                            src="https://cdn-icons-png.flaticon.com/512/281/281764.png"
                            width="22"
                            class="me-3"
                            alt="Google"
                        >

                        Login dengan Google

                    </a>
                    

                    {{-- SCAN BARCODE --}}
                    <button
                        type="button"
                        class="btn btn-dark w-100 mt-3 btn-login"
                        onclick="startScanner()"
                    >

                        <i class="bi bi-upc-scan me-2"></i>
                        Scan Barcode

                    </button>

                    {{-- CAMERA --}}
                    <div id="reader"></div>

                    {{-- LINK PENDAFTARAN --}}
                    <div class="text-center mt-4">
                        <span style="color: #64748b; font-size: 14px;">Belum punya akun? </span>
                        <a href="{{ route('register') }}" style="color: #0d6efd; font-size: 14px; text-decoration: none; font-weight: 600;">
                            Daftar di sini
                        </a>
                    </div>

                </form>

                {{-- FOOTER --}}
                <div class="footer-text">

                    © {{ date('Y') }} Sistem Manajemen Mahasiswa

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>

    async function startScanner() {

        const html5QrCode = new Html5Qrcode("reader");

        try {

            const devices = await Html5Qrcode.getCameras();

            if (devices && devices.length) {

                await html5QrCode.start(

                    devices[0].id,

                    {
                        fps: 10,
                        qrbox: 250
                    },

                    async function(decodedText) {

                    console.log(decodedText);

                        // STOP CAMERA
                        await html5QrCode.stop();

                        try {

                            // KIRIM KE LARAVEL
                            const response = await fetch('/scan-login', {

                                method: 'POST',

                                headers: {

                                    'Content-Type': 'application/json',

                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'

                                },

                                body: JSON.stringify({

                                    barcode: decodedText

                                })

                            });

                            const data = await response.json();

                            console.log(data);

                            // LOGIN BERHASIL
                            if (data.success) {

                                alert('Login berhasil');

                                // REDIRECT KE DASHBOARD
                                window.location.href = data.redirect;

                            } else {

                                alert(data.message);

                            }

                        } catch (error) {

                            console.log(error);

                            alert('Terjadi kesalahan saat login');

                        }

                    },

                    function(errorMessage) {

                        // scanner berjalan

                    }

                );

            }

        } catch (err) {

            console.log(err);

            alert("Kamera tidak ditemukan");

        }

    }

</script>

</body>
</html>


</script>

</body>
</html>