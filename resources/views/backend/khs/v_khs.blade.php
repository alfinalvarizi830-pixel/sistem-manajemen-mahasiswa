@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>

                    <h3 class="fw-bold text-primary mb-1">
                        Kartu Hasil Studi (KHS)
                    </h3>

                    <p class="text-muted mb-0">
                        Informasi hasil studi mahasiswa setiap semester
                    </p>

                </div>

                {{-- FILTER SEMESTER --}}
                <form method="GET">

                    <select
                        name="semester"
                        class="form-select mt-3 mt-md-0"
                        onchange="this.form.submit()"
                    >

                        @for($i = 1; $i <= 8; $i++)

                            <option
                                value="{{ $i }}"
                                {{ $semester == $i ? 'selected' : '' }}
                            >
                                Semester {{ $i }}
                            </option>

                        @endfor

                    </select>

                </form>

            </div>

        </div>

    </div>

    {{-- DATA MAHASISWA --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="row align-items-center">

                <div class="col-md-2 text-center mb-3 mb-md-0">

                    @if(auth()->user()->photo)

<img
    src="{{ asset('images/' . auth()->user()->photo) }}"
    class="rounded-circle border shadow-sm"
    width="120"
    height="120"
    style="
        object-fit: cover;
        border:3px solid #0D6EFD;
    "
    alt="Foto Profil"
>

@else

<div style="
    width:120px;
    height:120px;
    border-radius:50%;
    background:#0D6EFD;
    color:white;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:38px;
    font-weight:bold;
    margin:auto;
">

    {{ strtoupper(substr(auth()->user()->name,0,2)) }}

</div>

@endif

                </div>

                <div class="col-md-10">

                    <table class="table table-borderless mb-0">

                        <tr>
                            <th width="180">Nama Mahasiswa</th>
                            <td>: {{ $mahasiswa->nama }}</td>
                        </tr>

                        <tr>
                            <th>NIM</th>
                            <td>: {{ $mahasiswa->nim }}</td>
                        </tr>

                        <tr>
                            <th>Program Studi</th>
                            <td>: {{ $mahasiswa->prodi->nama ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Semester</th>
                            <td>: {{ $semester }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

    {{-- TABEL KHS --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-primary text-center">

                        <tr>

                            <th width="70">No</th>

                            <th width="130">
                                Kode
                            </th>

                            <th>
                                Mata Kuliah
                            </th>

                            <th width="90">
                                SKS
                            </th>

                            <th width="100">
                                Nilai
                            </th>

                            <th width="100">
                                Mutu
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($khs as $item)

                        <tr>

                            <td class="text-center">
                                {{ $loop->iteration }}
                            </td>

                            <td class="text-center">
                                {{ $item->kode_matkul }}
                            </td>

                            <td>
                                {{ $item->mata_kuliah }}
                            </td>

                            <td class="text-center">
                                {{ $item->sks }}
                            </td>

                            <td class="text-center">

                                @php

                                    $badge = 'secondary';

                                    if($item->nilai == 'A') {
                                        $badge = 'success';
                                    }

                                    elseif($item->nilai == 'B') {
                                        $badge = 'primary';
                                    }

                                    elseif($item->nilai == 'C') {
                                        $badge = 'warning';
                                    }

                                    elseif($item->nilai == 'D') {
                                        $badge = 'danger';
                                    }

                                @endphp

                                <span class="badge bg-{{ $badge }} px-3 py-2">

                                    {{ $item->nilai }}

                                </span>

                            </td>

                            <td class="text-center">

                                {{ number_format($item->mutu, 2) }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6"
                                class="text-center text-muted py-5">

                                <i class="fas fa-folder-open fa-2x mb-3"></i>

                                <br>

                                Data KHS belum tersedia

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- RINGKASAN --}}
            <div class="row mt-4">

                {{-- TOTAL SKS --}}
                <div class="col-md-4 mb-3">

                    <div class="card border-success shadow-sm h-100">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Total SKS
                            </h6>

                            <h2 class="fw-bold text-success">

                                {{ $totalSks }}

                            </h2>

                        </div>

                    </div>

                </div>

                {{-- TOTAL MUTU --}}
                <div class="col-md-4 mb-3">

                    <div class="card border-primary shadow-sm h-100">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                Total Mutu
                            </h6>

                            <h2 class="fw-bold text-primary">

                                {{ number_format($totalMutu, 2) }}

                            </h2>

                        </div>

                    </div>

                </div>

                {{-- IPS --}}
                <div class="col-md-4 mb-3">

                    <div class="card border-warning shadow-sm h-100">

                        <div class="card-body text-center">

                            <h6 class="text-muted">
                                IPS Semester
                            </h6>

                            <h2 class="fw-bold text-warning">

                                {{ number_format($ips, 2) }}

                            </h2>

                        </div>

                    </div>

                </div>

            </div>

            {{-- BUTTON DOWNLOAD --}}
            <div class="text-end mt-4">

                <a href="{{ route('khs.download', ['semester' => $semester]) }}"
                   class="btn btn-danger">

                    <i class="fas fa-file-pdf"></i>

                    Download KHS

                </a>

            </div>

        </div>

    </div>

</div>

@endsection