<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles  // Parameter untuk menerima daftar role yang diizinkan
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Periksa apakah pengguna sudah login
        if (!Auth::check()) {
            // Jika belum login, arahkan ke halaman login
            return redirect('/login');
        }

        $user = Auth::user(); // Ambil data pengguna yang sedang login

        // 2. Periksa apakah peran pengguna ada di dalam daftar peran yang diizinkan
        if (in_array($user->role, $roles)) {
            // Jika peran diizinkan, lanjutkan permintaan ke controller atau middleware berikutnya
            return $next($request);
        }

        // 3. Jika peran tidak diizinkan, berikan respons "Unauthorized" (Status 403)
        abort(403, 'Anda tidak memiliki akses untuk melakukan tindakan ini.');
    }
}