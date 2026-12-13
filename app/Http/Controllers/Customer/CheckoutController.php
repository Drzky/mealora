<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Promo;
use App\Models\PromoRedemption;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with(['product.merchant'])
            ->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        foreach ($cartItems as $item) {
            if (!$item->product) {
                return redirect()->route('customer.cart.index')
                    ->with('error', 'Ada produk yang sudah tidak tersedia.');
            }
        }

        $items = $cartItems;
        $subtotal = $cartItems->sum(fn ($item) =>
            (float) $item->product->price * (int) $item->quantity
        );
        $shippingFee = 0;
        $appliedPromo = $this->resolveSessionPromo($subtotal);
        $discount = $appliedPromo ? $this->calculateDiscount($appliedPromo, $subtotal) : 0;
        $total = max(0, $subtotal + $shippingFee - $discount);

        return view('mealora.customer.checkout.index', compact(
            'cartItems', 'items', 'subtotal', 'shippingFee',
            'discount', 'total', 'appliedPromo'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'customer_latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'customer_longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'address_detail' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'delivery_method' => ['required', 'in:regular,express'],
            'customer_note' => ['nullable', 'string', 'max:2000'],
            'payment_method' => ['required', 'in:cash,bank_transfer,e_wallet'],
        ]);

        $userId = auth()->id();
        $promoCode = session('mealora_applied_promo');

        $orders = DB::transaction(function () use ($validated, $userId, $promoCode) {
            $cartItems = Cart::with('product.merchant')
                ->where('user_id', $userId)->lockForUpdate()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages(['checkout' => 'Keranjang belanja kamu kosong.']);
            }

            foreach ($cartItems as $cartItem) {
                if (!$cartItem->product) {
                    throw ValidationException::withMessages(['checkout' => 'Salah satu produk sudah tidak tersedia.']);
                }
            }

            $prepared = [];
            $grandSubtotal = 0;

            foreach ($cartItems as $cartItem) {
                $product = Product::whereKey($cartItem->product_id)->lockForUpdate()->first();

                if (!$product || !$product->is_available || $product->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'checkout' => 'Stok produk ' . ($cartItem->name ?? $cartItem->product->name ?? '') . ' tidak mencukupi atau sudah tidak tersedia.',
                    ]);
                }

                if (!$product->merchant_id) {
                    throw ValidationException::withMessages(['checkout' => 'Merchant produk tidak ditemukan.']);
                }

                $lineSubtotal = (float) $product->price * (int) $cartItem->quantity;
                $grandSubtotal += $lineSubtotal;

                $prepared[] = [
                    'merchant_id' => $product->merchant_id,
                    'product' => $product,
                    'product_name' => $product->name,
                    'price' => (float) $product->price,
                    'quantity' => (int) $cartItem->quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $promo = null;
            $grandDiscount = 0;

            if ($promoCode) {
                $promo = Promo::whereRaw('UPPER(code) = ?', [strtoupper($promoCode)])
                    ->lockForUpdate()->first();

                if (
                    !$promo ||
                    !$promo->is_active ||
                    ($promo->start_date && $promo->start_date->isFuture()) ||
                    ($promo->end_date && $promo->end_date->isPast()) ||
                    ($promo->usage_limit !== null && $promo->usage_count >= $promo->usage_limit)
                ) {
                    throw ValidationException::withMessages(['voucher' => 'Voucher sudah tidak aktif atau kuotanya habis. Silakan pilih voucher lain.']);
                }

                if ($grandSubtotal < (float) $promo->minimum_purchase) {
                    throw ValidationException::withMessages(['voucher' => 'Total belanja tidak lagi memenuhi minimum penggunaan voucher.']);
                }

                if ($promo->type === 'shipping') {
                    throw ValidationException::withMessages(['voucher' => 'Voucher gratis ongkir belum dapat digunakan karena biaya pengiriman belum dikonfigurasi.']);
                }

                $grandDiscount = $this->calculateDiscount($promo, $grandSubtotal);
            }

            $groups = collect($prepared)->groupBy('merchant_id');
            $createdOrders = collect();
            $groupCode = (string) Str::uuid();
            $allocatedDiscount = 0;
            $groupIndex = 0;
            $groupCount = $groups->count();

            foreach ($groups as $merchantId => $merchantItems) {
                $subtotal = collect($merchantItems)->sum('subtotal');
                $groupIndex++;

                // Satu voucher berlaku untuk seluruh keranjang.
                // Diskon dibagi proporsional ke masing-masing pesanan merchant.
                if ($groupIndex === $groupCount) {
                    $discount = max(0, $grandDiscount - $allocatedDiscount);
                } else {
                    $discount = $grandSubtotal > 0
                        ? round($grandDiscount * ($subtotal / $grandSubtotal), 2)
                        : 0;
                    $allocatedDiscount += $discount;
                }

                $shippingFee = 0;
                $total = max(0, $subtotal + $shippingFee - $discount);

                $commissionRate = 10;
                $commissionAmount = $subtotal * ($commissionRate / 100);
                $merchantAmount = $subtotal - $commissionAmount;

                $shippingAddress = $validated['shipping_address'];
                if (!empty($validated['address_detail'])) {
                    $shippingAddress .= "\nDetail lokasi: " . $validated['address_detail'];
                }
                if (!empty($validated['postal_code'])) {
                    $shippingAddress .= "\nKode pos: " . $validated['postal_code'];
                }

                $deliveryLabel = $validated['delivery_method'] === 'express' ? 'Express' : 'Reguler';
                $customerNote = trim('[Pengiriman: ' . $deliveryLabel . ']' .
                    (!empty($validated['customer_note']) ? "\n" . $validated['customer_note'] : ''));

                $order = Order::create([
                    'order_number' => 'MLR-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
                    'user_id' => $userId,
                    'merchant_id' => $merchantId,
                    'recipient_name' => $validated['recipient_name'],
                    'recipient_phone' => $validated['recipient_phone'],
                    'shipping_address' => $shippingAddress,
                    'customer_latitude' => $validated['customer_latitude'] ?? null,
                    'customer_longitude' => $validated['customer_longitude'] ?? null,
                    'customer_note' => $customerNote,
                    'subtotal' => $subtotal,
                    'shipping_fee' => $shippingFee,
                    'discount_amount' => $discount,
                    'promo_code' => $promo?->code,
                    'commission_rate' => $commissionRate,
                    'commission_base_amount' => $subtotal,
                    'commission_amount' => $commissionAmount,
                    'merchant_amount' => $merchantAmount,
                    'total_amount' => $total,
                    'status' => 'pending',
                ]);

                foreach ($merchantItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product_name'],
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    $item['product']->decrement('stock', $item['quantity']);
                }

                $payment = Payment::create([
                    'order_id' => $order->id,
                    'payment_number' => 'PAY-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(5)),
                    'payment_method' => $validated['payment_method'],
                    'payment_type' => 'manual',
                    'amount' => $total,
                    'status' => 'pending',
                ]);

                $createdOrders->push(['order' => $order, 'payment' => $payment]);
            }

            if ($promo && $grandDiscount > 0) {
                PromoRedemption::create([
                    'promo_id' => $promo->id,
                    'user_id' => $userId,
                    'order_group_code' => $groupCode,
                    'discount_amount' => $grandDiscount,
                ]);

                $promo->increment('usage_count');
            }

            Cart::where('user_id', $userId)->delete();

            return $createdOrders;
        });

        session()->forget('mealora_applied_promo');

        $firstOrder = $orders->first();

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dibuat. Nomor pesanan: ' . $firstOrder['order']->order_number);
    }

    private function resolveSessionPromo(float $subtotal): ?Promo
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
