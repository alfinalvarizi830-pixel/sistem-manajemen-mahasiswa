@extends('backend.v_layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')

<div class="card shadow-sm border-0">

    <div class="card-body">

        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="fw-semibold">NIM</label>
                <input type="text" name="nim"
                       value="{{ $mahasiswa->nim }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Nama Mahasiswa</label>
                <input type="text" name="nama"
                       value="{{ $mahasiswa->nama }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Prodi</label>
                <select name="prodi_id" class="form-select" required>

                    <option value="">-- Pilih Prodi --</option>

                    @foreach($prodi as $p)
                        <option value="{{ $p->id }}"
                            {{ $mahasiswa->prodi_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_prodi }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Angkatan</label>
                <input type="number" name="angkatan"
                       value="{{ $mahasiswa->angkatan }}"
                       class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3">{{ $mahasiswa->alamat }}</textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('mahasiswa.index') }}"
                   class="btn btn-secondary px-4">
                    Batal
                </a>

                <button type="submit"
                        class="btn btn-primary px-4">
                    Update Data
                </button>
            </div>

        </form>

    </div>

</div>

@endsection