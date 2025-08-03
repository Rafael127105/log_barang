@extends('layouts.app')
@section('title', 'Log Barang Keluar')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Log Barang Keluar</h1>

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            {{-- Perhatikan: jika Anda menggunakan Bootstrap 5, 'data-dismiss' adalah untuk Bootstrap 4.
                 Untuk Bootstrap 5, gunakan 'data-bs-dismiss'. Saya akan pakai Bootstrap 5 sesuai contoh app.blade.php. --}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Pesan Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            {{-- Perhatikan: jika Anda menggunakan Bootstrap 5, 'data-dismiss' adalah untuk Bootstrap 4.
                 Untuk Bootstrap 5, gunakan 'data-bs-dismiss'. --}}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Input Barang Keluar Baru</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('log.keluar.store') }}" method="POST">
                @csrf {{-- Token CSRF untuk keamanan --}}

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="id_barang" class="form-label">Nama Barang</label>
                            <select class="form-control" id="id_barang" name="id_barang" required>
                                <option value="">Pilih Barang</option>
                                {{-- Loop untuk menampilkan daftar barang dari database --}}
                                @foreach ($barangs as $barang)
                                    <option value="{{ $barang->id_barang }}" {{ old('id_barang') == $barang->id_barang ? 'selected' : '' }}>
                                        {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                    </option>
                                @endforeach
                            </select>
                            {{-- Pesan error validasi untuk id_barang --}}
                            @error('id_barang')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jumlah_keluar" class="form-label">Jumlah Keluar</label>
                            <input type="number" class="form-control" id="jumlah_keluar" name="jumlah_keluar" value="{{ old('jumlah_keluar') }}" min="1" required>
                            {{-- Pesan error validasi untuk jumlah_keluar --}}
                            @error('jumlah_keluar')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                            {{-- Nilai default tanggal hari ini --}}
                            <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar" value="{{ old('tanggal_keluar', now()->toDateString()) }}" required>
                            {{-- Pesan error validasi untuk tanggal_keluar --}}
                            @error('tanggal_keluar')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan (Opsional)</label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                            {{-- Pesan error validasi untuk keterangan --}}
                            @error('keterangan')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Catat Barang Keluar</button>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Log Barang Keluar</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID Log</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah Keluar</th>
                            <th>User</th>
                            <th>Tanggal Keluar</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logKeluars as $log)
                        <tr>
                            <td>{{ $log->id_log_keluar }}</td>
                            <td>{{ $log->barang->nama_barang ?? 'N/A' }}</td>
                            <td>{{ $log->barang->kategori->nama_kategori ?? 'N/A' }}</td>
                            <td>{{ $log->jumlah_keluar }} {{ $log->barang->satuan ?? '' }}</td>
                            <td>{{ $log->user->nama_user ?? 'N/A' }}</td>
                            <td>{{ $log->tanggal_keluar ? $log->tanggal_keluar->format('d M Y H:i') : 'N/A' }}</td>
                            <td>{{ $log->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada log barang keluar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection