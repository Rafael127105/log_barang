<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\KategoriController; // Tambahkan ini
use App\Http\Controllers\UserController;     // Tambahkan ini

// Rute untuk autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Grup rute yang membutuhkan autentikasi
Route::middleware(['auth'])->group(function () {
    // Rute Dashboard utama (bisa diakses semua authenticated user)
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Rute yang HANYA BISA DIAKSES oleh Manajemen Gudang
    Route::middleware('auth')->group(function () {
        Route::resource('barang', BarangController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('user', UserController::class); // Untuk CRUD user
        Route::get('/log-login', [LogController::class, 'indexLogin'])->name('log.login.index'); // Melihat log login
    });

    // Rute yang bisa diakses oleh Admin Gudang, Kepala Gudang, dan Manajemen Gudang
    Route::middleware('auth')->group(function () {
        Route::get('/log-masuk', [LogController::class, 'indexMasuk'])->name('log.masuk.index');
        Route::post('/log-masuk', [LogController::class, 'storeMasuk'])->name('log.masuk.store');
        Route::get('/log-keluar', [LogController::class, 'indexKeluar'])->name('log.keluar.index');
        Route::post('/log-keluar', [LogController::class, 'storeKeluar'])->name('log.keluar.store');
    });
});

Route::get('/', function () {
    return view('welcome');
});