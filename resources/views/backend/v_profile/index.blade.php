@extends('backend.v_layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <div class="d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Profil</h5>
            </div>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <h6 class="text-uppercase text-muted mb-3">Data Akun</h6>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="form-label fw-semibold">Nama</div>
                        <div class="form-control-plaintext">{{ $user->nama ?? $user->name ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-label fw-semibold">Email</div>
                        <div class="form-control-plaintext">{{ $user->email ?? '-' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-label fw-semibold">Role</div>
                        <div class="form-control-plaintext">{{ $user->role ?? 'mahasiswa' }}</div>
                    </div>
                </div>
            </div>
            <div class="mb-4">
    <h6 class="text-uppercase text-muted mb-3">
        Foto Profil
    </h6>

    {{-- FOTO SAAT INI --}}
    <div class="mb-3 text-center">

        @if($user->photo)
            <img 
                src="{{ asset('images/' . $user->photo) }}"
                alt="Foto Profil"
                style="
                    width:140px;
                    height:140px;
                    border-radius:50%;
                    object-fit:cover;
                    border:4px solid #0D6EFD;
                    box-shadow:0 4px 10px rgba(0,0,0,0.15);
                "
            >
        @else
            <div style="
                width:140px;
                height:140px;
                border-radius:50%;
                background:#0D6EFD;
                color:white;
                display:flex;
                align-items:center;
                justify-content:center;
                font-size:40px;
                font-weight:bold;
                margin:auto;
            ">
                {{ strtoupper(substr($user->name,0,2)) }}
            </div>
        @endif

    </div>

    {{-- FORM UPLOAD --}}
    <form action="{{ route('profile.uploadPhoto') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <input type="file"
                   name="photo"
                   class="form-control"
                   required>
        </div>

        <button type="submit" class="btn btn-primary">
            Upload Foto
        </button>

    </form>
</div>
</div>
@endsection

