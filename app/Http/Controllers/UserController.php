<?php

namespace App\Http\Controllers;

use App\Models\User; // Pastikan Anda mengimpor model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Untuk hashing password

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil semua user dari database, kecuali user yang sedang login mungkin
        $users = User::all();
        // Tampilkan view dengan data user
        return view('user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Pastikan array $roles ini ada dan dikirimkan ke view
        $roles = ['Admin Gudang', 'Kepala Gudang', 'Manajemen Gudang', 'user'];
        return view('user.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data input
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:user|max:255', // Unique di tabel 'user'
            'password' => 'required|string|min:8|confirmed',
            // Pastikan role sesuai dengan ENUM di migrasi tabel user
            'role' => 'required|in:Admin Gudang,Kepala Gudang,Manajemen Gudang,user',
            'nama_user' => 'required|string|max:255', // Asumsi nama_user juga wajib
        ]);

        // Simpan data user baru ke database
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password), // Hashing password
            'role' => $request->role,
            'nama_user' => $request->nama_user,
        ]);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Tampilkan detail user tertentu
        return view('user.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Tampilkan form untuk mengedit user
        $roles = ['Admin Gudang', 'Kepala Gudang', 'Manajemen Gudang', 'user'];
        return view('user.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Validasi data input
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:user,username,' . $user->id, // Unique kecuali untuk user ini
            'role' => 'required|in:Admin Gudang,Kepala Gudang,Manajemen Gudang,user',
            'nama_user' => 'required|string|max:255',
        ]);

        $userData = $request->except('password'); // Jangan update password jika kosong
        if ($request->filled('password')) { // Update password jika diisi
            $request->validate(['password' => 'string|min:8|confirmed']);
            $userData['password'] = Hash::make($request->password);
        }

        // Perbarui data user di database
        $user->update($userData);

        // Redirect kembali dengan pesan sukses
        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Hapus user dari database
        $user->delete();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus!');
    }
}