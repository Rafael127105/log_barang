<!DOCTYPE html>
<html>
<head>
    <title>Detail Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Detail Barang: {{ $barang->nama_barang }}</h1>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $barang->nama_barang }}</h5>
                <p class="card-text"><strong>ID Barang:</strong> {{ $barang->id_barang }}</p>
                <p class="card-text"><strong>Kategori:</strong> {{ $barang->kategori->nama_kategori ?? 'N/A' }}</p>
                <p class="card-text"><strong>Stok:</strong> {{ $barang->stok }} {{ $barang->satuan }}</p>
                <p class="card-text"><strong>Dibuat Pada:</strong> {{ $barang->created_at->format('d M Y H:i') }}</p>
                <p class="card-text"><strong>Diperbarui Pada:</strong> {{ $barang->updated_at->format('d M Y H:i') }}</p>
                <a href="{{ route('barang.edit', $barang->id_barang) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</body>
</html>