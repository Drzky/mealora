<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Merchant extends Model
{
    protected $fillable = [
        'user_id',
        'store_name',
        'slug',
        'description',
        'logo',
        'banner',
        'phone',
        'address',
        'city',
        'status',
        'is_open',
        'opening_time',
        'closing_time',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'is_open' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    // Relasi merchant dengan akun pemilik.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi merchant dengan seluruh produk.
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    // Relasi merchant dengan seluruh pesanan.
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}