<?php

namespace App\Http\Controllers\Customer;


use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with(['product.merchant'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $subtotal = $cartItems->sum(fn ($item) =>
            (float) ($item->product->price ?? 0) * (int) $item->quantity
        );

        $appliedPromo = $this->getAppliedPromo($subtotal);
        $discount = $appliedPromo ? $this->calculateDiscount($appliedPromo, $subtotal) : 0;
        $shippingFee = 0;
        $total = max(0, $subtotal + $shippingFee - $discount);

        return view('mealora.customer.cart.index', compact(
            'cartItems', 'subtotal', 'appliedPromo', 'discount', 'shippingFee', 'total'
        ));
    }

    public function applyVoucher(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $code = strtoupper(trim($request->code));
        $promo = Promo::available()->whereRaw('UPPER(code) = ?', [$code])->first();

        if (!$promo) {
            return back()->with('error', 'Kode voucher tidak ditemukan, sudah kedaluwarsa, atau kuotanya habis.');
        }

        $subtotal = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get()
            ->sum(fn ($item) => (float) ($item->product->price ?? 0) * (int) $item->quantity);

        if ($subtotal <= 0) {
            return back()->with('error', 'Keranjang kamu masih kosong.');
        }

        if ($subtotal < (float) $promo->minimum_purchase) {
            return back()->with('error', 'Minimum belanja untuk voucher ini adalah Rp' . number_format($promo->minimum_purchase, 0, ',', '.') . '.');
        }

        if ($promo->type === 'shipping') {
            return back()->with('error', 'Voucher gratis ongkir belum dapat digunakan karena biaya pengiriman MEALORA saat ini belum dikonfigurasi.');
        }

        session(['mealora_applied_promo' => $promo->code]);

        return redirect()->route('customer.cart.index')
            ->with('success', 'Voucher ' . $promo->code . ' berhasil diterapkan.');
    }

    public function removeVoucher()
    {
        session()->forget('mealora_applied_promo');

        return redirect()->route('customer.cart.index')
            ->with('success', 'Voucher berhasil dilepas dari keranjang.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        try {
            DB::transaction(function () use ($validated, $quantity) {
                $product = Product::whereKey($validated['product_id'])
                    ->lockForUpdate()->firstOrFail();

                if (!$product->is_available || $product->stock < 1) {
                    throw new \RuntimeException('Produk sedang tidak tersedia atau stok habis.');
                }

                $cart = Cart::where('user_id', auth()->id())
                    ->where('product_id', $product->id)
                    ->lockForUpdate()->first();

                $newQuantity = ($cart ? $cart->quantity : 0) + $quantity;

                if ($newQuantity > $product->stock) {
                    throw new \RuntimeException('Jumlah produk melebihi stok yang tersedia. Stok tersisa: ' . $product->stock);
                }

                if ($cart) {
                    $cart->quantity = $newQuantity;
                    $cart->save();
                } else {
                    Cart::create([
                        'user_id' => auth()->id(),
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                    ]);
                }
            });

            return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function update(Request $request, Cart $cart)
    {
        abort_unless((int) $cart->user_id === (int) auth()->id(), 403);

        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $product = Product::findOrFail($cart->product_id);

        if (!$product->is_available || $validated['quantity'] > $product->stock) {
            return back()->with('error', 'Jumlah produk melebihi stok yang tersedia.');
        }

        $cart->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy(Cart $cart)
    {
        abort_unless((int) $cart->user_id === (int) auth()->id(), 403);
        $cart->delete();

        if (Cart::where('user_id', auth()->id())->count() === 0) {
            session()->forget('mealora_applied_promo');
        }

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    private function getAppliedPromo(float $subtotal): ?Promo
    {
        $code = session('mealora_applied_promo');
        if (!$code) return null;

        $promo = Promo::available()->whereRaw('UPPER(code) = ?', [strtoupper($code)])->first();

        if (!$promo || $subtotal < (float) $promo->minimum_purchase || $promo->type === 'shipping') {
            session()->forget('mealora_applied_promo');
            return null;
        }

        return $promo;
    }

    private function calculateDiscount(Promo $promo, float $subtotal): float
    {
        if ($promo->type === 'fixed') {
            return min($subtotal, (float) $promo->value);
        }

        if ($promo->type === 'percentage') {
            $discount = $subtotal * ((float) $promo->value / 100);
            if ($promo->maximum_discount !== null) {
                $discount = min($discount, (float) $promo->maximum_discount);
            }
            return min($subtotal, $discount);
        }

        return 0;
    }
}
