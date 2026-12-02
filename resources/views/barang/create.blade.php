<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
</head>
<body>

    <h2>Form Tambah Barang</h2>

    <form action="{{ route('barang.store') }}" method="POST">
        @csrf

        <label>Kode Barang</label><br>
        <input type="text" name="kode_barang">
        <br><br>

        <label>Nama Barang</label><br>
        <input type="text" name="nama_barang">
        <br><br>

        <label>Kategori Barang</label><br>
        <select name="kategori_barang">
            <option value="">-- Pilih Kategori --</option>
            <option value="Elektronik">Elektronik</option>
            <option value="ATK">ATK</option>
            <option value="Perlengkapan">Perlengkapan</option>
        </select>
        <br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="">-- Pilih Status --</option>
            <option value="Aktif">Aktif</option>
            <option value="Tidak Aktif">Tidak Aktif</option>
        </select>
        <br><br>

        <button type="submit">Simpan</button>
    </form>

</body>
</html>
