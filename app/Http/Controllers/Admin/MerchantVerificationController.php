<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class MerchantVerificationController extends Controller
{
    /**
     * Menampilkan daftar pendaftaran merchant.
     */
    public function index(Request $request): View
    {
        // Statistik seluruh merchant.
        $totalMerchants = Merchant::count();

        $pendingMerchants = Merchant::where('status', 'pending')->count();

        $activeMerchants = Merchant::where('status', 'active')->count();

        $rejectedMerchants = Merchant::where('status', 'rejected')->count();

        // Query utama.
        $query = Merchant::with('user')->latest();

        // Pencarian merchant dan pemilik toko.
        if ($request->filled('search')) {
            $search = trim($request->search);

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

        // Filter status.
        // Jika kosong, tampilkan seluruh status.
        if ($request->filled('status')) {
            $request->validate([
                'status' => ['required', 'in:pending,active,rejected'],
            ]);

            $query->where('status', $request->status);
        }

        // Pagination.
        $merchants = $query->paginate(10)->withQueryString();

        return view('mealora.admin.verifikasi.index', compact(
            'merchants',
            'totalMerchants',
            'pendingMerchants',
            'activeMerchants',
            'rejectedMerchants'
        ));
    }


    /**
     * Menampilkan detail pendaftaran merchant.
     */
    public function show($id): View
    {
        $merchant = Merchant::with([
            'user',
            'products',
        ])->findOrFail($id);

        return view('mealora.admin.verifikasi.show', compact(
            'merchant'
        ));
    }


    /**
     * Menyetujui pendaftaran merchant.
     */
    public function approve($id): RedirectResponse
    {
        $merchant = Merchant::findOrFail($id);

        if ($merchant->status !== 'pending') {
            return redirect()
                ->route('admin.verifikasi.index')
                ->with('error', 'Pendaftaran merchant ini sudah diproses.');
        }

        DB::transaction(function () use ($merchant) {
            $merchant->update([
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('admin.verifikasi.index')
            ->with('success', 'Pendaftaran merchant berhasil disetujui!');
    }


    /**
     * Menolak pendaftaran merchant.
     */
    public function reject(Request $request, $id): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $merchant = Merchant::findOrFail($id);

        if ($merchant->status !== 'pending') {
            return redirect()
                ->route('admin.verifikasi.index')
                ->with('error', 'Pendaftaran merchant ini sudah diproses.');
        }

        DB::transaction(function () use ($merchant) {
            $merchant->update([
                'status' => 'rejected',
            ]);
        });

        $message = 'Pendaftaran merchant berhasil ditolak.';

        if (!empty($validated['rejection_reason'])) {
            $message .= ' Alasan: ' . $validated['rejection_reason'];
        }

        return redirect()
            ->route('admin.verifikasi.index')
            ->with('success', $message);
    }
}