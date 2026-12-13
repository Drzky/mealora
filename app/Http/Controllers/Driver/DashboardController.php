<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama Driver.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Mengambil profil Driver yang sedang login.
        $driver = Driver::where('user_id', $user->id)
            ->firstOrFail();

        // Pastikan akun sudah disetujui Admin.
        abort_unless(
            $driver->status === 'active',
            403,
            'Akun Driver belum aktif.'
        );

        // Pesanan yang tersedia untuk diambil.
        // Status ready sesuai dengan alur pesanan Merchant.
        // Menggunakan paginate agar mendukung pagination di Blade.
        $availableOrders = Order::with([
                'merchant.user',
                'items.product',
                'user',
            ])
            ->whereNull('driver_id')
            ->where('status', 'ready')
            ->latest()
            ->paginate(10);

        // Pesanan yang sedang ditangani Driver.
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

        // Riwayat pesanan yang telah diselesaikan.
        $completedOrders = Order::with([
                'merchant',
                'user',
            ])
            ->where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->latest()
            ->take(5)
            ->get();

        // Statistik seluruh pesanan Driver.
        $totalOrders = Order::where('driver_id', $driver->id)
            ->count();

        // Jumlah pesanan yang sedang ditangani.
        $activeOrders = Order::where('driver_id', $driver->id)
            ->whereIn('status', [
                'assigned',
                'picked_up',
                'delivering',
            ])
            ->count();

        // Jumlah seluruh pesanan yang telah selesai.
        $completedCount = Order::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->count();

        // Jumlah pesanan selesai hari ini.
        $todayCompletedCount = Order::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->whereDate('updated_at', today())
            ->count();

        // Ringkasan ongkir dari pesanan selesai.
        // Ini belum merupakan komisi bersih Driver.
        $totalDeliveryFees = Order::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->sum('shipping_fee');

        // Total ongkir dari pesanan yang selesai hari ini.
        $todayDeliveryFees = Order::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->whereDate('updated_at', today())
            ->sum('shipping_fee');

        // Statistik jumlah pesanan yang tersedia.
        // Menggunakan status ready sesuai alur Merchant.
        $availableOrderCount = Order::whereNull('driver_id')
            ->where('status', 'ready')
            ->count();

        // Status ketersediaan Driver.
        $isOnline = (bool) $driver->is_available;

        return view('mealora.driver.dashboard', compact(
            'user',
            'driver',
            'availableOrders',
            'currentOrders',
            'completedOrders',
            'totalOrders',
            'activeOrders',
            'completedCount',
            'todayCompletedCount',
            'totalDeliveryFees',
            'todayDeliveryFees',
            'availableOrderCount',
            'isOnline'
        ));
    }
}