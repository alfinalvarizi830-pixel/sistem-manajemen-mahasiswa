@extends('backend.v_layouts.app')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">

                {{-- HEADER --}}
                <div class="bg-primary text-white text-center py-4">

                    <h3 class="fw-bold mb-0">
                        KARTU MAHASISWA
                    </h3>

                    <small>
                        Sistem Informasi Mahasiswa
                    </small>

                </div>

                {{-- BODY --}}
                <div class="card-body text-center">

                    {{-- FOTO --}}
                    @if(auth()->user()->photo)

    <img
        src="{{ asset('images/' . auth()->user()->photo) }}"
        class="rounded-circle shadow mb-3 border border-3 border-primary"
        width="130"
        height="130"
        style="object-fit: cover;"
        alt="Foto Profil"
    >

@else

    <div
        class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto shadow mb-3 border border-3 border-primary"
        style="
            width:130px;
            height:130px;
            font-size:40px;
            font-weight:bold;
        "
    >
        {{ strtoupper(substr(auth()->user()->name,0,2)) }}
    </div>

@endif

                    {{-- NAMA --}}
                    <h4 class="fw-bold mb-1">
                        {{ auth()->user()->name ?? '-' }}
                    </h4>

                    <p class="text-muted mb-4">
                        Mahasiswa Aktif
                    </p>

                    {{-- DATA --}}
                    <table class="table table-borderless text-start">

                        <tr>
                            <th width="130">
                                NIM
                            </th>

                            <td>
                                : {{ auth()->user()->nim ?? '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Email
                            </th>

                            <td>
                                : {{ auth()->user()->email ?? '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Role
                            </th>

                            <td>
                                : {{ auth()->user()->role ?? '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                Status
                            </th>

                            <td>
                                : Aktif
                            </td>
                        </tr>

                    </table>

                  {{-- BUTTON --}}
                        <div class="mt-4">

                        <a
                        href="{{ route('kartu.download') }}"
                        class="btn btn-primary"
                         >

                         <i class="bi bi-printer"></i>
                          Cetak / Download Kartu

                         </a>

                        </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection