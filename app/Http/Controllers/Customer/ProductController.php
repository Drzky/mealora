<?php

namespace App\Http\Controllers\Customer;


use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan katalog produk.
     */
    public function index(Request $request)
    {
        $query = Product::with('merchant');

        // Pencarian berdasarkan nama produk.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('name', 'like', "%{$search}%");
        }

        // Filter berdasarkan kategori.
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter Eco Food.
        if ($request->boolean('eco_food')) {
            $query->where('is_eco_food', true);
        }

        // Pengurutan produk.
        switch ($request->get('sort')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'name':
                $query->orderBy('name', 'asc');
                break;

            default:
                $query->latest();
                break;
        }

        // Ambil kategori yang tersedia.
        $categories = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'name' => $item->category,
                ];
            });

        // Pagination produk.
        $products = $query
            ->paginate(12)
            ->withQueryString();

        return view(
            'mealora.customer.products.index',
            compact('products', 'categories')
        );
    }

    /**
     * Menampilkan detail produk berdasarkan slug atau ID.
     */
    public function show($identifier)
    {
        $product = Product::with('merchant')
            ->where('slug', $identifier)
            ->orWhere('id', $identifier)
            ->firstOrFail();

        return view(
            'mealora.customer.products.show',
            compact('product')
        );
    }
}