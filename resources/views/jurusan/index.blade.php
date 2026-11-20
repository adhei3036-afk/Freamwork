<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>
</head>
<body>
    <h1>Tambah Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        <label>Kode Jurusan:</label>
        <input type="text" name="kode" required>
        <br><br>

        <label>Nama Jurusan:</label>
        <input type="text" name="nama" required>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('jurusan.index') }}">Kembali</a>
</body>
</html>