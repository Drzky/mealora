
@props([
    'status' => 'unknown',
    'type' => 'general',
    'label' => null,
    'size' => 'normal',
    'icon' => true,
    'dot' => false,
    'class' => '',
])

@php
    $normalizedStatus = strtolower(trim((string) $status));
    $normalizedStatus = str_replace([' ', '-'], '_', $normalizedStatus);
    $normalizedType = strtolower(trim((string) $type));

    $statusMap = [

        // STATUS PESANAN
        'order' => [
            'pending' => [
                'label' => 'Menunggu Konfirmasi',
                'color' => 'warning',
                'icon' => 'clock',
            ],
            'new' => [
                'label' => 'Pesanan Baru',
                'color' => 'info',
                'icon' => 'bell',
            ],
            'confirmed' => [
                'label' => 'Pesanan Diterima',
                'color' => 'info',
                'icon' => 'check',
            ],
            'accepted' => [
                'label' => 'Diterima',
                'color' => 'info',
                'icon' => 'check',
            ],
            'processing' => [
                'label' => 'Sedang Diproses',
                'color' => 'primary',
                'icon' => 'chef',
            ],
            'preparing' => [
                'label' => 'Sedang Disiapkan',
                'color' => 'primary',
                'icon' => 'chef',
            ],
            'ready' => [
                'label' => 'Siap Diambil Driver',
                'color' => 'success',
                'icon' => 'package',
            ],
            'ready_for_pickup' => [
                'label' => 'Siap Diambil',
                'color' => 'success',
                'icon' => 'package',
            ],
            'picked_up' => [
                'label' => 'Sedang Diantar',
                'color' => 'info',
                'icon' => 'truck',
            ],
            'on_delivery' => [
                'label' => 'Dalam Pengiriman',
                'color' => 'info',
                'icon' => 'truck',
            ],
            'delivering' => [
                'label' => 'Dalam Pengiriman',
                'color' => 'info',
                'icon' => 'truck',
            ],
            'delivered' => [
                'label' => 'Telah Diterima Customer',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'completed' => [
                'label' => 'Selesai',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'color' => 'danger',
                'icon' => 'x-circle',
            ],
            'canceled' => [
                'label' => 'Dibatalkan',
                'color' => 'danger',
                'icon' => 'x-circle',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'color' => 'danger',
                'icon' => 'ban',
            ],
            'failed' => [
                'label' => 'Gagal',
                'color' => 'danger',
                'icon' => 'x-circle',
            ],
        ],

        // STATUS PEMBAYARAN
        'payment' => [
            'pending' => [
                'label' => 'Menunggu Pembayaran',
                'color' => 'warning',
                'icon' => 'clock',
            ],
            'unpaid' => [
                'label' => 'Belum Dibayar',
                'color' => 'warning',
                'icon' => 'clock',
            ],
            'paid' => [
                'label' => 'Sudah Dibayar',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'success' => [
                'label' => 'Pembayaran Berhasil',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'completed' => [
                'label' => 'Pembayaran Berhasil',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'failed' => [
                'label' => 'Pembayaran Gagal',
                'color' => 'danger',
                'icon' => 'x-circle',
            ],
            'expired' => [
                'label' => 'Kedaluwarsa',
                'color' => 'danger',
                'icon' => 'alert',
            ],
            'refunded' => [
                'label' => 'Dana Dikembalikan',
                'color' => 'purple',
                'icon' => 'refresh',
            ],
            'partially_refunded' => [
                'label' => 'Pengembalian Sebagian',
                'color' => 'purple',
                'icon' => 'refresh',
            ],
            'processing' => [
                'label' => 'Memproses Pembayaran',
                'color' => 'info',
                'icon' => 'loader',
            ],
        ],

        // PRODUK
        'product' => [
            'available' => [
                'label' => 'Tersedia',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'active' => [
                'label' => 'Aktif',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'inactive' => [
                'label' => 'Tidak Aktif',
                'color' => 'secondary',
                'icon' => 'pause',
            ],
            'unavailable' => [
                'label' => 'Tidak Tersedia',
                'color' => 'secondary',
                'icon' => 'pause',
            ],
            'out_of_stock' => [
                'label' => 'Stok Habis',
                'color' => 'danger',
                'icon' => 'alert',
            ],
            'sold_out' => [
                'label' => 'Habis Terjual',
                'color' => 'danger',
                'icon' => 'alert',
            ],
            'draft' => [
                'label' => 'Draft',
                'color' => 'secondary',
                'icon' => 'file',
            ],
        ],

        // TOKO
        'store' => [
            'open' => [
                'label' => 'Toko Buka',
                'color' => 'success',
                'icon' => 'store',
            ],
            'closed' => [
                'label' => 'Toko Tutup',
                'color' => 'danger',
                'icon' => 'store',
            ],
            'break' => [
                'label' => 'Sedang Istirahat',
                'color' => 'warning',
                'icon' => 'clock',
            ],
            'busy' => [
                'label' => 'Sedang Ramai',
                'color' => 'warning',
                'icon' => 'activity',
            ],
        ],

        // VERIFIKASI MERCHANT
        'verification' => [
            'pending' => [
                'label' => 'Menunggu Verifikasi',
                'color' => 'warning',
                'icon' => 'clock',
            ],
            'submitted' => [
                'label' => 'Dokumen Dikirim',
                'color' => 'info',
                'icon' => 'file',
            ],
            'review' => [
                'label' => 'Sedang Ditinjau',
                'color' => 'info',
                'icon' => 'search',
            ],
            'under_review' => [
                'label' => 'Sedang Ditinjau',
                'color' => 'info',
                'icon' => 'search',
            ],
            'active' => [
                'label' => 'Terverifikasi',
                'color' => 'success',
                'icon' => 'shield-check',
            ],
            'approved' => [
                'label' => 'Disetujui',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'color' => 'danger',
                'icon' => 'x-circle',
            ],
            'suspended' => [
                'label' => 'Ditangguhkan',
                'color' => 'danger',
                'icon' => 'ban',
            ],
        ],

        // STATUS UMUM
        'general' => [
            'active' => [
                'label' => 'Aktif',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'inactive' => [
                'label' => 'Nonaktif',
                'color' => 'secondary',
                'icon' => 'pause',
            ],
            'success' => [
                'label' => 'Berhasil',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'failed' => [
                'label' => 'Gagal',
                'color' => 'danger',
                'icon' => 'x-circle',
            ],
            'pending' => [
                'label' => 'Menunggu',
                'color' => 'warning',
                'icon' => 'clock',
            ],
            'warning' => [
                'label' => 'Perhatian',
                'color' => 'warning',
                'icon' => 'alert',
            ],
            'info' => [
                'label' => 'Informasi',
                'color' => 'info',
                'icon' => 'info',
            ],
            'approved' => [
                'label' => 'Disetujui',
                'color' => 'success',
                'icon' => 'check-circle',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'color' => 'danger',
                'icon' => 'x-circle',
            ],
            'unknown' => [
                'label' => 'Tidak Diketahui',
                'color' => 'secondary',
                'icon' => 'help',
            ],
        ],
    ];

    $statusData = $statusMap[$normalizedType][$normalizedStatus]
        ?? $statusMap['general'][$normalizedStatus]
        ?? [
            'label' => ucwords(str_replace('_', ' ', $normalizedStatus)),
            'color' => 'secondary',
            'icon' => 'help',
        ];

    $displayLabel = $label ?? $statusData['label'];
    $displayColor = $statusData['color'];
    $displayIcon = $statusData['icon'];

    $allowedColors = [
        'primary',
        'success',
        'warning',
        'danger',
        'info',
        'secondary',
        'purple',
    ];

    if (!in_array($displayColor, $allowedColors, true)) {
        $displayColor = 'secondary';
    }

    $allowedSizes = ['small', 'normal', 'large'];

    if (!in_array($size, $allowedSizes, true)) {
        $size = 'normal';
    }

    $badgeClasses = $attributes->class([
        'merchant-status-badge',
        'status-' . $displayColor,
        'status-size-' . $size,
        'status-with-dot' => $dot,
        'status-with-icon' => $icon,
        $class,
    ]);
@endphp

<span {{ $badgeClasses }}>

    @if($dot)
        <span class="status-indicator-dot"></span>
    @elseif($icon)
        <span class="status-icon">
            @php
                $iconClasses = [
                    'clock' => 'fa-regular fa-clock',
                    'check' => 'fa-solid fa-check',
                    'check-circle' => 'fa-solid fa-circle-check',
                    'x-circle' => 'fa-solid fa-circle-xmark',
                    'ban' => 'fa-solid fa-ban',
                    'alert' => 'fa-solid fa-triangle-exclamation',
                    'bell' => 'fa-solid fa-bell',
                    'chef' => 'fa-solid fa-utensils',
                    'package' => 'fa-solid fa-box',
                    'truck' => 'fa-solid fa-truck',
                    'store' => 'fa-solid fa-store',
                    'pause' => 'fa-solid fa-pause',
                    'file' => 'fa-solid fa-file',
                    'refresh' => 'fa-solid fa-rotate',
                    'loader' => 'fa-solid fa-spinner',
                    'search' => 'fa-solid fa-magnifying-glass',
                    'shield-check' => 'fa-solid fa-shield-halved',
                    'activity' => 'fa-solid fa-chart-line',
                    'info' => 'fa-solid fa-circle-info',
                    'help' => 'fa-solid fa-circle-question',
                ];
            @endphp

            <i class="{{ $iconClasses[$displayIcon] ?? 'fa-solid fa-circle-question' }}"></i>
        </span>
    @endif

    <span class="status-label">{{ $displayLabel }}</span>

</span>

<style>
.merchant-status-badge {
    --badge-color: #398FE0;
    --badge-bg: #EAF4FF;
    --badge-border: #D5E9FC;

    width: fit-content;
    max-width: 100%;
    min-height: 25px;
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 5px 10px;
    overflow: hidden;
    color: var(--badge-color);
    background: var(--badge-bg);
    border: 1px solid var(--badge-border);
    border-radius: 7px;
    font-size: 10px;
    font-weight: 750;
    line-height: 1.2;
    white-space: nowrap;
    vertical-align: middle;
    box-sizing: border-box;
}

.merchant-status-badge::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(110deg, rgba(255,255,255,.25), transparent 45%);
    pointer-events: none;
}

.status-primary {
    --badge-color: #246DB5;
    --badge-bg: #EAF4FF;
    --badge-border: #D5E9FC;
}

.status-success {
    --badge-color: #138D63;
    --badge-bg: #E8F8F0;
    --badge-border: #C9EFDE;
}

.status-warning {
    --badge-color: #C17A18;
    --badge-bg: #FFF5E5;
    --badge-border: #F8E4BD;
}

.status-danger {
    --badge-color: #D44747;
    --badge-bg: #FFF0F0;
    --badge-border: #F7D2D2;
}

.status-info {
    --badge-color: #16869D;
    --badge-bg: #E9F8FB;
    --badge-border: #CCEDF2;
}

.status-secondary {
    --badge-color: #68788D;
    --badge-bg: #F1F4F8;
    --badge-border: #E1E7EF;
}

.status-purple {
    --badge-color: #7557BB;
    --badge-bg: #F2EDFF;
    --badge-border: #E2D9FC;
}

.status-icon {
    width: 13px;
    height: 13px;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.status-icon i {
    font-size: 11px;
}

.status-indicator-dot {
    width: 6px;
    height: 6px;
    flex-shrink: 0;
    display: inline-block;
    background: currentColor;
    border-radius: 50%;
}

.status-size-small {
    min-height: 21px;
    padding: 3px 7px;
    border-radius: 6px;
    font-size: 9px;
    gap: 4px;
}

.status-size-small .status-icon {
    width: 11px;
    height: 11px;
}

.status-size-large {
    min-height: 31px;
    padding: 7px 12px;
    border-radius: 9px;
    font-size: 11px;
    gap: 6px;
}

.status-size-large .status-icon {
    width: 15px;
    height: 15px;
}

.merchant-status-badge:focus-visible {
    outline: 3px solid rgba(57,143,224,.3);
    outline-offset: 2px;
}
</style>
