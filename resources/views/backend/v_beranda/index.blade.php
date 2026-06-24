@extends('backend.v_layouts.app')

@section('content')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

        <div>
            <h2 class="fw-bold mb-1 text-primary">
                Halo, {{ auth()->user()->nama }} 👋
            </h2>

            <p class="text-muted mb-0">
                Selamat datang di Dashboard Sistem Manajemen Data Mahasiswa
            </p>
        </div>

        <div class="bg-white shadow-sm rounded-pill px-4 py-2 border mt-3 mt-md-0">
            <i class="bi bi-calendar-event text-primary me-2"></i>

            <span class="fw-semibold">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </span>
        </div>

    </div>

    {{-- CARD STATISTIK --}}
    <div class="row g-4 mb-4">

        {{-- TOTAL MAHASISWA --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted text-uppercase fw-bold">
                                Total Mahasiswa
                            </small>

                            <h2 class="fw-bold mt-2 text-primary">
                                {{ $total_mahasiswa }}
                            </h2>

                            <p class="text-muted mb-0">
                                Mahasiswa Terdaftar
                            </p>

                        </div>

                        <div class="icon-box bg-primary-subtle text-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- TOTAL PRODI --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted text-uppercase fw-bold">
                                Program Studi
                            </small>

                            <h2 class="fw-bold mt-2 text-success">
                                {{ $total_prodi }}
                            </h2>

                            <p class="text-muted mb-0">
                                Jurusan Aktif
                            </p>

                        </div>

                        <div class="icon-box bg-success-subtle text-success">
                            <i class="bi bi-building"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- TOTAL ANGKATAN --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted text-uppercase fw-bold">
                                Total Angkatan
                            </small>

                            <h2 class="fw-bold mt-2 text-warning">
                                {{ $total_angkatan }}
                            </h2>

                            <p class="text-muted mb-0">
                                Angkatan Aktif
                            </p>

                        </div>

                        <div class="icon-box bg-warning-subtle text-warning">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- TOTAL USER --}}
        <div class="col-xl-3 col-md-6">

            <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted text-uppercase fw-bold">
                                Total User
                            </small>

                            <h2 class="fw-bold mt-2 text-danger">
                                {{ $total_user }}
                            </h2>

                            <p class="text-muted mb-0">
                                Pengguna Sistem
                            </p>

                        </div>

                        <div class="icon-box bg-danger-subtle text-danger">
                            <i class="bi bi-person-circle"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- QUICK ACTION --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <a href="{{ route('mahasiswa.create') }}"
               class="btn btn-primary w-100 rounded-4 py-3 shadow-sm">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Mahasiswa
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('prodi.index') }}"
               class="btn btn-success w-100 rounded-4 py-3 shadow-sm">
                <i class="bi bi-building-add me-2"></i>
                Kelola Prodi
            </a>
        </div>

        <div class="col-md-4">
            <a href="{{ route('laporan.index') }}"
               class="btn btn-warning w-100 rounded-4 py-3 shadow-sm text-white">
                <i class="bi bi-file-earmark-bar-graph me-2"></i>
                Lihat Laporan
            </a>
        </div>

    </div>

    {{-- GRAFIK --}}
    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-primary">
                        <i class="bi bi-bar-chart-line-fill me-2"></i>
                        Statistik Mahasiswa per Tahun
                    </h5>
                </div>

                <div class="card-body">
                    <canvas id="barChart"></canvas>
                </div>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-header bg-white border-0 pt-4 px-4 text-center">
                    <h5 class="fw-bold text-success">
                        <i class="bi bi-pie-chart-fill me-2"></i>
                        Mahasiswa per Prodi
                    </h5>
                </div>

                <div class="card-body d-flex justify-content-center align-items-center">
                    <canvas id="doughnutChart"></canvas>
                </div>

            </div>
        </div>

    </div>

    {{-- TABEL MAHASISWA --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 pt-4 px-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <h5 class="fw-bold text-primary mb-3 mb-md-0">
                    <i class="bi bi-table me-2"></i>
                    Data Mahasiswa
                </h5>

               

            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Program Studi</th>
                            <th>Angkatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($mahasiswa as $m)

                        <tr>
                            <td>{{ $m->nim }}</td>
                            <td>{{ $m->nama }}</td>

                            {{-- FIX ERROR RELASI PRODI --}}
                            <td>{{ $m->prodi->nama_prodi ?? '-' }}</td>

                            <td>{{ $m->angkatan }}</td>

                            <td>
                                <a href="{{ route('mahasiswa.edit', $m->id) }}"
                                   class="btn btn-sm btn-primary rounded-3">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('mahasiswa.destroy', $m->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger rounded-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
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

{{-- CHART JS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const ctxBar = document.getElementById('barChart');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: @json($label_tahun),
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: @json($data_mahasiswa),
                    backgroundColor: '#0d6efd',
                    borderRadius: 10,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const ctxDoughnut = document.getElementById('doughnutChart');
    if (ctxDoughnut) {
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: @json($label_prodi),
                datasets: [{
                    data: @json($data_prodi),
                    backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6610f2'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                cutout: '70%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

});
</script>

<style>
.stat-card{transition: all 0.3s ease;}
.stat-card:hover{transform: translateY(-6px);}
.icon-box{
    width:65px;height:65px;border-radius:18px;
    display:flex;align-items:center;justify-content:center;
    font-size:28px;
}
.table td,.table th{vertical-align: middle;}
</style>

@endsection