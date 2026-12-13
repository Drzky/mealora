<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * Menampilkan dashboard laporan.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        // Query pesanan berdasarkan periode.
        $ordersQuery = Order::query();

        if ($startDate) {
            $ordersQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $ordersQuery->whereDate('created_at', '<=', $endDate);
        }

        // Statistik pesanan.
        $totalOrders = (clone $ordersQuery)->count();

        $pendingOrders = (clone $ordersQuery)
            ->where('status', 'pending')
            ->count();

        $processingOrders = (clone $ordersQuery)
            ->where('status', 'processing')
            ->count();

        $completedOrders = (clone $ordersQuery)
            ->where('status', 'completed')
            ->count();

        $rejectedOrders = (clone $ordersQuery)
            ->where('status', 'rejected')
            ->count();

        $cancelledOrders = (clone $ordersQuery)
            ->where('status', 'cancelled')
            ->count();

        // Total nilai transaksi dari pesanan selesai.
        $totalRevenue = (clone $ordersQuery)
            ->where('status', 'completed')
            ->sum('total_amount');

        // Total pembayaran yang sudah berhasil.
        $paymentsQuery = DB::table('payments')
            ->where('status', 'paid');

        if ($startDate) {
            $paymentsQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $paymentsQuery->whereDate('created_at', '<=', $endDate);
        }

        $totalPayments = (clone $paymentsQuery)->sum('amount');

        $totalMerchants = Merchant::count();

        $activeMerchants = Merchant::where('status', 'active')->count();

        $pendingMerchants = Merchant::where('status', 'pending')->count();

        // Pesanan terbaru.
        $recentOrdersQuery = Order::with([
            'user',
            'merchant',
        ])->latest();

        if ($startDate) {
            $recentOrdersQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $recentOrdersQuery->whereDate('created_at', '<=', $endDate);
        }

        $recentOrders = $recentOrdersQuery->limit(10)->get();

        return view('mealora.admin.reports.index', compact(
            'startDate',
            'endDate',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'completedOrders',
            'rejectedOrders',
            'cancelledOrders',
            'totalRevenue',
            'totalPayments',
            'totalMerchants',
            'activeMerchants',
            'pendingMerchants',
            'recentOrders'
        ));
    }


    /**
     * Menampilkan laporan transaksi pembayaran.
     */
    public function transactions(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,paid,failed,expired,refunded'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $query = DB::table('payments')
            ->join('orders', 'payments.order_id', '=', 'orders.id')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->leftJoin('merchants', 'orders.merchant_id', '=', 'merchants.id')
            ->select([
                'payments.id',
                'payments.order_id',
                'payments.payment_number',
                'payments.payment_method',
                'payments.payment_type',
                'payments.amount',
                'payments.gateway_name',
                'payments.status as payment_status',
                'payments.paid_at',
                'payments.created_at',
                'orders.order_number',
                'orders.status as order_status',
                'users.name as customer_name',
                'merchants.store_name',
            ])
            ->orderByDesc('payments.created_at');

        // Pencarian transaksi.
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('payments.payment_number', 'like', "%{$search}%")
                    ->orWhere('orders.order_number', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%")
                    ->orWhere('merchants.store_name', 'like', "%{$search}%");
            });
        }

        // Filter status pembayaran.
        if (!empty($validated['status'])) {
            $query->where('payments.status', $validated['status']);
        }

        // Filter periode transaksi.
        if ($startDate) {
            $query->whereDate('payments.created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('payments.created_at', '<=', $endDate);
        }

        $transactions = $query->paginate(10)->withQueryString();

        // Statistik pembayaran.
        $paymentStatsQuery = DB::table('payments');

        if ($startDate) {
            $paymentStatsQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $paymentStatsQuery->whereDate('created_at', '<=', $endDate);
        }

        $totalTransactions = (clone $paymentStatsQuery)->count();

        $successfulTransactions = (clone $paymentStatsQuery)
            ->where('status', 'paid')
            ->count();

        $pendingTransactions = (clone $paymentStatsQuery)
            ->where('status', 'pending')
            ->count();

        $failedTransactions = (clone $paymentStatsQuery)
            ->where('status', 'failed')
            ->count();

        $totalPaidAmount = (clone $paymentStatsQuery)
            ->where('status', 'paid')
            ->sum('amount');

        return view('mealora.admin.reports.transactions', compact(
            'startDate',
            'endDate',
            'transactions',
            'totalTransactions',
            'successfulTransactions',
            'pendingTransactions',
            'failedTransactions',
            'totalPaidAmount'
        ));
    }
}