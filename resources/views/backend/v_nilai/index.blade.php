@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="fw-bold">
                Data Nilai Mahasiswa
            </h3>

            <p class="text-muted">
                Kelola nilai mahasiswa
            </p>

        </div>

        <a href="{{ route('nilai.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Tambah Nilai

        </a>

    </div>

    {{-- ALERT --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    {{-- TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th>No</th>

                            <th>Mahasiswa</th>

                            <th>Kode</th>

                            <th>Mata Kuliah</th>

                            <th>SKS</th>

                            <th>Nilai</th>

                            <th>Semester</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($nilai as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $item->mahasiswa->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $item->kode_matkul }}
                            </td>

                            <td>
                                {{ $item->mata_kuliah }}
                            </td>

                            <td>
                                {{ $item->sks }}
                            </td>

                            <td>

                                <span class="badge bg-success">

                                    {{ $item->nilai }}

                                </span>

                            </td>

                            <td>
                                Semester {{ $item->semester }}
                            </td>

                            <td>

                                <a href="{{ route('nilai.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form action="{{ route('nilai.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline">

                                    @csrf

                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm"
                                            onclick="return confirm('Hapus nilai?')">

                                        Hapus

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8"
                                class="text-center text-muted py-4">

                                Data nilai belum tersedia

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