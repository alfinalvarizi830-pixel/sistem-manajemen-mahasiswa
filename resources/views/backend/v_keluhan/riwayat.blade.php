@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid">
    <h4 class="fw-bold mb-4">📜 Riwayat Keluhan Saya</h4>
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($laporans as $laporan)
                    <tr>
                        <td>{{ $laporan->permasalahan }}</td>
                        <td>
                            @if($laporan->status == 'Pending')
                                <span class="badge bg-warning">Pending</span>
                            @elseif($laporan->status == 'Diproses')
                                <span class="badge bg-info">Diproses</span>
                            @elseif($laporan->status == 'Selesai')
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td>{{ $laporan->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center">Belum ada keluhan yang dikirim.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection