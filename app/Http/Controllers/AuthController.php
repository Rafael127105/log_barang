<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\LogLogin;
use Illuminate\Validation\Rule; // Pastikan ini ada jika Anda menggunakan Rule::in

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Catat log login
            LogLogin::create([
                'user_id' => Auth::id(), // PASTIKAN user_id
                'login_at' => now(),     // PASTIKAN login_at
                'ip_address' => $request->ip(),
            ]);

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        // Update logout_at di log_login terakhir pengguna ini
        $lastLogin = LogLogin::where('user_id', Auth::id()) // UBAH 'id_user' menjadi 'user_id'
            ->whereNull('logout_at') // UBAH 'waktu_logout' menjadi 'logout_at'
            ->latest('login_at')
            ->first();

        if ($lastLogin) {
            $lastLogin->update(['logout_at' => now()]); // UBAH 'waktu_logout' menjadi 'logout_at'
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:user,username|max:255',
            'password' => 'required|string|min:8|confirmed',
            // UBAH RULE ROLE INI agar sesuai dengan enum di migrasi:
            'role' => ['required', Rule::in(['Admin Gudang', 'Kepala Gudang', 'Manajemen Gudang', 'user'])],
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nama_user' => $request->name, // Pastikan 'nama_user' diisi
        ]);

        return redirect('/login')->with('success', 'Pendaftaran berhasil! Silakan login.');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }
}