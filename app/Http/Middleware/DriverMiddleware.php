<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DriverMiddleware
{
    /**
     * Memeriksa hak akses akun Driver.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login.
        if (!$request->user()) {
            return redirect()->route('login');
        }

        $user = $request->user();

        // Pastikan role pengguna adalah Driver.
        if (!$user->isDriver()) {
            abort(403, 'Anda tidak memiliki akses ke halaman Driver.');
        }

        // Pastikan profil Driver tersedia.
        $driver = $user->driver;

        if (!$driver) {
            abort(403, 'Profil Driver tidak ditemukan.');
        }

        // Driver yang masih menunggu persetujuan Admin.
        if ($driver->status === 'pending') {
            return redirect()->route('driver.verification.status');
        }

        // Driver yang ditolak Admin.
        if ($driver->status === 'rejected') {
            return redirect()->route('driver.verification.status');
        }

        // Hanya Driver yang disetujui Admin yang boleh melanjutkan.
        if ($driver->status !== 'active') {
            abort(403, 'Akun Driver belum aktif.');
        }

        return $next($request);
    }
}