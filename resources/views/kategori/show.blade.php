<!DOCTYPE html>
<html>
<head>
    <title>Detail Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Detail Kategori: {{ $kategori->nama_kategori }}</h1>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $kategori->nama_kategori }}</h5>
                <p class="card-text"><strong>ID Kategori:</strong> {{ $kategori->id_kategori }}</p>
                <p class="card-text"><strong>Dibuat Pada:</strong> {{ $kategori->created_at->format('d M Y H:i') }}</p>
                <p class="card-text"><strong>Diperbarui Pada:</strong> {{ $kategori->updated_at->format('d M Y H:i') }}</p>
                <a href="{{ route('kategori.edit', $kategori->id_kategori) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</body>
</html>