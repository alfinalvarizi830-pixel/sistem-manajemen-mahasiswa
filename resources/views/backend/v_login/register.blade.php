<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Sistem Manajemen Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #ffffff;
            min-height: 100vh;
        }
        .left-side {
            background: linear-gradient(rgba(13, 110, 253, 0.85), rgba(13, 110, 253, 0.95)), url('https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=1000') no-repeat center center;
            background-size: cover;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
        }
        .right-side {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 100px;
            overflow-y: auto;
        }
        .form-control {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 12px 16px 12px 45px;
            border-radius: 10px;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #0d6efd;
            box-shadow: none;
        }
        .input-group-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 10;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
        }
        .back-link {
            text-decoration: none;
            color: #64748b;
            font-weight: 500;
        }
        .back-link:hover {
            color: #0d6efd;
        }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 min-height-100" style="min-height: 100vh;">
        
        {{-- SISI KIRI (INFO GRAFIS) --}}
        <div class="col-lg-6 d-none d-lg-flex left-side">
            <h1 class="fw-bold mb-4" style="font-size: 3.5rem; line-height: 1.2;">Bergabung Bersama<br>SIMAHA</h1>
            <p class="fs-5 text-white-50 max-width-500">
                Sistem informasi akademik modern berbasis Laravel untuk pengelolaan mahasiswa, program studi, laporan akademik, dan dashboard statistik kampus.
            </p>
        </div>

        {{-- SISI KANAN (FORM) --}}
        <div class="col-lg-6 right-side">
            <div class="mb-4">
                <a href="{{ route('login') }}" class="back-link">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Login
                </a>
            </div>

            <div class="text-center mb-4">
                <div class="bg-primary text-white d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-mortarboard-fill fs-3"></i>
                </div>
                <h3 class="fw-bold text-dark">Daftar Akun Baru</h3>
                <p class="text-muted">Silakan lengkapi data registrasi Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 rounded-3">
                    <ul class="mb-0 px-3 fs-6">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">
                @csrf

                <div class="mb-3 position-relative">
                    <label class="form-label fw-semibold text-secondary small">Nama Lengkap</label>
                    <i class="bi bi-person input-group-icon"></i>
                    <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3 position-relative">
                    <label class="form-label fw-semibold text-secondary small">NIM (Nomor Induk Mahasiswa)</label>
                    <i class="bi bi-card-text input-group-icon"></i>
                    <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" value="{{ old('nim') }}" required>
                </div>

                <div class="mb-3 position-relative">
                    <label class="form-label fw-semibold text-secondary small">Email</label>
                    <i class="bi bi-envelope input-group-icon"></i>
                    <input type="email" name="email" class="form-control" placeholder="Masukkan alamat email" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3 position-relative">
                    <label class="form-label fw-semibold text-secondary small">Password</label>
                    <i class="bi bi-lock input-group-icon"></i>
                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
                </div>

                <div class="mb-4 position-relative">
                    <label class="form-label fw-semibold text-secondary small">Konfirmasi Password</label>
                    <i class="bi bi-lock-check input-group-icon"></i>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                </div>

                {{-- 🔥 LETAKKAN DI SINI (PILIHAN ROLE) --}}
                <div class="mb-4 position-relative">
                    <label class="form-label fw-semibold text-secondary small">Daftar Sebagai</label>
                    <i class="bi bi-shield-lock input-group-icon" style="position: absolute; left: 15px; top: 72%; transform: translateY(-50%); color: #94a3b8;"></i>
                    <select name="role" class="form-control" style="padding-left: 45px;" required>
                        <option value="" disabled selected>-- Pilih Hak Akses --</option>
                        <option value="admin">Admin / Administrator</option>
                        <option value="mahasiswa">Mahasiswa</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100 text-white shadow-sm mb-3">
                    <i class="bi bi-person-plus-fill me-2"></i> Daftar Sekarang
                </button>
            </form>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>