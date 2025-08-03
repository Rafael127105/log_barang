<!DOCTYPE html>
<html>
<head>
    <title>Log Barang Masuk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Log Barang Masuk</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <h2 class="mt-4">Tambah Log Barang Masuk Baru</h2>
        <form action="{{ route('log.masuk.store') }}" method="POST" class="mb-5">
            @csrf
            <div class="mb-3">
                <label for="id_barang" class="form-label">Nama Barang</label>
                <select class="form-select" id="id_barang" name="id_barang" required>
                    <option value="">Pilih Barang</option>
                    @foreach ($barangs as $barang)
                        <option value="{{ $barang->id_barang }}" {{ old('id_barang') == $barang->id_barang ? 'selected' : '' }}>
                            {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                        </option>
                    @endforeach
                </select>
                @error('id_barang')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="jumlah_masuk" class="form-label">Jumlah Masuk</label>
                <input type="number" class="form-control" id="jumlah_masuk" name="jumlah_masuk" value="{{ old('jumlah_masuk') }}" min="1" required>
                @error('jumlah_masuk')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', now()->toDateString()) }}" required>
                @error('tanggal_masuk')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                @error('keterangan')<div class="text-danger">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-success">Catat Barang Masuk</button>
        </form>

        <h2 class="mt-5">Daftar Log Barang Masuk</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID Log</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Masuk</th>
                    <th>Tanggal Masuk</th>
                    <th>Dicatat Oleh</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logMasuks as $log)
                    <tr>
                        <td>{{ $log->id_log_masuk }}</td>
                        <td>{{ $log->barang->nama_barang ?? 'N/A' }} ({{ $log->barang->kategori->nama_kategori ?? 'N/A' }})</td>
                        <td>{{ $log->jumlah_masuk }} {{ $log->barang->satuan ?? '' }}</td>
                        <td>{{ $log->tanggal_masuk->format('d M Y H:i') }}</td>
                        <td>{{ $log->user->name ?? 'N/A' }}</td>
                        <td>{{ $log->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada log barang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>
</body>
</html>