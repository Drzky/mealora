<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MerchantController extends Controller
{
    /**
     * Menampilkan daftar merchant dan statistik.
     */
    public function index(Request $request): View
    {
        $totalMerchants = Merchant::count();

        $activeMerchants = Merchant::where('status', 'active')->count();

        $pendingMerchants = Merchant::where('status', 'pending')->count();

        $rejectedMerchants = Merchant::where('status', 'rejected')->count();

        $query = Merchant::with('user')->latest();

        // Pencarian merchant
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('store_name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->whereIn('status', [
                'pending',
                'active',
                'rejected'
            ]);

            $query->where('status', $request->status);
        }

        $merchants = $query->paginate(10)->withQueryString();

        return view('mealora.admin.merchants.index', compact(
            'totalMerchants',
            'activeMerchants',
            'pendingMerchants',
            'rejectedMerchants',
            'merchants'
        ));
    }


    /**
     * Menampilkan detail merchant.
     */
    public function show(Merchant $merchant): View
    {
        $merchant->load('user', 'products');

        $totalProducts = $merchant->products()->count();

        $totalOrders = Order::where(
            'merchant_id',
            $merchant->id
        )->count();

        return view('mealora.admin.merchants.show', compact(
            'merchant',
            'totalProducts',
            'totalOrders'
        ));
    }


    /**
     * Menampilkan form edit merchant.
     */
    public function edit(Merchant $merchant): View
    {
        $merchant->load('user');

        return view('mealora.admin.merchants.edit', compact(
            'merchant'
        ));
    }


    /**
     * Memperbarui informasi merchant.
     */
    public function update(
        Request $request,
        Merchant $merchant
    ): RedirectResponse {

        $validated = $request->validate([
            'store_name' => [
                'required',
                'string',
                'max:255'
            ],

            'description' => [
                'nullable',
                'string'
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30'
            ],

            'address' => [
                'nullable',
                'string',
                'max:255'
            ],

            'city' => [
                'nullable',
                'string',
                'max:100'
            ],

            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'active',
                    'rejected'
                ])
            ],

            'is_open' => [
                'nullable',
                'boolean'
            ],

            'opening_time' => [
                'nullable',
                'date_format:H:i'
            ],

            'closing_time' => [
                'nullable',
                'date_format:H:i'
            ],
        ]);

        // Perbarui data merchant
        $merchant->store_name = $validated['store_name'];
        $merchant->description = $validated['description'] ?? null;
        $merchant->phone = $validated['phone'] ?? null;
        $merchant->address = $validated['address'] ?? null;
        $merchant->city = $validated['city'] ?? null;
        $merchant->status = $validated['status'];

        $merchant->is_open = $validated['is_open'] ?? false;

        $merchant->opening_time = $validated['opening_time'] ?? null;
        $merchant->closing_time = $validated['closing_time'] ?? null;

        $merchant->save();

        return redirect()
            ->route('admin.merchants.show', $merchant->id)
            ->with('success', 'Data merchant berhasil diperbarui.');
    }


    /**
     * Menghapus profil merchant.
     */
    public function destroy(Merchant $merchant): RedirectResponse
    {
        // Periksa apakah merchant memiliki transaksi.
        $hasOrders = Order::where(
            'merchant_id',
            $merchant->id
        )->exists();

        if ($hasOrders) {
            return redirect()
                ->route('admin.merchants.show', $merchant->id)
                ->with(
                    'error',
                    'Merchant tidak dapat dihapus karena masih memiliki riwayat pesanan.'
                );
        }

        DB::transaction(function () use ($merchant) {

            $user = $merchant->user;

            // Hapus profil merchant.
            // Produk terkait mengikuti aturan cascade database.
            $merchant->delete();

            // Akun pemilik tetap dipertahankan.
            if ($user) {
                $user->role = 'customer';
                $user->save();
            }
        });

        return redirect()
            ->route('admin.merchants.index')
            ->with('success', 'Profil merchant berhasil dihapus.');
    }
}