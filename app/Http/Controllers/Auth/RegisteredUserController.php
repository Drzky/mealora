<?php
namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Merchant;
use App\Models\Driver;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman registrasi.
     */
    public function create(): View
    {
        return view('mealora.auth.register');
    }

    /**
     * Memproses registrasi Customer, Merchant, dan Driver.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'phone' => [
                'required_if:account_type,merchant,driver',
                'nullable',
                'string',
                'max:20',
            ],

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],

            'account_type' => [
                'required',
                'in:customer,merchant,driver',
            ],

            // DATA MERCHANT
            'store_name' => [
                'required_if:account_type,merchant',
                'nullable',
                'string',
                'max:255',
            ],

            'address' => [
                'required_if:account_type,merchant',
                'nullable',
                'string',
                'max:1000',
            ],

            'city' => [
                'required_if:account_type,merchant',
                'nullable',
                'string',
                'max:100',
            ],

            // DATA DRIVER
            'vehicle_type' => [
                'required_if:account_type,driver',
                'nullable',
                'in:motorcycle,car',
            ],

            'vehicle_number' => [
                'required_if:account_type,driver',
                'nullable',
                'string',
                'max:30',
            ],
        ]);

        $role = $validated['account_type'];

        // MEMBUAT USER DAN PROFIL DALAM TRANSAKSI DATABASE
        $user = DB::transaction(function () use ($validated, $role) {

            // MEMBUAT AKUN PENGGUNA
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'password' => $validated['password'],
                'role' => $role,
                'is_active' => true,
            ]);

            // MEMBUAT PROFIL MERCHANT
            if ($role === 'merchant') {

                $storeName = $validated['store_name'];

                Merchant::create([
                    'user_id' => $user->id,
                    'store_name' => $storeName,

                    'slug' => Str::slug($storeName)
                        . '-' . Str::lower(Str::random(6)),

                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'city' => $validated['city'],

                    'status' => 'pending',
                    'is_open' => false,
                ]);
            }

            // MEMBUAT PROFIL DRIVER
            if ($role === 'driver') {

                Driver::create([
                    'user_id' => $user->id,
                    'phone' => $validated['phone'],

                    'vehicle_type' => $validated['vehicle_type'],

                    'vehicle_number' => strtoupper(
                        $validated['vehicle_number']
                    ),

                    'status' => 'pending',
                    'is_available' => false,
                ]);
            }

            return $user;
        });

        // MENGIRIM EVENT REGISTRASI
        event(new Registered($user));

        // LOGIN OTOMATIS SETELAH REGISTRASI
        Auth::login($user);

        $request->session()->regenerate();


        // ==========================================
        // REDIRECT MERCHANT
        // ==========================================

        if ($role === 'merchant') {

            return redirect()
                ->route('merchant.verification.status')
                ->with(
                    'success',
                    'Pendaftaran berhasil! Akun toko Anda sedang menunggu persetujuan Admin MEALORA.'
                );
        }


        // ==========================================
        // REDIRECT DRIVER
        // ==========================================

        if ($role === 'driver') {

            return redirect()
                ->route('driver.verification.status')
                ->with(
                    'success',
                    'Pendaftaran Driver berhasil! Silakan tunggu persetujuan Admin MEALORA.'
                );
        }


        // ==========================================
        // REDIRECT CUSTOMER
        // ==========================================

        if ($role === 'customer') {

            return redirect()
                ->route('customer.dashboard')
                ->with(
                    'success',
                    'Registrasi berhasil! Selamat datang di Dashboard Customer MEALORA.'
                );
        }


        // ==========================================
        // ROLE TIDAK DIKENALI
        // ==========================================

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('register')
            ->withErrors([
                'account_type' => 'Jenis akun tidak dikenali.'
            ]);
    }
}