@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

    {{-- 1. NOTIFIKASI SUKSES (TAMBAHAN) --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <h4 class="fw-bold mb-4">📝 Laporan Mahasiswa</h4>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            {{-- 2. SESUAIKAN ROUTE DAN METHOD FORM --}}
          <form action="{{ route('mahasiswa.laporan.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label fw-semibold">Nama Mahasiswa</label>
        <input type="text" class="form-control" value="{{ auth()->user()->nama ?? auth()->user()->name }}" readonly>
    </div>

<div class="mb-3">
    <label class="form-label fw-semibold">NIM</label>
    <input type="text" class="form-control" 
           value="{{ auth()->user()->nim ?? '-' }}" 
           readonly>
</div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Permasalahan</label>
        <textarea class="form-control" name="permasalahan" rows="5" 
                  placeholder="Tuliskan permasalahan yang ingin dilaporkan..." required></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Kirim Laporan</button>
</form>
<hr class="my-4">

<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">

        <h5 class="fw-bold mb-3">
            📜 Riwayat Laporan Saya
        </h5>

        <div class="table-responsive">
            <table class="table table-hover">

              <thead>
    <tr>
        <th>NIM</th>
        <th>Nama Mahasiswa</th>
        <th>Permasalahan</th>
        <th>Status</th>
        <th>Tanggal</th>
    </tr>
</thead>
                <tbody>

                    @forelse($laporans as $laporan)

                    <tr>
                        <td>{{ auth()->user()->nim ?? '-' }}</td>

                        <td>{{ auth()->user()->nama ?? auth()->user()->name }}</td>

                        <td>{{ $laporan->permasalahan }}</td>

                        <td>

                            @if($laporan->status == 'Pending')
                                <span class="badge bg-warning text-dark">
                                    🟡 Pending
                                </span>

                            @elseif($laporan->status == 'Diproses')
                                <span class="badge bg-primary">
                                    🔵 Diproses
                                </span>

                            @elseif($laporan->status == 'Selesai')
                                <span class="badge bg-success">
                                    🟢 Selesai
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $laporan->created_at->format('d M Y') }}
                        </td>

                    </tr>

                  @empty

<tr>
    <td colspan="5" class="text-center text-muted">
        Belum ada laporan yang dikirim.
    </td>
</tr>

@endforelse

                </tbody>

            </table>
        </div>

    </div>
</div>

        </div>

    </div>

</div>

@endsection