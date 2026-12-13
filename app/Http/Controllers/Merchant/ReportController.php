<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ReportController extends Controller
{
    /**
     * Halaman utama laporan penjualan.
     */
    public function index()
    {
        $merchant = auth()->user()->merchant;

        abort_if(!$merchant, 403);

        $today = Carbon::today();

        // Laporan harian: 7 hari terakhir
        $dailyStart = $today->copy()->subDays(6);
        $dailyEnd = $today->copy();

        // Perbandingan dengan 7 hari sebelumnya
        $dailyPreviousStart = $dailyStart->copy()->subDays(7);
        $dailyPreviousEnd = $dailyStart->copy()->subDay();

        // Laporan mingguan: 4 minggu terakhir
        $weeklyStart = $today->copy()
            ->startOfWeek()
            ->subWeeks(3);

        $weeklyEnd = $today->copy();

        // Perbandingan dengan 4 minggu sebelumnya
        $weeklyPreviousStart = $weeklyStart->copy()->subWeeks(4);
        $weeklyPreviousEnd = $weeklyStart->copy()->subDay();

        // Laporan bulanan: 7 bulan terakhir
        $monthlyStart = $today->copy()
            ->startOfMonth()
            ->subMonths(6);

        $monthlyEnd = $today->copy();

        // Perbandingan dengan 7 bulan sebelumnya
        $monthlyPreviousStart = $monthlyStart->copy()->subMonths(7);
        $monthlyPreviousEnd = $monthlyStart->copy()->subDay();

        $dailyReport = $this->makeReport(
            $merchant->id,
            $dailyStart,
            $dailyEnd,
            $dailyPreviousStart,
            $dailyPreviousEnd,
            'daily'
        );

        $weeklyReport = $this->makeReport(
            $merchant->id,
            $weeklyStart,
            $weeklyEnd,
            $weeklyPreviousStart,
            $weeklyPreviousEnd,
            'weekly'
        );

        $monthlyReport = $this->makeReport(
            $merchant->id,
            $monthlyStart,
            $monthlyEnd,
            $monthlyPreviousStart,
            $monthlyPreviousEnd,
            'monthly'
        );

        return view('mealora.merchant.reports.index', compact(
            'dailyReport',
            'weeklyReport',
            'monthlyReport'
        ));
    }

    /**
     * Membuat data laporan berdasarkan periode.
     */
    private function makeReport(
        $merchantId,
        Carbon $startDate,
        Carbon $endDate,
        Carbon $previousStartDate,
        Carbon $previousEndDate,
        string $type
    ) {
        $orders = $this->getPaidOrders(
            $merchantId,
            $startDate,
            $endDate
        );

        $previousOrders = $this->getPaidOrders(
            $merchantId,
            $previousStartDate,
            $previousEndDate
        );

        $revenue = $orders->sum('merchant_amount');
        $previousRevenue = $previousOrders->sum('merchant_amount');

        $transactions = $orders->count();

        $average = $transactions > 0
            ? $revenue / $transactions
            : 0;

        // Menghitung pertumbuhan pendapatan
        if ($previousRevenue > 0) {
            $growth = (($revenue - $previousRevenue) / $previousRevenue) * 100;
        } elseif ($revenue > 0) {
            $growth = 100;
        } else {
            $growth = 0;
        }

        $labels = [];
        $values = [];

        // Membuat label dan nilai grafik
        if ($type === 'daily') {
            $period = $startDate->copy()->startOfDay();
            $lastPeriod = $endDate->copy()->startOfDay();

            while ($period->lte($lastPeriod)) {
                $key = $period->format('Y-m-d');

                $labels[] = $period->translatedFormat('d M');

                $values[$key] = 0;

                $period->addDay();
            }
        } elseif ($type === 'weekly') {
            $period = $startDate->copy()->startOfWeek();
            $lastPeriod = $endDate->copy()->startOfWeek();

            while ($period->lte($lastPeriod)) {
                $key = $period->format('o-W');

                $labels[] = 'Minggu ' . $period->weekOfYear;

                $values[$key] = 0;

                $period->addWeek();
            }
        } elseif ($type === 'monthly') {
            $period = $startDate->copy()->startOfMonth();
            $lastPeriod = $endDate->copy()->startOfMonth();

            while ($period->lte($lastPeriod)) {
                $key = $period->format('Y-m');

                $labels[] = $period->translatedFormat('M Y');

                $values[$key] = 0;

                $period->addMonth();
            }
        }

        // Memasukkan pendapatan ke dalam kelompok grafik
        foreach ($orders as $order) {
            $payment = $order->payments
                ->whereNotNull('paid_at')
                ->sortBy('paid_at')
                ->first();

            if (!$payment || !$payment->paid_at) {
                continue;
            }

            $paidDate = Carbon::parse($payment->paid_at);

            if ($type === 'daily') {
                $key = $paidDate->format('Y-m-d');
            } elseif ($type === 'weekly') {
                $key = $paidDate->format('o-W');
            } else {
                $key = $paidDate->format('Y-m');
            }

            if (array_key_exists($key, $values)) {
                $values[$key] += (float) $order->merchant_amount;
            }
        }

        return [
            'revenue' => $revenue,
            'growth' => round($growth, 2),
            'transactions' => $transactions,
            'average' => $average,
            'labels' => $labels,
            'values' => array_values($values),
        ];
    }

    /**
     * Mengambil pesanan yang sudah berhasil dibayar.
     */
    private function getPaidOrders(
        $merchantId,
        Carbon $startDate,
        Carbon $endDate
    ): Collection {
        return Order::with([
            'payments' => function ($query) use ($startDate, $endDate) {
                $query->whereNotNull('paid_at')
                    ->whereBetween('paid_at', [
                        $startDate->copy()->startOfDay(),
                        $endDate->copy()->endOfDay(),
                    ])
                    ->orderBy('paid_at');
            },
        ])
            ->where('merchant_id', $merchantId)
            ->whereHas('payments', function ($query) use ($startDate, $endDate) {
                $query->whereNotNull('paid_at')
                    ->whereBetween('paid_at', [
                        $startDate->copy()->startOfDay(),
                        $endDate->copy()->endOfDay(),
                    ]);
            })
            ->get();
    }

    /**
     * Halaman riwayat transaksi merchant.
     */
    public function transactions(Request $request)
    {
        $merchant = auth()->user()->merchant;

        abort_if(!$merchant, 403);

        $query = Order::with([
            'user',
            'payments' => function ($paymentQuery) {
                $paymentQuery->whereNotNull('paid_at')
                    ->orderBy('paid_at');
            },
        ])
            ->where('merchant_id', $merchant->id)
            ->whereHas('payments', function ($paymentQuery) {
                $paymentQuery->whereNotNull('paid_at');
            });

        // Filter tanggal mulai
        if ($request->filled('start_date')) {
            $query->whereHas('payments', function ($paymentQuery) use ($request) {
                $paymentQuery->whereNotNull('paid_at')
                    ->whereDate('paid_at', '>=', $request->start_date);
            });
        }

        // Filter tanggal akhir
        if ($request->filled('end_date')) {
            $query->whereHas('payments', function ($paymentQuery) use ($request) {
                $paymentQuery->whereNotNull('paid_at')
                    ->whereDate('paid_at', '<=', $request->end_date);
            });
        }

        // Pencarian nomor pesanan atau nama pembeli
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'mealora.merchant.reports.transactions',
            compact('orders')
        );
    }
}