<!DOCTYPE html>
<html>
<head>
    <title>Detail Jurusan</title>
</head>
<body>

    <h1>Detail Jurusan</h1>

    <p><b>ID:</b> {{ $jurusan->id }}</p>

    <p><b>Kode Jurusan:</b> {{ $jurusan->kode }}</p>

    <p><b>Nama Jurusan:</b> {{ $jurusan->nama }}</p>

    <p><b>Dibuat:</b> {{ $jurusan->created_at->format('d-m-Y H:i') }}</p>

    <a href="{{ url('/jurusan') }}">Kembali ke Daftar Jurusan</a>

</body>
</html>