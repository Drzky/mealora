<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\EcoPointTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EcoPointController extends Controller
{
    /**
     * Menampilkan saldo dan riwayat Eco Points Customer.
     */
    public function index(Request $request): View
    {
        // Mengambil Customer yang sedang login.
        $user = $request->user();

        // Mengambil saldo Eco Points.
        $ecoPoints = $user->eco_points ?? 0;

        // Mengambil riwayat transaksi poin milik Customer.
        $transactions = EcoPointTransaction::where('user_id', $user->id)
            ->with('order')
            ->latest()
            ->paginate(10);

        return view('mealora.customer.eco-points.index', compact(
            'user',
            'ecoPoints',
            'transactions'
        ));
    }
}