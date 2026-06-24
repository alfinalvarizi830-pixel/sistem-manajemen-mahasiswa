<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <title>KHS Mahasiswa</title>

    <style>

        body{
            font-family: sans-serif;
            font-size: 14px;
            color: #333;
        }

        .header{
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2{
            margin: 0;
        }

        .header p{
            margin: 4px 0;
        }

        .profile{
            text-align: center;
            margin-bottom: 20px;
        }

        .profile img{
            width: 110px;
            height: 110px;
            border-radius: 55px;
            border: 3px solid #0D6EFD;
            object-fit: cover;
        }

        .avatar{
            width: 110px;
            height: 110px;
            line-height: 110px;
            border-radius: 55px;
            background: #0D6EFD;
            color: white;
            font-size: 34px;
            font-weight: bold;
            text-align: center;
            margin: auto;
        }

        .info{
            margin-bottom: 20px;
        }

        .info table{
            width: 100%;
        }

        .info td{
            padding: 4px 0;
        }

        table.khs{
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.khs th,
        table.khs td{
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }

        table.khs th{
            background: #0d6efd;
            color: white;
        }

        .footer{
            margin-top: 30px;
            text-align: right;
        }

    </style>

</head>

<body>

    <!-- HEADER -->
    <div class="header">

        <h2>
            KARTU HASIL STUDI
        </h2>

        <p>
            Sistem Informasi Mahasiswa
        </p>

    </div>

    <!-- FOTO PROFIL -->
    <div class="profile">

        @if(auth()->user()->photo)

            <img
                src="{{ public_path('images/' . auth()->user()->photo) }}"
                alt="Foto Profil"
            >

        @else

            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name,0,2)) }}
            </div>

        @endif

    </div>

    <!-- DATA MAHASISWA -->
    <div class="info">

        <table>

            <tr>
                <td width="120">
                    Nama
                </td>

                <td>
                    : {{ $mahasiswa->nama ?? auth()->user()->name }}
                </td>
            </tr>

            <tr>
                <td>
                    NIM
                </td>

                <td>
                    : {{ $mahasiswa->nim ?? auth()->user()->nim }}
                </td>
            </tr>

            <tr>
                <td>
                    Program Studi
                </td>

                <td>
                    : {{ $mahasiswa->prodi->nama ?? 'Sistem Informasi' }}
                </td>
            </tr>

            <tr>
                <td>
                    Semester
                </td>

                <td>
                    : {{ $semester ?? 1 }}
                </td>
            </tr>

        </table>

    </div>

    <!-- TABEL NILAI -->
    <table class="khs">

        <thead>

            <tr>

                <th>No</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Nilai</th>

            </tr>

        </thead>

        <tbody>

            @php
                $totalSks = 0;
            @endphp

            @foreach($khs as $item)

            <tr>

                <td>
                    {{ $loop->iteration }}
                </td>

                <td style="text-align:left">

                    {{ $item->mata_kuliah }}

                </td>

                <td>

                    {{ $item->sks }}

                </td>

                <td>

                    {{ $item->nilai }}

                </td>

            </tr>

            @php
                $totalSks += $item->sks;
            @endphp

            @endforeach

        </tbody>

    </table>

    <!-- TOTAL -->
    <div class="footer">

        <h4>

            Total SKS :
            {{ $totalSks }}

        </h4>

    </div>

</body>
</html>