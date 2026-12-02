<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Jurusan</title>
</head>
<body>

    <h1>Detail Data Jurusan</h1>

    <p><strong>Kode Jurusan:</strong> {{ $jurusan->kode }}</p>

    <p><strong>Nama Jurusan:</strong> {{ $jurusan->nama }}</p>

    <p><strong>Jenjang:</strong> {{ $jurusan->jenjang }}</p>

    <p><strong>Akreditasi:</strong> {{ $jurusan->akreditasi }}</p>

    <p><strong>Keterangan:</strong> {{ $jurusan->keterangan }}</p>

    <br>

    <a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah Data</a>

    |

    <a href="{{ route('jurusan.index') }}">Kembali ke Daftar</a>

</body>
</html>
