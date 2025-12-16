<!DOCTYPE html>
<html>
<head>
    <title>Data Pegawai</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Daftar Pegawai</h2>

    <div class="d-flex">
        <a href="/pegawai/create" class="btn btn-primary mb-3">+ Tambah Pegawai</a>

        
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>No HP</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($data as $pegawai)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $pegawai->nama }}</td>
                    <td>{{ $pegawai->jabatan }}</td>
                    <td>{{ $pegawai->no_hp }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

</body>
</html>
