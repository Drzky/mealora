<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalMerchants = Merchant::count();

        $pendingMerchants = Merchant::where('status', 'pending')->count();

        $activeMerchants = Merchant::where('status', 'active')->count();

        $rejectedMerchants = Merchant::where('status', 'rejected')->count();

        $recentMerchants = Merchant::latest()
            ->take(5)
            ->get();

        return view('mealora.admin.dashboard', compact(
            'totalMerchants',
            'pendingMerchants',
            'activeMerchants',
            'rejectedMerchants',
            'recentMerchants'
        ));
    }
}