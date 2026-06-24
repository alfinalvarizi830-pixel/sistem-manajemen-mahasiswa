@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

    <h4 class="fw-bold mb-4">Edit Prodi</h4>

    <!-- VALIDASI ERROR -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- NAMA PRODI -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Prodi</label>

                    <input type="text"
                           name="nama_prodi"
                           class="form-control"
                           placeholder="Masukkan nama prodi..."
                           value="{{ old('nama_prodi', $prodi->nama_prodi) }}"
                           required autofocus>
                </div>

                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary px-4">
                        Update
                    </button>

                    <a href="{{ route('prodi.index') }}" class="btn btn-secondary px-4">
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection