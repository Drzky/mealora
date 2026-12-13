<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Driver extends Model
{
    /**
     * Kolom yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        'user_id',
        'phone',
        'vehicle_type',
        'vehicle_number',
        'photo',
        'status',
        'rejection_reason',
        'is_available',
        'current_latitude',
        'current_longitude',
        'latitude',
        'longitude',
        'last_location_at',
        'location_updated_at',
    ];

    /**
     * Konversi tipe data otomatis.
     */
    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'current_latitude' => 'decimal:7',
            'current_longitude' => 'decimal:7',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'last_location_at' => 'datetime',
            'location_updated_at' => 'datetime',
        ];
    }

    /**
     * Relasi Driver dimiliki oleh satu User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi Driver memiliki banyak pesanan.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'driver_id');
    }

    /**
     * Memeriksa apakah Driver sudah disetujui Admin.
     */
    public function isApproved(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Memeriksa apakah Driver sedang online.
     */
    public function isOnline(): bool
    {
        return $this->is_available === true;
    }
}