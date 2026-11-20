<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mata Kuliah</title>
</head>
<body>

    <h2>Form Tambah Mata Kuliah</h2>

    <a href="{{ route('matakuliah.index') }}">Kembali</a>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf

        <div>
            <label>Kode Mata Kuliah</label><br>
            <input type="text" name="kode_mk"
                value="{{ old('kode_mk') }}" required>
        </div>

        <br>

        <div>
            <label>Nama Mata Kuliah</label><br>
            <input type="text" name="nama_mk"
                value="{{ old('nama_mk') }}" required>
        </div>

        <br>

        <div>
            <label>Jumlah SKS</label><br>
            <input type="number" name="sks"
                min="1" max="6"
                value="{{ old('sks') }}" required>
        </div>

        <br>

        <button type="submit">Simpan</button>
    </form>

</body>
</html>