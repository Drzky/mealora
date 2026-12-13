<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MerchantMiddleware
{
    /**
     * Menangani pemeriksaan akses merchant.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Pastikan pengguna sudah login.
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // 2. Pastikan pengguna memiliki role merchant.
        if ($user->role !== 'merchant') {
            abort(403, 'Anda tidak memiliki akses sebagai merchant.');
        }

        // 3. Pastikan akun merchant aktif di sistem.
        if (!$user->is_active) {
            abort(403, 'Akun merchant Anda sedang dinonaktifkan.');
        }

        // 4. Pastikan data toko tersedia.
        $merchant = $user->merchant;

        if (!$merchant) {
            abort(403, 'Data toko tidak ditemukan.');
        }

        // 5. Izinkan merchant membuka halaman status verifikasi.
        // Ini mencegah redirect berulang untuk merchant pending/rejected.
        if ($request->routeIs('merchant.verification.status')) {
            return $next($request);
        }

        // 6. Merchant yang belum aktif hanya boleh melihat status verifikasi.
        if ($merchant->status !== 'active') {
            return redirect()->route('merchant.verification.status');
        }

        // 7. Merchant aktif boleh melanjutkan ke halaman yang diminta.
        return $next($request);
    }
}