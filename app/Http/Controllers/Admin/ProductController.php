<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Menampilkan seluruh produk dan statistik.
     */
    public function index(Request $request): View
    {
        // Statistik produk
        $totalProducts = Product::count();

        $availableProducts = Product::where('is_available', true)->count();

        $unavailableProducts = Product::where('is_available', false)->count();

        $outOfStockProducts = Product::where('stock', '<=', 0)->count();

        // Mengambil kategori unik dari kolom products.category
        $categories = Product::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // Query utama
        $query = Product::with('merchant')->latest();

        // Pencarian produk dan merchant
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('merchant_name', 'like', "%{$search}%")
                    ->orWhereHas('merchant', function ($merchantQuery) use ($search) {
                        $merchantQuery->where('store_name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter ketersediaan
        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('is_available', true)
                    ->where('stock', '>', 0);
            } elseif ($request->availability === 'unavailable') {
                $query->where(function ($q) {
                    $q->where('is_available', false)
                        ->orWhere('stock', '<=', 0);
                });
            }
        }

        $products = $query->paginate(10)->withQueryString();

        return view('mealora.admin.products.index', compact(
            'totalProducts',
            'availableProducts',
            'unavailableProducts',
            'outOfStockProducts',
            'categories',
            'products'
        ));
    }


    /**
     * Menampilkan detail produk.
     */
    public function show(Product $product): View
    {
        $product->load('merchant');

        return view('mealora.admin.products.show', compact(
            'product'
        ));
    }


    /**
     * Mengubah ketersediaan produk.
     */
    public function updateAvailability(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'is_available' => [
                'required',
                'boolean'
            ],
        ]);

        $isAvailable = (bool) $validated['is_available'];

        // Produk dengan stok kosong tidak boleh diaktifkan.
        if ($isAvailable && $product->stock <= 0) {
            return back()->with(
                'error',
                'Produk tidak dapat diaktifkan karena stok sedang kosong.'
            );
        }

        $product->update([
            'is_available' => $isAvailable,
        ]);

        return back()->with(
            'success',
            $isAvailable
                ? 'Produk berhasil diaktifkan.'
                : 'Produk berhasil dinonaktifkan.'
        );
    }


    /**
     * Menghapus produk.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $productName = $product->name;

        // Foreign key order_items.product_id pada database
        // menggunakan nullOnDelete, sehingga riwayat pesanan
        // tetap tersimpan walaupun produk dihapus.
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with(
                'success',
                "Produk {$productName} berhasil dihapus."
            );
    }
}