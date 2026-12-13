<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard Customer MEALORA.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // Kategori makanan yang ditampilkan di dashboard.
        $categories = collect([
            ['name' => 'Nasi & Rice', 'icon' => 'fa-bowl-rice'],
            ['name' => 'Ayam', 'icon' => 'fa-drumstick-bite'],
            ['name' => 'Mie', 'icon' => 'fa-bowl-food'],
            ['name' => 'Seafood', 'icon' => 'fa-fish'],
            ['name' => 'Minuman', 'icon' => 'fa-mug-hot'],
            ['name' => 'Snack', 'icon' => 'fa-cookie-bite'],
            ['name' => 'Dessert', 'icon' => 'fa-ice-cream'],
            ['name' => 'Lainnya', 'icon' => 'fa-ellipsis'],
        ]);

        // Mengambil produk yang tersedia untuk Customer.
        // Produk dari Merchant yang belum aktif tidak ditampilkan.
        $products = Product::with('merchant')
            ->where('is_available', true)
            ->where('stock', '>', 0)
            ->where(function ($query) {
                $query->whereNull('merchant_id')
                    ->orWhereHas('merchant', function ($merchantQuery) {
                        $merchantQuery->where('status', 'active');
                    });
            })
            ->latest()
            ->take(8)
            ->get();

        // Mengambil Merchant yang sudah disetujui Admin.
        $merchants = Merchant::where('status', 'active')
            ->latest()
            ->take(8)
            ->get();

        // Promo belum dihubungkan karena Model dan tabel
        // Promo belum tersedia pada proyek yang diperiksa.
        $promos = collect();

        return view(
            'mealora.customer.dashboard.index',
            compact(
                'user',
                'categories',
                'products',
                'merchants',
                'promos'
            )
        );
    }
}