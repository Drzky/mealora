<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('mealora.auth.login');
    }

    /**
     * Memproses login berdasarkan role pengguna.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // AUTENTIKASI PENGGUNA
        $request->authenticate();

        // REGENERASI SESSION
        $request->session()->regenerate();

        $user = Auth::user();


        // ==========================================
        // CEK STATUS AKUN
        // ==========================================

        if (
            isset($user->is_active) &&
            !$user->is_active
        ) {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun kamu sedang dinonaktifkan.'
                ]);
        }


        // ==========================================
        // ADMIN
        // ==========================================

        if ($user->role === 'admin') {

            if (Route::has('admin.dashboard')) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()
                ->route('home')
                ->with('error', 'Dashboard Admin belum tersedia.');
        }


        // ==========================================
        // MERCHANT
        // ==========================================

        if ($user->role === 'merchant') {

            $merchant = $user->merchant;

            // CEK PROFIL MERCHANT
            if (!$merchant) {

                Auth::guard('web')->logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'Profil Merchant belum ditemukan. Hubungi Admin.'
                    ]);
            }

            // CEK STATUS VERIFIKASI
            if ($merchant->status !== 'active') {

                if (Route::has('merchant.verification.status')) {

                    return redirect()
                        ->route('merchant.verification.status')
                        ->with(
                            'info',
                            'Akun Merchant kamu masih menunggu verifikasi Admin.'
                        );
                }

                return redirect()
                    ->route('home')
                    ->with(
                        'warning',
                        'Akun Merchant masih menunggu verifikasi.'
                    );
            }

            // MERCHANT AKTIF
            if (Route::has('merchant.dashboard')) {
                return redirect()->route('merchant.dashboard');
            }

            return redirect()
                ->route('home')
                ->with('error', 'Dashboard Merchant belum tersedia.');
        }


        // ==========================================
        // DRIVER
        // ==========================================

        if ($user->role === 'driver') {

            $driver = $user->driver;

            // CEK PROFIL DRIVER
            if (!$driver) {

                Auth::guard('web')->logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()
                    ->route('login')
                    ->withErrors([
                        'email' => 'Profil Driver belum ditemukan. Hubungi Admin.'
                    ]);
            }

            // CEK STATUS VERIFIKASI
            if ($driver->status !== 'active') {

                if (Route::has('driver.verification.status')) {

                    return redirect()
                        ->route('driver.verification.status')
                        ->with(
                            'info',
                            'Akun Driver kamu masih menunggu verifikasi Admin.'
                        );
                }

                return redirect()
                    ->route('home')
                    ->with(
                        'warning',
                        'Akun Driver masih menunggu verifikasi.'
                    );
            }

            // DRIVER AKTIF
            if (Route::has('driver.dashboard')) {
                return redirect()->route('driver.dashboard');
            }

            return redirect()
                ->route('home')
                ->with('error', 'Dashboard Driver belum tersedia.');
        }


        // ==========================================
        // CUSTOMER
        // ==========================================

        if ($user->role === 'customer') {

            return redirect()->route('customer.dashboard');
        }


        // ==========================================
        // ROLE TIDAK DIKENALI
        // ==========================================

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'Role akun tidak dikenali. Hubungi Admin.'
            ]);
    }

    /**
     * Logout pengguna.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with(
                'success',
                'Kamu berhasil logout dari MEALORA.'
            );
    }
}