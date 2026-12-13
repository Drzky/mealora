<?php

namespace App\Http\Controllers\Merchant;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        // Pastikan akun merupakan Merchant.
        abort_unless(
            $user && $user->role === 'merchant',
            403,
            'Akses khusus Merchant.'
        );

        // Ambil data toko milik pengguna.
        $merchant = $user->merchant;

        abort_unless(
            $merchant,
            403,
            'Akun ini belum memiliki data toko.'
        );

        // Merchant yang belum disetujui diarahkan ke halaman verifikasi.
        if ($merchant->status !== 'active') {
            return redirect()->route('merchant.verification.status');
        }

        $today = today();

        // ==========================================
        // 1. STATISTIK PESANAN HARI INI
        // ==========================================

        $todayOrders = Order::where('merchant_id', $merchant->id)
            ->whereDate('created_at', $today)
            ->count();

        // Pesanan yang masih menunggu diproses.
        $pendingOrders = Order::where('merchant_id', $merchant->id)
            ->where('status', 'pending')
            ->count();

        // Pesanan yang sedang diproses.
        $processingOrders = Order::where('merchant_id', $merchant->id)
            ->where('status', 'processing')
            ->count();

        // Pesanan yang sudah selesai hari ini.
        $completedOrders = Order::where('merchant_id', $merchant->id)
            ->where('status', 'completed')
            ->whereDate('completed_at', $today)
            ->count();

        // ==========================================
        // 2. PENDAPATAN HARI INI
        // ==========================================

        // Menghitung pendapatan merchant dari pesanan
        // yang pembayarannya sudah berhasil pada hari ini.
        $todayRevenue = Order::where('merchant_id', $merchant->id)
            ->whereHas('payments', function ($query) use ($today) {
                $query->where('status', 'paid')
                    ->whereNotNull('paid_at')
                    ->whereDate('paid_at', $today);
            })
            ->sum('merchant_amount');

        // ==========================================
        // 3. STATISTIK PRODUK
        // ==========================================

        $totalProducts = Product::where('merchant_id', $merchant->id)
            ->count();

        $availableProducts = Product::where('merchant_id', $merchant->id)
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->count();

        $outOfStock = Product::where('merchant_id', $merchant->id)
            ->where('stock', '<=', 0)
            ->count();

        // Produk yang tidak tersedia tetapi stoknya masih ada.
        $inactiveProducts = Product::where('merchant_id', $merchant->id)
            ->where('is_available', false)
            ->where('stock', '>', 0)
            ->count();

        // ==========================================
        // 4. LIMA PESANAN TERBARU
        // ==========================================

        $recentOrders = Order::with(['user', 'items'])
            ->withCount('items')
            ->where('merchant_id', $merchant->id)
            ->latest()
            ->limit(5)
            ->get();

        // ==========================================
        // 5. MENU TERLARIS
        // ==========================================

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.merchant_id', $merchant->id)
            ->where('orders.status', 'completed')
            ->select(
                'order_items.product_id',
                'order_items.product_name',
                DB::raw('COALESCE(products.image, NULL) as image'),
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy(
                'order_items.product_id',
                'order_items.product_name',
                'products.image'
            )
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // ==========================================
        // 6. DATA DASHBOARD
        // ==========================================

        return view('mealora.merchant.dashboard', compact(
            'user',
            'merchant',
            'todayOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'todayRevenue',
            'totalProducts',
            'availableProducts',
            'outOfStock',
            'inactiveProducts',
            'recentOrders',
            'topProducts'
        ));
    }
}