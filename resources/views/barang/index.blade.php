<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
</head>
<body>

    <h2>Data Barang</h2>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('barang.create') }}">+ Tambah Barang</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tanggal Dibuat</th>
        </tr>

        @foreach ($barang as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->kode_barang }}</td>
            <td>{{ $item->nama_barang }}</td>
            <td>{{ $item->kategori_barang }}</td>
            <td>
                @if ($item->status == 'Aktif')
                    <span style="color: green;">Aktif</span>
                @else
                    <span style="color: red;">Tidak Aktif</span>
                @endif
            </td>
            <td>{{ $item->created_at }}</td>
        </tr>
        @endforeach

    </table>

</body>
</html>
