<?php

namespace App\Http\Controllers;

use App\Models\Barang;   // Pastikan Anda mengimpor model Barang
use App\Models\Kategori; // Penting: Impor model Kategori karena relasi
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua barang dari database, dengan relasi kategori dimuat
        $barangs = Barang::with('kategori')->get();
        // Tampilkan view dengan data barang
        return view('barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua kategori untuk dropdown di form
        $kategoris = Kategori::all();
        // Tampilkan form untuk menambah barang baru
        return view('barang.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data input
        $request->validate([
            'nama_barang' => 'required|string|max:255|unique:barang,nama_barang',
            'id_kategori' => 'required|exists:kategori,id_kategori', // Pastikan kategori ada
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string|max:50',
        ]);

        // Simpan data barang baru ke database
        Barang::create($request->all());

        // Redirect kembali dengan pesan sukses
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        // Tampilkan detail barang tertentu (opsional, jika Anda membuat view show.blade.php)
        return view('barang.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        // Ambil semua kategori untuk dropdown di form edit
        $kategoris = Kategori::all();
        // Tampilkan form untuk mengedit barang
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        // Validasi data input
        $request->validate([
            'nama_barang' => 'required|string|max:255|unique:barang,nama_barang,' . $barang->id_barang . ',id_barang',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string|max:50',
        ]);

        // Perbarui data barang di database
        $barang->update($request->all());

        // Redirect kembali dengan pesan sukses
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        try {
            // Hapus barang dari database
            $barang->delete();
            // Redirect kembali dengan pesan sukses
            return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
        } catch (\Exception $e) {
            // Tangani jika ada error, misalnya karena barang masih terkait di log
            return redirect()->route('barang.index')->with('error', 'Gagal menghapus barang: ' . $e->getMessage());
        }
    }
}