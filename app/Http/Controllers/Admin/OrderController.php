<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderStatusNotification;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar pesanan merchant.
     */
    public function index(Request $request): View
    {
        $merchant = auth()->user()->merchant;

        abort_unless($merchant, 403, 'Akun merchant tidak ditemukan.');

        $tab = $request->query('tab', 'baru');

        $statuses = [
            'baru' => ['pending'],
            'diproses' => ['confirmed', 'preparing', 'ready'],
            'riwayat' => ['completed', 'rejected', 'cancelled'],
        ];

        if (!array_key_exists($tab, $statuses)) {
            $tab = 'baru';
        }

        $orders = Order::with(['user', 'items.product'])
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
                ->whereIn('status', ['confirmed', 'preparing', 'ready'])
                ->count(),

            'riwayat' => Order::where('merchant_id', $merchant->id)
                ->whereIn('status', ['completed', 'rejected', 'cancelled'])
                ->count(),
        ];

        return view('mealora.merchant.orders.index', compact(
            'merchant',
            'orders',
            'tab',
            'counts'
        ));
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show($order): View
    {
        $merchant = auth()->user()->merchant;

        abort_unless($merchant, 403, 'Akun merchant tidak ditemukan.');

        $order = Order::with([
            'user',
            'items.product',
            'payments',
        ])
            ->where('merchant_id', $merchant->id)
            ->findOrFail($order);

        return view('mealora.merchant.orders.show', compact(
            'merchant',
            'order'
        ));
    }

    /**
     * Mengubah status pesanan oleh merchant.
     */
    public function updateStatus(
        Request $request,
        $order
    ): RedirectResponse {
        $merchant = auth()->user()->merchant;

        abort_unless($merchant, 403, 'Akun merchant tidak ditemukan.');

        $request->validate([
            'status' => [
                'required',
                'in:confirmed,preparing,ready,rejected',
            ],
        ]);

        $order = DB::transaction(function () use (
            $merchant,
            $order,
            $request
        ) {
            $orderData = Order::where('merchant_id', $merchant->id)
                ->lockForUpdate()
                ->findOrFail($order);

            $allowedTransitions = [
                'pending' => ['confirmed', 'rejected'],
                'confirmed' => ['preparing'],
                'preparing' => ['ready'],
            ];

            $currentStatus = $orderData->status;
            $newStatus = $request->status;

            abort_unless(
                in_array(
                    $newStatus,
                    $allowedTransitions[$currentStatus] ?? [],
                    true
                ),
                422,
                'Perubahan status pesanan tidak diizinkan.'
            );

            $orderData->update([
                'status' => $newStatus,
            ]);

            return $orderData->load('user');
        });

        // Notifikasi akan dikirim setelah status berhasil diperbarui.
        $order->user->notify(
            new OrderStatusNotification($order)
        );

        return back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }
}