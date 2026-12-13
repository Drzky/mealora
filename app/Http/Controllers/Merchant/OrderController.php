<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Mengambil data Merchant yang sedang login.
     */
    private function getMerchant()
    {
        $merchant = auth()->user()->merchant;

        abort_unless(
            $merchant,
            403,
            'Akun Merchant tidak ditemukan.'
        );

        return $merchant;
    }

    /**
     * Menampilkan daftar pesanan Merchant.
     */
    public function index(Request $request): View
    {
        $merchant = $this->getMerchant();

        $statuses = [
            'baru' => ['pending'],

            'diproses' => [
                'confirmed',
                'preparing',
                'ready',
                'assigned',
                'picked_up',
                'delivering',
                'delivered',
            ],

            'riwayat' => [
                'completed',
                'rejected',
                'cancelled',
            ],
        ];

        $tab = $request->query('tab', 'baru');

        if (!array_key_exists($tab, $statuses)) {
            $tab = 'baru';
        }

        $orders = Order::with([
                'user',
                'items.product',
                'driver.user',
            ])
            ->where('merchant_id', $merchant->id)
            ->whereIn('status', $statuses[$tab])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'baru' => Order::where('merchant_id', $merchant->id)
                ->where('status', 'pending')
                ->count(),

            'diproses' => Order::where('merchant_id', $merchant->id)
                ->whereIn('status', $statuses['diproses'])
                ->count(),

            'riwayat' => Order::where('merchant_id', $merchant->id)
                ->whereIn('status', $statuses['riwayat'])
                ->count(),
        ];

        return view(
            'mealora.merchant.orders.index',
            compact('merchant', 'orders', 'tab', 'counts')
        );
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show($order): View
    {
        $merchant = $this->getMerchant();

        $order = Order::with([
                'user',
                'items.product',
                'payments',
                'driver.user',
            ])
            ->where('merchant_id', $merchant->id)
            ->findOrFail($order);

        return view(
            'mealora.merchant.orders.show',
            compact('merchant', 'order')
        );
    }

    /**
     * Memperbarui status pesanan dari halaman Merchant.
     */
    public function updateStatus(
        Request $request,
        $order
    ): RedirectResponse {

        $merchant = $this->getMerchant();

        $validated = $request->validate([
            'status' => [
                'required',
                'in:confirmed,preparing,ready,rejected',
            ],
        ]);

        $nextStatus = $validated['status'];

        $result = DB::transaction(function () use (
            $merchant,
            $order,
            $nextStatus
        ) {
            $lockedOrder = Order::where('merchant_id', $merchant->id)
                ->whereKey($order)
                ->lockForUpdate()
                ->firstOrFail();

            $allowedTransitions = [
                'pending' => ['confirmed', 'rejected'],
                'confirmed' => ['preparing'],
                'preparing' => ['ready'],
            ];

            $currentStatus = $lockedOrder->status;

            if (
                !isset($allowedTransitions[$currentStatus]) ||
                !in_array(
                    $nextStatus,
                    $allowedTransitions[$currentStatus],
                    true
                )
            ) {
                return false;
            }

            $lockedOrder->update([
                'status' => $nextStatus,
            ]);

            return true;
        });

        if (!$result) {
            return back()->with(
                'error',
                'Status pesanan sudah berubah atau tidak dapat diperbarui.'
            );
        }

        $messages = [
            'confirmed' => 'Pesanan berhasil diterima.',
            'preparing' => 'Pesanan mulai disiapkan.',
            'ready' => 'Pesanan siap diambil. Driver sekarang dapat melihat pesanan ini.',
            'rejected' => 'Pesanan berhasil ditolak.',
        ];

        return redirect()
            ->route('merchant.orders.show', $order)
            ->with('success', $messages[$nextStatus]);
    }
}