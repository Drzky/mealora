<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Http\Request;

class PromoController extends Controller
{
    public function index(Request $request)
    {
        $promos = Promo::available()
            ->when($request->filled('type'), function ($query) use ($request) {
                if (in_array($request->type, ['percentage', 'fixed', 'shipping'], true)) {
                    $query->where('type', $request->type);
                }
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = trim($request->search);
                $query->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                        ->orWhere('description', 'like', "%{$term}%")
                        ->orWhere('code', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->get();

        return view('mealora.customer.promo.index', [
            'promos' => $promos,
            'activePromos' => $promos,
        ]);
    }
}
