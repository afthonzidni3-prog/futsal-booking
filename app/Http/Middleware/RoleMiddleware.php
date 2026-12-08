<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Middleware sederhana untuk membatasi akses berdasarkan kolom role di tabel users
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Pastikan pengguna sudah login
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Cek apakah role pengguna sesuai dengan parameter yang diminta
        if ($request->user()->role !== $role) {
            // Jika pelanggan mencoba membuka halaman admin
            if ($request->user()->isPelanggan() && $role === 'admin') {
                return redirect()->route('pelanggan.dashboard')->with('error', 'Akses ditolak. Halaman tersebut hanya dapat diakses oleh administrator.');
            }

            // Jika admin membuka rute khusus pelanggan, arahkan ke dashboard admin
            if ($request->user()->isAdmin() && $role === 'pelanggan') {
                return redirect()->route('dashboard');
            }

            abort(403, 'Akses tidak diizinkan untuk peran ini.');
        }

        return $next($request);
    }
}
