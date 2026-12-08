<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Master Items - {{ $nama_kategori }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background: #eee; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <h2 style="text-align:center; margin-bottom: 5px;">Daftar Master Items</h2>

    {{-- 1. Nama Kategori --}}
    <p><b>Nama Kategori:</b> {{ $nama_kategori }}</p>
    {{-- 2. Kode Kategori --}}
    <p><b>Kode Kategori:</b> {{ $kode_kategori }}</p>

    {{-- 3. Informasi Item yang memiliki kategori tersebut dalam bentuk tabel --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Supplier</th>
                <th>Harga Beli</th>
                <th>Laba (%)</th>
                <th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->supplier }}</td>
                <td>{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td>{{ $item->laba }}%</td>
                <td>{{ number_format(round($item->harga_beli + $item->harga_beli * $item->laba / 100), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- 4. Footer: Tanggal dan waktu dicetak --}}
    <div class="footer">
        Dicetak pada: {{ $tanggal_cetak }}
    </div>
</body>
</html>