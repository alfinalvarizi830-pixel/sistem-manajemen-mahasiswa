@extends('backend.v_layouts.app')

@section('content')

<div class="container-fluid">

```
<h4 class="fw-bold mb-4">📋 Tinjau Status Mahasiswa</h4>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Permasalahan Mahasiswa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <tbody>

```
<tr>
    <td>19240820</td>
    <td>Alvin Alfarizih</td>
    <td>Dokumen belum lengkap</td>
    <td>
        <span class="badge bg-warning">
            Pending
        </span>
    </td>
    <td>
        <button class="btn btn-sm btn-primary">Update</button>
    </td>
</tr>

<tr>
    <td>19242207</td>
    <td>Kelvin</td>
    <td>Belum verifikasi data</td>
    <td>
        <span class="badge bg-info">
            Diproses
        </span>
    </td>
    <td>
        <button class="btn btn-sm btn-primary">Update</button>
    </td>
</tr>

<tr>
    <td>19241994</td>
    <td>Jalalludin Hisyam</td>
    <td>Data alamat belum diperbarui</td>
    <td>
        <span class="badge bg-success">
            Selesai
        </span>
    </td>
    <td>
        <button class="btn btn-sm btn-primary">Update</button>
    </td>
</tr>

<tr>
    <td>19242015</td>
    <td>Andi Saputra</td>
    <td>Belum mengunggah foto mahasiswa</td>
    <td>
        <span class="badge bg-warning">
            Pending
        </span>
    </td>
    <td>
        <button class="btn btn-sm btn-primary">Update</button>
    </td>
</tr>

<tr>
    <td>19242031</td>
    <td>Rizky Maulana</td>
    <td>Verifikasi data akademik</td>
    <td>
        <span class="badge bg-info">
            Diproses
        </span>
    </td>
    <td>
        <button class="btn btn-sm btn-primary">Update</button>
    </td>
</tr>

<tr>
    <td>19242045</td>
    <td>Fajar Nugraha</td>
    <td>Dokumen administrasi lengkap</td>
    <td>
        <span class="badge bg-success">
            Selesai
        </span>
    </td>
    <td>
        <button class="btn btn-sm btn-primary">Update</button>
    </td>
</tr>
```

</tbody>


                </tbody>

            </table>

        </div>

    </div>
</div>
```

</div>

@endsection
