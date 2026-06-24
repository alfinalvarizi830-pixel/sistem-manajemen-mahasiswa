@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

    <h4 class="fw-bold mb-4">📊 Laporan Sistem Mahasiswa</h4>

    <div class="row mb-4">

         <div class="col-md-6">
        <div class="card shadow-sm border-0 p-3 h-100">
            <h6 class="text-muted">Total Mahasiswa</h6>
            <h3 class="fw-bold">{{ $total_mahasiswa }}</h3>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 p-3 h-100">
            <h6 class="text-muted">Total Prodi</h6>
            <h3 class="fw-bold">{{ $total_prodi }}</h3>
        </div>
    </div>

       

    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="fw-bold text-danger mb-3">📋 Tinjau Keluhan Masuk</h5>
            
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Permasalahan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    {{-- DI SINI SUDAH DIPERBAIKI TAG PEMBUKA TBODY-NYA --}}
                  <tbody>
    @forelse($laporans as $laporan)
    <tr>
        <td>{{ $loop->iteration }}</td>
        
      

        <td>{{ $laporan->user->nim ?? '-' }}</td>
        <td>{{ $laporan->user->nama ?? $laporan->user->name }}</td>
        
       <td>{{ $laporan->permasalahan }}</td>
        
        {{-- Gabungkan Status dan Dropdown di satu kolom saja --}}
        <td>
            <form action="{{ route('laporan.updateStatus', $laporan->id) }}" method="POST">
                @csrf
                @method('PUT')
               <select name="status"
    class="form-select form-select-sm
    @if($laporan->status == 'Pending') border-warning text-warning
    @elseif($laporan->status == 'Diproses') border-primary text-primary
    @elseif($laporan->status == 'Selesai') border-success text-success
    @endif"
    style="width:130px;"
    onchange="this.form.submit()">

    <option value="Pending" {{ $laporan->status == 'Pending' ? 'selected' : '' }}>
        🟡 Pending
    </option>

    <option value="Diproses" {{ $laporan->status == 'Diproses' ? 'selected' : '' }}>
        🔵 Diproses
    </option>

    <option value="Selesai" {{ $laporan->status == 'Selesai' ? 'selected' : '' }}>
        🟢 Selesai
    </option>

</select>
            </form>
        </td>
        
        <td class="text-center">
            <div class="d-flex gap-2 justify-content-center">
                {{-- Form Hapus --}}
                <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </div>
        </td>

        

    </tr>
    @empty
    <tr>
        <td colspan="6" class="text-center text-muted py-3">Belum ada data keluhan mahasiswa.</td>
    </tr>
    @endforelse
</tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="mb-3">Data Mahasiswa</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Angkatan</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswa as $m)
                        <tr>
                            <td>{{ $m->nim }}</td>
                            <td>{{ $m->nama }}</td>
                            <td>{{ $m->prodi->nama_prodi ?? '-' }}</td>
                            <td>{{ $m->angkatan }}</td>
                            <td>{{ $m->alamat ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Data mahasiswa belum tersedia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-3">Data Prodi</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Prodi</th>
                            <th>Jumlah Mahasiswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prodi as $p)
                        <tr>
                            <td>{{ $p->nama_prodi }}</td>
                            <td>{{ $p->mahasiswa_count }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-3">
                                Data prodi belum tersedia
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection