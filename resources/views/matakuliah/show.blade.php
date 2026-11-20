<!DOCTYPE html>
<html>
<head>
    <title>Detail Mata Kuliah</title>
</head>
<body>

    <h2>Detail Mata Kuliah</h2>

    <p>Kode Mata Kuliah: {{ $matakuliah->kode_mk }}</p>
    <p>Nama Mata Kuliah: {{ $matakuliah->nama_mk }}</p>
    <p>Jumlah SKS: {{ $matakuliah->sks }}</p>
    <p>Dibuat pada: {{ $matakuliah->created_at }}</p>
    <p>Diperbarui pada: {{ $matakuliah->updated_at }}</p>

    <a href="{{ route('matakuliah.index') }}">
        Kembali
    </a>

</body>
</html>