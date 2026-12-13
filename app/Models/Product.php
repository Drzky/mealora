<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'merchant_id',
        'name',
        'slug',
        'description',
        'price',
        'image',
        'category',
        'merchant_name',
        'stock',
        'is_available',
        'is_eco_food',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_available' => 'boolean',
        'is_eco_food' => 'boolean',
    ];

    // Produk dimiliki satu merchant.
    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }

    // Produk dapat muncul di banyak item pesanan.
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Produk dapat muncul pada banyak pesanan.
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot([
                'product_name',
                'price',
                'quantity',
                'subtotal',
            ])
            ->withTimestamps();
    }
}