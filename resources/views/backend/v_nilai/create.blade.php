@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">

        <h3 class="fw-bold">
            Tambah Nilai Mahasiswa
        </h3>

        <p class="text-muted">
            Input nilai mata kuliah mahasiswa
        </p>

    </div>

    {{-- CARD --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <form action="{{ route('nilai.store') }}"
                  method="POST">

                @csrf

                {{-- MAHASISWA --}}
                <div class="mb-3">

                    <label class="form-label">
                        Mahasiswa
                    </label>

                    <select name="mahasiswa_id"
                            class="form-select"
                            required>

                        <option value="">
                            -- Pilih Mahasiswa --
                        </option>

                        @foreach($mahasiswa as $mhs)

                            <option value="{{ $mhs->id }}">

                                {{ $mhs->nim }} - {{ $mhs->nama }}

                            </option>

                        @endforeach

                    </select>

                </div>

                {{-- KODE --}}
                <div class="mb-3">

                    <label class="form-label">
                        Kode Mata Kuliah
                    </label>

                    <input type="text"
                           name="kode_matkul"
                           class="form-control"
                           required>

                </div>

                {{-- MATA KULIAH --}}
                <div class="mb-3">

                    <label class="form-label">
                        Mata Kuliah
                    </label>

                    <input type="text"
                           name="mata_kuliah"
                           class="form-control"
                           required>

                </div>

                {{-- SKS --}}
                <div class="mb-3">

                    <label class="form-label">
                        SKS
                    </label>

                    <input type="number"
                           name="sks"
                           class="form-control"
                           required>

                </div>

                {{-- NILAI --}}
                <div class="mb-3">

                    <label class="form-label">
                        Nilai
                    </label>

                    <select name="nilai"
                            class="form-select"
                            required>

                        <option value="">
                            -- Pilih Nilai --
                        </option>

                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                        <option value="E">E</option>

                    </select>

                </div>

                {{-- SEMESTER --}}
                <div class="mb-3">

                    <label class="form-label">
                        Semester
                    </label>

                    <select name="semester"
                            class="form-select">

                        @for($i = 1; $i <= 8; $i++)

                            <option value="{{ $i }}">

                                Semester {{ $i }}

                            </option>

                        @endfor

                    </select>

                </div>

                {{-- BUTTON --}}
                <div class="d-flex justify-content-end">

                    <a href="{{ route('nilai.index') }}"
                       class="btn btn-secondary me-2">

                        Kembali

                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        Simpan Nilai

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection