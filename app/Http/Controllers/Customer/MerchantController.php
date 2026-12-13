<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Product;
use Illuminate\Http\Request;

class MerchantController extends Controller
{
    public function index(Request $request)
    {
        $query = Merchant::query()
            ->where('status', 'active')
            ->withCount('products');

        if ($request->filled('search')) {
            $query->where('store_name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->whereHas('products', function ($q) use ($request) {
                $q->where('category', $request->category);
            });
        }

        $merchants = $query->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Product::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->get()
            ->map(fn ($item) => (object) [
                'name' => $item->category,
            ]);

        return view(
            'mealora.customer.merchants.index',
            compact('merchants', 'categories')
        );
    }

    public function show($identifier)
    {
        $merchant = Merchant::where('status', 'active')
            ->where(function ($query) use ($identifier) {
                $query->where('slug', $identifier)
                    ->orWhere('id', $identifier);
            })
            ->firstOrFail();

        $products = $merchant->products()
            ->where('is_available', true)
            ->when(request()->filled('search'), function ($query) {
                $query->where('name', 'like', '%' . request('search') . '%');
            })
            ->when(request()->filled('category'), function ($query) {
                $query->where('category', request('category'));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'mealora.customer.merchants.show',
            compact('merchant', 'products')
        );
    }
}