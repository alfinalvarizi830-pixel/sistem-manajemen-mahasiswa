@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

    <!-- HEADER + STATS -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">📚 Data Prodi</h4>
            <small class="text-muted">
                Total Prodi: <b>{{ $prodi->count() }}</b>
            </small>
        </div>

        <a href="{{ route('prodi.create') }}" class="btn btn-primary shadow-sm">
            Tambah Prodi
        </a>
    </div>

    <!-- ALERT -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            {{ session('error') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- CARD -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <table class="table align-middle table-hover">
                <thead class="table-light">
                    <tr class="text-center">
                        <th>No</th>
                        <th>Nama Prodi</th>
                        <th>Jumlah Mahasiswa</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($prodi as $p)
                    <tr class="text-center">
                        <td>{{ $loop->iteration }}</td>

                        <!-- Nama Prodi -->
                        <td class="fw-semibold">
                            {{ $p->nama_prodi }}
                        </td>

                        <!-- Jumlah Mahasiswa -->
                        <td class="text-dark fw-semibold">
                            {{ $p->mahasiswa_count }}
                        </td>

                        <!-- Aksi -->
                        <td>
                            <a href="{{ route('prodi.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('prodi.destroy', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Belum ada data prodi
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- AUTO HILANG ALERT -->
<script>
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) {
            alert.style.display = 'none';
        }
    }, 3000);
</script>

@endsection