<!DOCTYPE html>
<html>
<head>
    <title>Hasil Clustering Stok Barang</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h3 { color: #333; }
    </style>
</head>
<body>
    <h2>Laporan Hasil Pengelompokan Stok Barang</h2>
    <p>Metode: K-Means Clustering (K=3)</p>
    <p>Tanggal cetak: {{ date('d-m-Y') }}</p>

    <h3>Cluster 1: Kurang Laris</h3>
    <table>
        <thead>
            <tr><th>Kode</th><th>Nama Barang</th><th>Distance</th><th>Cluster</th></tr>
        </thead>
        <tbody>
            @foreach($cluster1 as $item)
            <tr><td>{{ $item->kode_barang }}</td><td>{{ $item->nama_barang }}</td><td>{{ number_format($item->distance, 6) }}</td><td>{{ $item->cluster }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h3>Cluster 2: Cukup Laris</h3>
    <table>
        <thead>
            <tr><th>Kode</th><th>Nama Barang</th><th>Distance</th><th>Cluster</th></tr>
        </thead>
        <tbody>
            @foreach($cluster2 as $item)
            <tr><td>{{ $item->kode_barang }}</td><td>{{ $item->nama_barang }}</td><td>{{ number_format($item->distance, 6) }}</td><td>{{ $item->cluster }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h3>Cluster 3: Paling Laris</h3>
    <table>
        <thead>
            <tr><th>Kode</th><th>Nama Barang</th><th>Distance</th><th>Cluster</th></tr>
        </thead>
        <tbody>
            @foreach($cluster3 as $item)
            <tr><td>{{ $item->kode_barang }}</td><td>{{ $item->nama_barang }}</td><td>{{ number_format($item->distance, 6) }}</td><td>{{ $item->cluster }}</td></tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>