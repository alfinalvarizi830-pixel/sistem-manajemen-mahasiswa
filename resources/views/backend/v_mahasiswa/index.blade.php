@extends('backend.v_layouts.app')

@section('content')

@php
    $user = auth()->user();
@endphp

@if($user && $user->role == 'mahasiswa')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h2 class="fw-bold text-primary">Dashboard Mahasiswa</h2>
        <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->nama ?? auth()->user()->name }}</p>
    </div>

    <div class="row g-4">
        <div class="col-12">
            
            {{-- CARD UTAMA: FOTO & NAMA (CENTERED) --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4 text-center position-relative overflow-hidden">
                {{-- Variasi background lingkaran halus di pojok kanan bawah jika diperlukan --}}
                <div class="position-absolute bottom-0 end-0 bg-light rounded-circle" style="width: 150px; height: 150px; margin-right: -50px; margin-bottom: -50px; opacity: 0.5; z-index: 1;"></div>
                
                <div class="card-body p-5 position-relative" style="z-index: 2;">
                    {{-- FOTO PROFIL --}}
                    <div class="d-flex justify-content-center mb-3">
                        @if(auth()->user()->photo)
                            <img src="{{ asset('images/' . auth()->user()->photo) }}" 
                                 alt="Foto Profil" 
                                 class="rounded-circle border border-3 border-primary shadow-sm" 
                                 width="120" 
                                 height="120" 
                                 style="object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center border border-3 border-primary shadow-sm" 
                                 style="width:120px; height:120px; font-size:42px; font-weight:bold;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                        @endif
                    </div>

                    {{-- NAMA & STATUS --}}
                    <h3 class="fw-bold mb-1">{{ auth()->user()->nama ?? auth()->user()->name }}</h3>
                    <p class="text-muted mb-3">Mahasiswa Aktif</p>
                    <span class="badge bg-success px-4 py-2 rounded-pill shadow-sm">Sistem Informasi</span>
                </div>
            </div>

            {{-- CARD HORIZONTAL: DETAIL DATA MAHASISWA --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body py-4">
                    <div class="row text-center g-3 split-info-container">
                        
                        {{-- NIM --}}
                        <div class="col-md col-sm-6 border-end-md">
                            <div class="text-primary mb-2">
                                <i class="bi bi-person shadow-sm bg-light p-2 rounded-circle fs-5" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <label class="text-muted small d-block mb-1">NIM</label>
                            <h6 class="fw-bold mb-0">{{ auth()->user()->nim ?? '-' }}</h6>
                        </div>

            

                        {{-- PROGRAM STUDI --}}
<div class="col-md col-sm-6 border-end-md">
    <div class="text-primary mb-2">
        <i class="bi bi-mortarboard shadow-sm bg-light p-2 rounded-circle fs-5" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"></i>
    </div>
    <label class="text-muted small d-block mb-1">Program Studi</label>
    {{-- UBAH DI SINI BIAR DINAMIS --}}
    <h6 class="fw-bold mb-0">{{ auth()->user()->prodi->nama_prodi ?? 'Sistem Informasi' }}</h6>
</div>

                        {{-- ANGKATAN --}}
                        <div class="col-md col-sm-6 border-end-md">
                            <div class="text-primary mb-2">
                                <i class="bi bi-calendar3 shadow-sm bg-light p-2 rounded-circle fs-5" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <label class="text-muted small d-block mb-1">Angkatan</label>
                            <h6 class="fw-bold mb-0">{{ auth()->user()->angkatan ?? '2024' }}</h6>
                        </div>

                        {{-- STATUS --}}
                        <div class="col-md col-sm-6 border-end-md">
                            <div class="text-primary mb-2">
                                <i class="bi bi-shield-check shadow-sm bg-light p-2 rounded-circle fs-5" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <label class="text-muted small d-block mb-1">Status</label>
                            <h6 class="fw-bold text-success mb-0">Aktif</h6>
                        </div>

                        {{-- ALAMAT --}}
                        <div class="col-md col-sm-12">
                            <div class="text-primary mb-2">
                                <i class="bi bi-geo-alt shadow-sm bg-light p-2 rounded-circle fs-5" style="width: 40px; height: 40px; display: inline-flex; align-items: center; justify-content: center;"></i>
                            </div>
                            <label class="text-muted small d-block mb-1">Alamat</label>
                            <h6 class="fw-bold mb-0">Jakarta, Indonesia</h6>
                        </div>

                    </div>
                </div>
            </div>

            {{-- ROW STATISTIK (IPK & SKS BANNER BAWAH) --}}
            <div class="row g-4">
                {{-- IPK --}}
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-light text-primary p-3 rounded-circle me-4 shadow-sm d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-graph-up-arrow fs-3"></i>
                            </div>
                            <div>
                                <label class="text-muted small d-block">IPK Terakhir</label>
                                <div class="d-flex align-items-center gap-2 mt-1">
                                    <h3 class="fw-bold text-primary mb-0">3.82</h3>
                                    <span class="badge bg-success small rounded-1">Sangat Baik</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SKS --}}
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="bg-light text-success p-3 rounded-circle me-4 shadow-sm d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="bi bi-book fs-3"></i>
                            </div>
                            <div>
                                <label class="text-muted small d-block">Total SKS</label>
                                <h3 class="fw-bold text-success mb-0 mt-1">124</h3>
                                <p class="text-muted small mb-0">SKS telah ditempuh</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="row mt-4">

    <div class="col-12">

        <div class="card border-0 shadow-sm rounded-4">

            <div class="card-body text-center p-4">

                <h4 class="mb-3">📝 Laporan</h4>

                <p class="text-muted">
                    Ajukan keluhan atau permasalahan akademik kepada admin.
                </p>

             {{-- Ganti route('keluhan.create') menjadi route('mahasiswa.laporan.create') --}}
<a href="{{ route('mahasiswa.laporan.create') }}"
   class="btn btn-primary">
    Buat Laporan
</a>

            </div>

        </div>

    </div>

</div>

</div>



@else

{{-- ====================================================== --}}
{{-- DASHBOARD ADMIN --}}
{{-- ====================================================== --}}

<div class="container-fluid">

    {{-- ALERT SUCCESS --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close">
            </button>

        </div>

    @endif

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>

            <h4 class="fw-bold mb-1">
                Data Mahasiswa
            </h4>

            <p class="text-muted mb-0">
                Kelola data mahasiswa SIMAHA
            </p>

        </div>

        <a href="{{ route('mahasiswa.create') }}"
           class="btn btn-primary rounded-pill px-4">

            Tambah Mahasiswa

        </a>

    </div>

    {{-- TABLE --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>

                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Angkatan</th>
                            <th class="text-center">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($mahasiswas as $mhs)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $mhs->nim }}
                            </td>

                            <td>
                                {{ $mhs->nama }}
                            </td>

                            <td>
                                {{ $mhs->prodi->nama_prodi ?? '-' }}
                            </td>

                            <td>
                                {{ $mhs->angkatan }}
                            </td>

                            <td class="text-center">

                                {{-- EDIT --}}
                                <a
                                    href="{{ route('mahasiswa.edit', $mhs->id) }}"
                                    class="btn btn-warning btn-sm rounded-pill px-3"
                                >

                                    Edit

                                </a>

                                {{-- HAPUS --}}
                                <form
                                    action="{{ route('mahasiswa.destroy', $mhs->id) }}"
                                    method="POST"
                                    class="d-inline"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm rounded-pill px-3"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                    >

                                        Hapus

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6" class="text-center text-muted py-4">

                                Data mahasiswa belum tersedia

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endif

@endsection