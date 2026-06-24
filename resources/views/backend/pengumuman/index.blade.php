@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid py-4">

    <h2 style="
        font-weight:800;
        color:#1d3557;
        margin-bottom:30px;
        text-transform:uppercase;
    ">
        INFORMASI TERBARU SAAT INI
    </h2>

    @foreach($pengumuman as $item)

   <a href="{{ asset('file_pengumuman/bootcamp.pdf') }}#page=1"
   target="_blank"
   class="text-decoration-none d-block"
   style="color: inherit;">
        
        <div class="card mb-4 border-0 shadow-sm"
             style="
                border-radius:14px;
                padding:8px;
                background:#fff;
                transition: transform 0.2s; /* Efek halus saat kursor menyentuh card */
             ">

            <div class="card-body">

                <div class="d-flex">

                    <div class="me-3">

                        <span style="
                            color:red;
                            font-size:22px;
                            font-weight:bold;
                        ">
                            •
                        </span>

                    </div>

                    <div>

                        <h5 style="
                            font-weight:700;
                            color:#243b64;
                            line-height:1.7;
                            margin-bottom:10px;
                        ">
                            {{ $item->judul }}
                        </h5>

                        <p style="
                            color:#ff4d6d;
                            font-size:15px;
                            margin-bottom:0;
                        ">
                            (Update: {{ \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') }})
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </a>

    @endforeach

    <div class="text-center mt-5 mb-4">

        <h4 style="
            color:#0d6efd;
            font-weight:800;
        ">
            ----------» ARSIP BERITA MAHASISWA «----------
        </h4>

    </div>

</div>

@endsection