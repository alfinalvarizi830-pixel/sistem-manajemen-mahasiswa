<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kartu Mahasiswa</title>

    <style>

        body{
            font-family: Arial, sans-serif;
            background:#ffffff;
            margin:0;
            padding:0;
            color:#333;
        }

        .card{
            width:430px;
            margin:40px auto;
            border:1px solid #dbe2ea;
            border-radius:12px;
            background:#ffffff;
        }

        .card-header{
            background:#0D6EFD;
            color:white;
            text-align:center;
            padding:25px;
        }

        .card-header h3{
            margin:0;
            font-size:20px;
            font-weight:bold;
            letter-spacing:1px;
        }

        .card-header small{
            display:block;
            margin-top:6px;
            font-size:12px;
        }

        .card-body{
            padding:30px;
            text-align:center;
        }

        .nama{
            font-size:22px;
            font-weight:bold;
            margin-top:18px;
            margin-bottom:5px;
            color:#212529;
        }

        .sub-status{
            color:#6c757d;
            font-size:14px;
            margin-bottom:25px;
        }

        .info-table{
            width:100%;
            border-collapse:collapse;
            text-align:left;
            font-size:14px;
        }

        .info-table td{
            padding:8px 4px;
            vertical-align:top;
        }

        .label{
            width:100px;
            font-weight:bold;
        }

        .titik-dua{
            width:15px;
            text-align:center;
        }

    </style>

</head>

<body>

    <div class="card">

        {{-- HEADER --}}
        <div class="card-header">

            <h3>KARTU MAHASISWA</h3>

            <small>
                Sistem Informasi Mahasiswa
            </small>

        </div>

        {{-- BODY --}}
        <div class="card-body">

            {{-- FOTO --}}
            @if(auth()->user()->photo)

                <img 
                    src="{{ public_path('images/' . auth()->user()->photo) }}"
                    alt="Foto Profil"
                    style="
                        width:120px;
                        height:120px;
                        border-radius:60px;
                        border:4px solid #0D6EFD;
                        display:block;
                        margin:0 auto;
                    "
                >

            @else

                <div style="
                    width:120px;
                    height:120px;
                    line-height:120px;
                    text-align:center;
                    border-radius:60px;
                    background:#0D6EFD;
                    color:white;
                    font-size:40px;
                    font-weight:bold;
                    margin:0 auto;
                ">

                    {{ strtoupper(substr(auth()->user()->name,0,2)) }}

                </div>

            @endif

            {{-- NAMA --}}
            <div class="nama">

                {{ auth()->user()->name ?? '-' }}

            </div>

            {{-- STATUS --}}
            <div class="sub-status">

                Mahasiswa Aktif

            </div>

            {{-- DATA --}}
            <table class="info-table">

                <tr>
                    <td class="label">NIM</td>
                    <td class="titik-dua">:</td>
                    <td>{{ auth()->user()->nim ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="label">Email</td>
                    <td class="titik-dua">:</td>
                    <td>{{ auth()->user()->email ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="label">Role</td>
                    <td class="titik-dua">:</td>
                    <td>{{ auth()->user()->role ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="label">Status</td>
                    <td class="titik-dua">:</td>
                    <td>Aktif</td>
                </tr>

            </table>

        </div>

    </div>

</body>
</html>