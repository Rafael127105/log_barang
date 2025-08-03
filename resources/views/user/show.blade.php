<!DOCTYPE html>
<html>
<head>
    <title>Detail Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Detail Pengguna: {{ $user->name }}</h1>
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $user->name }}</h5>
                <p class="card-text"><strong>ID:</strong> {{ $user->id }}</p>
                <p class="card-text"><strong>Username:</strong> {{ $user->username }}</p>
                <p class="card-text"><strong>Role:</strong> {{ $user->role }}</p>
                <p class="card-text"><strong>Nama User:</strong> {{ $user->nama_user ?? '-' }}</p>
                <p class="card-text"><strong>Dibuat Pada:</strong> {{ $user->created_at->format('d M Y H:i') }}</p>
                <p class="card-text"><strong>Diperbarui Pada:</strong> {{ $user->updated_at->format('d M Y H:i') }}</p>
                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
            </div>
        </div>
    </div>
</body>
</html>