<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <style>
        body {
            font-family: 'Nunito', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
            color: #374151;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
        }

        .wrapper {
            width: 100%;
            max-width: 900px;
            padding: 2rem;
        }

        .title {
            font-size: 3rem;
            font-weight: 100;
            color: #374151;
            margin-bottom: 2rem;
        }

        .links-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .links-container .btn {
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 2px;
            font-weight: 600;
            padding: 15px 30px;
            min-width: 200px;
            white-space: nowrap;
        }

        .role-info {
            margin-top: 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #4a5568;
        }

        .logout-form {
            margin-top: 2rem;
        }

        .logout-form .btn {
            width: auto;
            padding: 10px 20px;
        }

        @media (max-width: 768px) {
            .title {
                font-size: 2.5rem;
            }
            .links-container {
                flex-direction: column;
                align-items: center;
                gap: 1rem;
            }
            .links-container .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="content">
            <div class="title">
                <h1>Welcome, {{ Auth::user()->name }}!</h1>
                <h2>Inventory Management System</h2> {{-- Nama sistem aplikasi --}}
            </div>

            <p class="role-info"><b>Your role:</b> {{ Auth::user()->role }}</p>

            {{-- Dashboard untuk Admin Gudang --}}
            @if(Auth::user()->role === 'Admin Gudang')
                <table align="center">
                <tr>
                    <div class="links-container">
                        <td colspan="3">
                            <a href="{{ route('log.masuk.index') }}" class="btn btn-outline-success" style="width: 100%;">Data Barang Masuk</a>
                            <a href="{{ route('log.keluar.index') }}" class="btn btn-outline-warning" style="width: 100%;">Data Barang Keluar</a>
                        </td>
                        {{-- Admin Gudang hanya mendata dan memverifikasi log --}}
                    </div>
                </tr>
            @endif

            {{-- Dashboard untuk Kepala Gudang --}}
            @if(Auth::user()->role === 'Kepala Gudang')
                <div class="links-container">
                    <a href="{{ route('log.masuk.index') }}" class="btn btn-outline-success">Verifikasi Barang Masuk</a>
                    <a href="{{ route('log.keluar.index') }}" class="btn btn-outline-warning">Verifikasi Barang Keluar</a>
                    {{-- Tambahkan link untuk laporan atau ringkasan jika ada --}}
                    <a href="#" class="btn btn-outline-secondary">Laporan Stok Barang</a> {{-- Rute ini perlu dibuat --}}
                    <a href="#" class="btn btn-outline-info">Laporan Pergerakan Barang</a> {{-- Rute ini perlu dibuat --}}
                </div>
            @endif

            {{-- Dashboard untuk Manajemen Gudang --}}
             @if(Auth::user()->role === 'Manajemen Gudang')
                <div class="links-container">
                <tr>
                    <td><a href="{{ route('barang.index') }}" class="btn btn-outline-info" style="width: 100%;">Kelola Nama Barang</a></td>
                    <td><a href="{{ route('kategori.index') }}" class="btn btn-outline-primary" style="width: 100%;">Kelola Kategori Barang</a></td>
                    <td><a href="{{ route('log.masuk.index') }}" class="btn btn-outline-success" style="width: 100%;">Laporan Log Masuk</a></td>
                </tr>
                <tr>
                    <td><a href="{{ route('log.keluar.index') }}" class="btn btn-outline-warning" style="width: 100%;">Laporan Log Keluar</a></td>
                    <td><a href="{{ route('user.index') }}" class="btn btn-outline-dark" style="width: 100%;">Kelola Pengguna</a></td>
                    <td> <a href="{{ route('log.login.index') }}" class="btn btn-outline-secondary" style="width: 100%;">Log Login Pengguna</a></td>
                </tr>
            </div>
            @endif

            {{-- Dashboard untuk role 'user' biasa (jika ada) --}}
            @if(in_array(Auth::user()->role, ['Admin Gudang', 'Kepala Gudang', 'Manajemen Gudang']))
                <div class="links-container">
                    <tr>
                        <td colspan="3">
                            <a href="#" class="btn btn-outline-info" style="width: 100%">Lihat Permintaan Barang</a>
                            <a href="#" class="btn btn-outline-secondary" style="width:100%">Status Pengiriman</a>
                        </td>
                    </tr>
                </div>
            @endif

            <tr>
                <td colspan="3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger" style="width:100%">Logout</button>
                    </form>
                </td>
            </tr>
        </div>
    </table>
    </div>
</body>
</html>