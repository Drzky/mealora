<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Daftar pengguna.
     */
    public function index(Request $request): View
    {
        $totalUsers = User::count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalMerchants = User::where('role', 'merchant')->count();
        $totalDrivers = User::where('role', 'driver')->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $activeUsers = User::where('is_active', true)->count();
        $inactiveUsers = User::where('is_active', false)->count();

        $query = User::query()->latest();

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->input('role'));
        }

        if ($request->input('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        }

        // Customer tetap ditampilkan, tetapi tidak tersedia aksi hapus.
        $users = $query->paginate(10)->withQueryString();

        return view('mealora.admin.users.index', compact(
            'totalUsers',
            'totalCustomers',
            'totalMerchants',
            'totalDrivers',
            'totalAdmins',
            'activeUsers',
            'inactiveUsers',
            'users'
        ));
    }

    /**
     * Detail pengguna.
     */
    public function show(User $user): View
    {
        $user->load([
            'merchant',
            'driver',
            'orders' => fn ($query) => $query->latest()->take(5),
        ]);

        return view('mealora.admin.users.show', compact('user'));
    }

    /**
     * Form edit pengguna.
     */
    public function edit(User $user): View
    {
        return view('mealora.admin.users.edit', compact('user'));
    }

    /**
     * Simpan perubahan pengguna.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $isOwnAccount = auth()->id() === $user->id;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => [
                'required',
                Rule::in(['admin', 'merchant', 'customer', 'driver']),
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        // Admin tidak boleh mengubah role atau status akunnya sendiri.
        if ($isOwnAccount) {
            $validated['role'] = $user->role;
            $validated['is_active'] = $user->is_active;
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.show', $user->id)
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Hapus akun pengguna secara permanen.
     *
     * Riwayat pesanan tidak dihapus. Karena itu akun yang masih menjadi
     * pemilik pesanan atau merchant dengan pesanan akan ditolak terlebih dahulu.
     */
    public function destroy(User $user): RedirectResponse
    {
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->orders()->exists()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun tidak dapat dihapus karena masih memiliki riwayat pesanan.');
        }

        if ($user->merchant && $user->merchant->orders()->exists()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Akun Mitra tidak dapat dihapus karena masih memiliki riwayat pesanan.');
        }

        DB::transaction(function () use ($user) {
            // Relasi merchant/driver akan mengikuti aturan cascade pada database.
            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus secara permanen.');
    }
}
