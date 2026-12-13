<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use App\Models\EcoPointTransaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Mengambil profil Driver yang sedang login.
     */
    private function getDriver(Request $request): Driver
    {
        return Driver::where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->firstOrFail();
    }

    /**
     * Menampilkan pesanan tersedia dan pesanan aktif.
     */
    public function index(Request $request): View
    {
        $driver = $this->getDriver($request);

        // Pesanan siap diambil dari Merchant.
        $availableOrders = Order::with([
                'merchant.user',
                'items.product',
                'user',
            ])
            ->whereNull('driver_id')
            ->where('status', 'ready')
            ->latest()
            ->paginate(10, ['*'], 'available_page');

        // Pesanan yang sudah diterima Driver.
        $currentOrders = Order::with([
                'merchant.user',
                'items.product',
                'user',
            ])
            ->where('driver_id', $driver->id)
            ->whereIn('status', [
                'assigned',
                'picked_up',
                'delivering',
            ])
            ->latest()
            ->get();

        return view(
            'mealora.driver.orders.index',
            compact(
                'driver',
                'availableOrders',
                'currentOrders'
            )
        );
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show(
        Request $request,
        Order $order
    ): View {

        $driver = $this->getDriver($request);

        // Driver boleh melihat pesanan miliknya
        // atau pesanan yang masih tersedia.
        $canView = (
            (int) $order->driver_id === (int) $driver->id
        ) || (
            $order->driver_id === null &&
            $order->status === 'ready'
        );

        abort_unless(
            $canView,
            403,
            'Anda tidak memiliki akses ke pesanan ini.'
        );

        $order->load([
            'user',
            'merchant.user',
            'items.product',
            'payments',
        ]);

        return view(
            'mealora.driver.orders.show',
            compact('driver', 'order')
        );
    }

    /**
     * Menerima pesanan yang tersedia.
     */
    public function accept(
        Request $request,
        Order $order
    ): RedirectResponse {

        $driver = $this->getDriver($request);

        $accepted = DB::transaction(function () use (
            $driver,
            $order
        ) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pesanan masih tersedia.
            if (
                $lockedOrder->status !== 'ready' ||
                $lockedOrder->driver_id !== null
            ) {
                return false;
            }

            // Hubungkan pesanan dengan Driver.
            $lockedOrder->update([
                'driver_id' => $driver->id,
                'status' => 'assigned',
            ]);

            return true;
        });

        if (!$accepted) {
            return redirect()
                ->route('driver.orders.index')
                ->with(
                    'error',
                    'Pesanan sudah diterima Driver lain atau tidak tersedia.'
                );
        }

        return redirect()
            ->route('driver.orders.show', $order->id)
            ->with(
                'success',
                'Pesanan berhasil diterima. Silakan ambil pesanan di Merchant.'
            );
    }

    /**
     * Mengonfirmasi pesanan sudah diambil dari Merchant.
     */
    public function pickup(
        Request $request,
        Order $order
    ): RedirectResponse {

        $driver = $this->getDriver($request);

        $updated = Order::whereKey($order->id)
            ->where('driver_id', $driver->id)
            ->where('status', 'assigned')
            ->update([
                'status' => 'picked_up',
            ]);

        if (!$updated) {
            return back()->with(
                'error',
                'Pesanan tidak dapat dikonfirmasi sebagai sudah diambil.'
            );
        }

        return back()->with(
            'success',
            'Pesanan berhasil dikonfirmasi sudah diambil dari Merchant.'
        );
    }

    /**
     * Memulai pengantaran kepada Customer.
     */
    public function startDelivery(
        Request $request,
        Order $order
    ): RedirectResponse {

        $driver = $this->getDriver($request);

        $updated = Order::whereKey($order->id)
            ->where('driver_id', $driver->id)
            ->where('status', 'picked_up')
            ->update([
                'status' => 'delivering',
            ]);

        if (!$updated) {
            return back()->with(
                'error',
                'Pesanan belum diambil atau tidak dapat diproses.'
            );
        }

        return back()->with(
            'success',
            'Pengantaran dimulai. Silakan antar pesanan ke alamat Customer.'
        );
    }

    /**
     * Menyelesaikan pengantaran dan memberikan Eco Points.
     */
    public function complete(
        Request $request,
        Order $order
    ): RedirectResponse {

        $driver = $this->getDriver($request);

        $result = DB::transaction(function () use (
            $driver,
            $order
        ) {
            // Mengunci pesanan agar tidak diselesaikan
            // secara bersamaan oleh beberapa request.
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pesanan milik Driver
            // dan sedang dalam proses pengantaran.
            if (
                (int) $lockedOrder->driver_id !== (int) $driver->id ||
                $lockedOrder->status !== 'delivering'
            ) {
                return false;
            }

            // Memuat detail produk untuk menghitung Eco Food.
            $lockedOrder->load('items.product');

            // Hitung jumlah produk Eco Food.
            $ecoFoodQuantity = $lockedOrder->items
                ->filter(function ($item) {
                    return $item->product
                        && $item->product->is_eco_food;
                })
                ->sum('quantity');

            // Setiap unit Eco Food mendapatkan 50 poin.
            $earnedPoints = (int) $ecoFoodQuantity * 50;

            // Selesaikan pesanan.
            $lockedOrder->update([
                'status' => 'completed',
            ]);

            // Berikan poin jika belum ada transaksi
            // untuk pesanan yang sama.
            if (
                $earnedPoints > 0 &&
                !EcoPointTransaction::where(
                    'order_id',
                    $lockedOrder->id
                )->exists()
            ) {
                // Kunci data Customer selama proses pemberian poin.
                $customer = User::whereKey($lockedOrder->user_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Simpan transaksi Eco Points.
                EcoPointTransaction::create([
                    'user_id' => $customer->id,
                    'order_id' => $lockedOrder->id,
                    'points' => $earnedPoints,
                    'type' => 'earned',
                    'description' => 'Reward Eco Food dari pesanan #' .
                        $lockedOrder->id,
                ]);

                // Tambahkan poin ke akun Customer.
                $customer->increment(
                    'eco_points',
                    $earnedPoints
                );
            }

            return [
                'completed' => true,
                'points' => $earnedPoints,
            ];
        });

        if ($result === false) {
            return back()->with(
                'error',
                'Pesanan tidak dapat diselesaikan. Periksa kembali status pesanan.'
            );
        }

        $message = 'Pengantaran berhasil diselesaikan. Terima kasih!';

        if ($result['points'] > 0) {
            $message .= ' Customer mendapatkan ' .
                $result['points'] . ' Eco Points.';
        }

        return redirect()
            ->route('driver.orders.history')
            ->with('success', $message);
    }

    /**
     * Menampilkan riwayat pengantaran Driver.
     */
    public function history(Request $request): View
    {
        $driver = $this->getDriver($request);

        // Query dasar untuk mengambil pesanan
        // yang terhubung dengan Driver yang login.
        $baseQuery = Order::where('driver_id', $driver->id);

        // Menghitung seluruh riwayat berdasarkan status.
        // Tidak terpengaruh oleh pagination.
        $summary = (clone $baseQuery)
            ->whereIn('status', [
                'completed',
                'cancelled',
                'rejected',
            ])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Mengambil daftar riwayat pesanan.
        $orders = (clone $baseQuery)
            ->whereIn('status', [
                'completed',
                'cancelled',
                'rejected',
            ])
            ->with([
                'merchant.user',
                'user',
                'items.product',
            ])
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view(
            'mealora.driver.orders.history',
            compact(
                'driver',
                'orders',
                'summary'
            )
        );
    }
}