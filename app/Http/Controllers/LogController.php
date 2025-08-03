<?php

namespace App\Http\Controllers;

use App\Models\LogMasuk; // Import model LogMasuk
use App\Models\Barang;   // Import model Barang untuk update stok
use App\Models\LogKeluar; // Import untuk log keluar jika ada
use App\Models\LogLogin; // Import untuk log login
use App\Models\User;     // Import User model
use App\Models\Kategori; // Import Kategori model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogController extends Controller
{
    // Metode untuk menampilkan log login
    public function indexLogin()
    {
        // Hanya Manajemen Gudang yang bisa melihat ini
        if (Auth::user()->role !== 'Manajemen Gudang') {
            abort(403, 'Anda tidak memiliki akses untuk melihat log login.');
        }
        $logLogins = LogLogin::with('user')->latest()->get();
        return view('log.login_index', compact('logLogins'));
    }

    /**
     * Display a listing of the inbound item logs.
     */
    public function indexMasuk()
    {
        // UBAH BARIS INI: dari `latest('tanggal')` menjadi `latest('tanggal_masuk')`
        $logMasuks = LogMasuk::with('barang.kategori', 'user')->latest('tanggal_masuk')->get();
        $barangs = Barang::all();
        return view('log.masuk_index', compact('logMasuks', 'barangs'));
    }

    public function storeMasuk(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'jumlah_masuk' => 'required|integer|min:1',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $barang = Barang::find($request->id_barang);

        if (!$barang) {
            return back()->with('error', 'Barang tidak ditemukan.');
        }

        LogMasuk::create([
            'id_barang' => $request->id_barang,
            'user_id' => Auth::id(),
            'jumlah_masuk' => $request->jumlah_masuk,
            'tanggal_masuk' => $request->tanggal_masuk,
            'keterangan' => $request->keterangan,
        ]);

        $barang->stok += $request->jumlah_masuk;
        $barang->save();

        return redirect()->route('log.masuk.index')->with('success', 'Log barang masuk berhasil ditambahkan dan stok diperbarui.');
    }

    // --- Metode untuk Log Keluar (akan kita buat selanjutnya) ---
    public function indexKeluar()
    {
        // Ambil semua log keluar, dengan relasi ke barang dan user
        $logKeluars = LogKeluar::with('barang.kategori', 'user')->latest('tanggal_keluar')->get();
        $barangs = Barang::all(); // Untuk dropdown di form create

        // Pastikan view ada di resources/views/log/keluar_index.blade.php
        return view('log.keluar_index', compact('logKeluars', 'barangs'));
    }

    public function storeKeluar(Request $request)
    {
        $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'jumlah_keluar' => 'required|integer|min:1',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $barang = Barang::find($request->id_barang);

        if (!$barang) {
            return back()->with('error', 'Barang tidak ditemukan.');
        }

        // Cek apakah stok cukup
        if ($barang->stok < $request->jumlah_keluar) {
            return back()->with('error', 'Stok barang tidak mencukupi.');
        }

        // 1. Tambahkan Log Barang Keluar
        LogKeluar::create([
            'id_barang' => $request->id_barang,
            'jumlah_keluar' => $request->jumlah_keluar, // <-- INI HARUS ADA!
            'tanggal_keluar' => $request->tanggal_keluar, // <-- INI JUGA HARUS ADA!
            'user_id' => Auth::id(), // <-- INI PENTING untuk mengambil ID user yang sedang login
            'keterangan' => $request->keterangan,
        ]);

        // 2. Perbarui Stok Barang
        $barang->stok -= $request->jumlah_keluar;
        $barang->save();

        return redirect()->route('log.keluar.index')->with('success', 'Log barang keluar berhasil ditambahkan dan stok diperbarui.');
    }
}