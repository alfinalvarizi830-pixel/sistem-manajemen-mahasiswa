@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid py-4">

    <h2 class="fw-bold mb-4">
        Jadwal Kuliah
    </h2>

    <div class="card shadow-sm border-0">

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-primary text-center">

                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Mata Kuliah</th>
                        <th>Dosen</th>
                        <th>Jam</th>
                        <th>Ruangan</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>1</td>
                        <td>Senin</td>
                        <td>Pemrograman Web</td>
                        <td>Budi Santoso</td>
                        <td>08:00 - 10:00</td>
                        <td>Lab Komputer</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Selasa</td>
                        <td>Basis Data</td>
                        <td>Siti Rahma</td>
                        <td>10:00 - 12:00</td>
                        <td>R-203</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Rabu</td>
                        <td>Algoritma</td>
                        <td>Ahmad Fauzi</td>
                        <td>13:00 - 15:00</td>
                        <td>R-105</td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Kamis</td>
                        <td>Jaringan Komputer</td>
                        <td>Dewi Lestari</td>
                        <td>09:00 - 11:00</td>
                        <td>Lab Jaringan</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection