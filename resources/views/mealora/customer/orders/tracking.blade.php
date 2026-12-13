
@extends('mealora.customer.layouts.app')

@section('title', 'Lacak Pesanan')

@section('content')

@php
    $formatRupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');

    $status = strtolower($order->status ?? 'pending');

    $statusConfig = [
        'pending' => [
            'label' => 'Menunggu Konfirmasi',
            'description' => 'Pesanan sedang menunggu konfirmasi merchant.',
            'icon' => 'fa-clock',
            'step' => 0,
        ],
        'confirmed' => [
            'label' => 'Pesanan Dikonfirmasi',
            'description' => 'Merchant telah menerima pesananmu.',
            'icon' => 'fa-check-circle',
            'step' => 1,
        ],
        'preparing' => [
            'label' => 'Sedang Disiapkan',
            'description' => 'Merchant sedang menyiapkan makanan.',
            'icon' => 'fa-utensils',
            'step' => 2,
        ],
        'ready' => [
            'label' => 'Siap Diambil Driver',
            'description' => 'Pesanan sudah siap untuk diambil driver.',
            'icon' => 'fa-box',
            'step' => 3,
        ],
        'picked_up' => [
            'label' => 'Dalam Perjalanan',
            'description' => 'Driver sedang mengantarkan pesananmu.',
            'icon' => 'fa-motorcycle',
            'step' => 4,
        ],
        'delivered' => [
            'label' => 'Pesanan Diterima',
            'description' => 'Pesanan telah sampai di alamat tujuan.',
            'icon' => 'fa-check-circle',
            'step' => 5,
        ],
        'completed' => [
            'label' => 'Pesanan Selesai',
            'description' => 'Transaksi pesanan telah selesai.',
            'icon' => 'fa-check-circle',
            'step' => 5,
        ],
        'cancelled' => [
            'label' => 'Pesanan Dibatalkan',
            'description' => 'Pesanan ini telah dibatalkan.',
            'icon' => 'fa-times-circle',
            'step' => -1,
        ],
    ];

    $current = $statusConfig[$status] ?? [
        'label' => ucfirst(str_replace('_', ' ', $status)),
        'description' => 'Status pesanan sedang diperbarui.',
        'icon' => 'fa-info-circle',
        'step' => 0,
    ];

    $steps = [
        [
            'title' => 'Pesanan Dibuat',
            'description' => 'Pesanan berhasil dibuat di MEALORA.',
            'icon' => 'fa-receipt',
        ],
        [
            'title' => 'Pesanan Dikonfirmasi',
            'description' => 'Merchant menerima pesanan.',
            'icon' => 'fa-store',
        ],
        [
            'title' => 'Sedang Disiapkan',
            'description' => 'Makanan sedang diproses merchant.',
            'icon' => 'fa-utensils',
        ],
        [
            'title' => 'Siap Diambil',
            'description' => 'Pesanan siap diambil oleh driver.',
            'icon' => 'fa-box',
        ],
        [
            'title' => 'Dalam Pengiriman',
            'description' => 'Driver mengantarkan pesanan.',
            'icon' => 'fa-motorcycle',
        ],
        [
            'title' => 'Pesanan Diterima',
            'description' => 'Pesanan sampai kepada pelanggan.',
            'icon' => 'fa-check-circle',
        ],
    ];

    $merchant = $order->merchant ?? null;

    // Sesuaikan relasi driver setelah model dan relasi Driver selesai dibuat.
    $driver = $driver ?? ($order->driver ?? null);
@endphp

<style>
    .tracking-page {
        max-width: 1250px;
        margin: 0 auto;
        padding-bottom: 45px;
    }

    .tracking-heading {
        margin-bottom: 23px;
    }

    .tracking-back {
        display: inline-flex;
        gap: 8px;
        align-items: center;
        color: #2455D6;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 17px;
    }

    .tracking-heading h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 26px;
        font-weight: 800;
        color: #202B45;
        margin-bottom: 5px;
    }

    .tracking-heading p {
        color: #8490A5;
        font-size: 13px;
        margin: 0;
    }

    .tracking-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 350px;
        gap: 22px;
        align-items: start;
    }

    .tracking-left {
        display: flex;
        flex-direction: column;
        gap: 19px;
    }

    .tracking-card,
    .tracking-summary {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 17px;
        padding: 23px;
        box-shadow: 0 5px 22px rgba(28, 45, 85, .035);
    }

    .tracking-status-banner {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 19px;
        border-radius: 13px;
        background: #EEF3FF;
        color: #2455D6;
        margin-bottom: 19px;
    }

    .tracking-status-banner.cancelled {
        background: #FFF0F0;
        color: #D94A55;
    }

    .tracking-status-banner.completed {
        background: #E8F8EF;
        color: #169653;
    }

    .tracking-status-icon {
        width: 49px;
        height: 49px;
        border-radius: 14px;
        background: rgba(255,255,255,.8);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .tracking-status-info strong {
        display: block;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .tracking-status-info span {
        font-size: 11px;
        line-height: 1.6;
    }

    .tracking-order-number {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        background: #F7F9FD;
        border-radius: 10px;
        padding: 13px;
    }

    .tracking-order-number span {
        color: #8490A5;
        font-size: 11px;
    }

    .tracking-order-number strong {
        color: #202B45;
        font-size: 12px;
        font-weight: 800;
        word-break: break-all;
    }

    .tracking-card-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 21px;
    }

    .tracking-card-icon {
        width: 39px;
        height: 39px;
        border-radius: 11px;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .tracking-card-heading h3 {
        color: #202B45;
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .tracking-card-heading p {
        color: #8490A5;
        font-size: 11px;
        margin: 0;
    }

    .tracking-timeline {
        position: relative;
        padding-left: 7px;
    }

    .tracking-step {
        display: flex;
        gap: 14px;
        position: relative;
        padding-bottom: 28px;
    }

    .tracking-step:last-child {
        padding-bottom: 0;
    }

    .tracking-step-marker {
        width: 31px;
        height: 31px;
        border-radius: 50%;
        background: #F0F2F7;
        color: #A5AEC0;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        position: relative;
        z-index: 1;
        font-size: 11px;
    }

    .tracking-step:not(:last-child) .tracking-step-marker:after {
        content: '';
        position: absolute;
        top: 31px;
        left: 14px;
        width: 2px;
        height: 28px;
        background: #E5EAF3;
    }

    .tracking-step.done .tracking-step-marker {
        background: #E8F8EF;
        color: #169653;
    }

    .tracking-step.done:not(:last-child) .tracking-step-marker:after {
        background: #45B980;
    }

    .tracking-step.current .tracking-step-marker {
        background: #2455D6;
        color: #fff;
        box-shadow: 0 0 0 5px #EAF0FF;
    }

    .tracking-step-info {
        padding-top: 3px;
    }

    .tracking-step-info strong {
        display: block;
        color: #202B45;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .tracking-step-info span {
        display: block;
        color: #8490A5;
        font-size: 11px;
        line-height: 1.5;
    }

    .tracking-step:not(.done):not(.current) .tracking-step-info strong {
        color: #9AA5B7;
    }

    .driver-profile {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .driver-avatar {
        width: 61px;
        height: 61px;
        border-radius: 15px;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        overflow: hidden;
        flex-shrink: 0;
    }

    .driver-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .driver-info {
        flex: 1;
        min-width: 0;
    }

    .driver-info strong {
        display: block;
        color: #202B45;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .driver-info span {
        display: block;
        color: #8490A5;
        font-size: 11px;
        line-height: 1.5;
    }

    .driver-contact {
        display: flex;
        gap: 8px;
    }

    .driver-contact a {
        width: 37px;
        height: 37px;
        border-radius: 10px;
        background: #EEF3FF;
        color: #2455D6;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .driver-unavailable {
        display: flex;
        gap: 11px;
        align-items: flex-start;
        background: #F7F9FD;
        padding: 14px;
        border-radius: 11px;
        color: #8490A5;
        font-size: 11px;
        line-height: 1.6;
    }

    .driver-unavailable i {
        color: #2455D6;
        font-size: 16px;
        margin-top: 2px;
    }

    .delivery-information {
        display: flex;
        gap: 12px;
        margin-bottom: 17px;
    }

    .delivery-information:last-child {
        margin-bottom: 0;
    }

    .delivery-information i {
        width: 19px;
        color: #2455D6;
        font-size: 15px;
        margin-top: 2px;
    }

    .delivery-information strong {
        display: block;
        color: #202B45;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .delivery-information span {
        display: block;
        color: #8490A5;
        font-size: 11px;
        line-height: 1.6;
    }

    .tracking-summary {
        position: sticky;
        top: 105px;
    }

    .tracking-summary h3 {
        color: #202B45;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 18px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 14px;
        color: #8490A5;
        font-size: 12px;
    }

    .summary-row strong {
        color: #202B45;
        font-weight: 700;
        text-align: right;
    }

    .summary-divider {
        border-top: 1px dashed #E1E6F0;
        margin: 17px 0;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .summary-total span {
        color: #202B45;
        font-size: 13px;
        font-weight: 800;
    }

    .summary-total strong {
        color: #2455D6;
        font-size: 19px;
        font-weight: 900;
        text-align: right;
    }

    .tracking-button {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 13px;
        border-radius: 10px;
        background: #EEF3FF;
        color: #2455D6;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .tracking-button:hover {
        background: #E0E9FF;
        color: #173EA9;
    }

    .tracking-button.primary {
        background: #2455D6;
        color: #fff;
    }

    .tracking-button.primary:hover {
        background: #173EA9;
        color: #fff;
    }

    .cancelled-message {
        background: #FFF0F0;
        color: #D94A55;
        border-radius: 11px;
        padding: 14px;
        font-size: 11px;
        line-height: 1.6;
    }

    @media(max-width: 950px) {
        .tracking-layout {
            grid-template-columns: 1fr;
        }

        .tracking-summary {
            position: static;
        }
    }

    @media(max-width: 600px) {
        .tracking-heading h1 {
            font-size: 22px;
        }

        .tracking-card,
        .tracking-summary {
            padding: 17px;
        }

        .tracking-status-banner {
            padding: 14px;
        }

        .driver-profile {
            flex-wrap: wrap;
        }

        .driver-contact {
            width: 100%;
            margin-left: 74px;
        }
    }
</style>

<div class="tracking-page">

    <div class="tracking-heading">

        <a href="{{ url('/my-orders/' . $order->id) }}" class="tracking-back">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Detail Pesanan
        </a>

        <h1>Lacak Pesanan</h1>

        <p>Pantau perkembangan pesananmu hingga sampai di tujuan.</p>

    </div>

    <div class="tracking-layout">

        <div class="tracking-left">

            {{-- STATUS TERKINI --}}
            <section class="tracking-card">

                <div class="tracking-status-banner {{ $status === 'cancelled' ? 'cancelled' : (in_array($status, ['delivered', 'completed']) ? 'completed' : '') }}">

                    <div class="tracking-status-icon">
                        <i class="fas {{ $current['icon'] }}"></i>
                    </div>

                    <div class="tracking-status-info">
                        <strong>{{ $current['label'] }}</strong>
                        <span>{{ $current['description'] }}</span>
                    </div>

                </div>

                <div class="tracking-order-number">
                    <span>Nomor Pesanan</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>

            </section>

            {{-- TIMELINE --}}
            @if($status !== 'cancelled')

                <section class="tracking-card">

                    <div class="tracking-card-heading">
                        <div class="tracking-card-icon">
                            <i class="fas fa-route"></i>
                        </div>

                        <div>
                            <h3>Progress Pengiriman</h3>
                            <p>Perjalanan pesanan dari merchant hingga pelanggan.</p>
                        </div>
                    </div>

                    <div class="tracking-timeline">

                        @foreach($steps as $index => $step)

                            @php
                                $done = $current['step'] > $index;
                                $isCurrent = $current['step'] === $index;
                            @endphp

                            <div class="tracking-step {{ $done ? 'done' : '' }} {{ $isCurrent ? 'current' : '' }}">

                                <div class="tracking-step-marker">
                                    <i class="fas {{ $done ? 'fa-check' : $step['icon'] }}"></i>
                                </div>

                                <div class="tracking-step-info">
                                    <strong>{{ $step['title'] }}</strong>
                                    <span>{{ $step['description'] }}</span>
                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            @else

                <section class="tracking-card">
                    <div class="cancelled-message">
                        <i class="fas fa-exclamation-circle"></i>
                        Pesanan ini telah dibatalkan sehingga proses pengiriman tidak dilanjutkan.
                    </div>
                </section>

            @endif

            {{-- INFORMASI DRIVER --}}
            <section class="tracking-card">

                <div class="tracking-card-heading">
                    <div class="tracking-card-icon">
                        <i class="fas fa-motorcycle"></i>
                    </div>

                    <div>
                        <h3>Informasi Driver</h3>
                        <p>Informasi pengemudi yang mengantarkan pesananmu.</p>
                    </div>
                </div>

                @if($driver)

                    <div class="driver-profile">

                        <div class="driver-avatar">
                            @if($driver->photo ?? $driver->profile_photo ?? null)
                                <img
                                    src="{{ asset('storage/' . ($driver->photo ?? $driver->profile_photo)) }}"
                                    alt="Foto Driver"
                                >
                            @else
                                <i class="fas fa-user"></i>
                            @endif
                        </div>

                        <div class="driver-info">
                            <strong>
                                {{ $driver->name ?? $driver->user->name ?? 'Driver MEALORA' }}
                            </strong>

                            <span>
                                {{ $driver->vehicle_type ?? 'Driver Pengantaran' }}

                                @if($driver->vehicle_number ?? null)
                                    · {{ $driver->vehicle_number }}
                                @endif
                            </span>
                        </div>

                        @if($driver->phone ?? $driver->user->phone ?? null)
                            @php
                                $driverPhone = $driver->phone ?? $driver->user->phone;
                                $waPhone = preg_replace('/[^0-9]/', '', $driverPhone);

                                if (str_starts_with($waPhone, '0')) {
                                    $waPhone = '62' . substr($waPhone, 1);
                                }
                            @endphp

                            <div class="driver-contact">
                                <a href="https://wa.me/{{ $waPhone }}"
                                   target="_blank"
                                   rel="noopener"
                                   aria-label="Hubungi driver melalui WhatsApp">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            </div>
                        @endif

                    </div>

                @else

                    <div class="driver-unavailable">
                        <i class="fas fa-info-circle"></i>

                        <span>
                            @if(in_array($status, ['pending', 'confirmed', 'preparing', 'ready']))
                                Driver belum ditugaskan untuk pesanan ini. Informasi driver akan muncul setelah proses penugasan dilakukan.
                            @elseif(in_array($status, ['delivered', 'completed']))
                                Informasi driver belum tersedia pada pesanan ini.
                            @else
                                Informasi driver belum tersedia. Silakan periksa kembali setelah data pengantaran diperbarui.
                            @endif
                        </span>
                    </div>

                @endif

            </section>

            {{-- ALAMAT TUJUAN --}}
            <section class="tracking-card">

                <div class="tracking-card-heading">
                    <div class="tracking-card-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>

                    <div>
                        <h3>Alamat Pengantaran</h3>
                        <p>Lokasi tujuan pesananmu.</p>
                    </div>
                </div>

                <div class="delivery-information">
                    <i class="fas fa-user"></i>

                    <div>
                        <strong>{{ $order->recipient_name }}</strong>
                        <span>{{ $order->recipient_phone }}</span>
                    </div>
                </div>

                <div class="delivery-information">
                    <i class="fas fa-map-marked-alt"></i>

                    <div>
                        <strong>Alamat Tujuan</strong>
                        <span>{{ $order->shipping_address }}</span>
                    </div>
                </div>

                @if($merchant)

                    <div class="delivery-information">
                        <i class="fas fa-store"></i>

                        <div>
                            <strong>Merchant</strong>
                            <span>
                                {{ $merchant->store_name ?? $merchant->name ?? 'Merchant MEALORA' }}
                            </span>
                        </div>
                    </div>

                @endif

            </section>

        </div>

        {{-- RINGKASAN --}}
        <aside class="tracking-summary">

            <h3>Ringkasan Pesanan</h3>

            <div class="summary-row">
                <span>Nomor Pesanan</span>
                <strong>{{ $order->order_number }}</strong>
            </div>

            <div class="summary-row">
                <span>Tanggal Pesanan</span>
                <strong>
                    {{ $order->created_at ? $order->created_at->format('d/m/Y') : '-' }}
                </strong>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-row">
                <span>Subtotal Produk</span>
                <strong>{{ $formatRupiah($order->subtotal) }}</strong>
            </div>

            <div class="summary-row">
                <span>Ongkos Kirim</span>
                <strong>{{ $formatRupiah($order->shipping_fee) }}</strong>
            </div>

            <div class="summary-row">
                <span>Diskon</span>
                <strong style="color:#169653;">
                    -{{ $formatRupiah($order->discount_amount) }}
                </strong>
            </div>

            <div class="summary-divider"></div>

            <div class="summary-total">
                <span>Total Pembayaran</span>
                <strong>{{ $formatRupiah($order->total_amount) }}</strong>
            </div>

            <a href="{{ url('/my-orders/' . $order->id) }}"
               class="tracking-button primary">
                <i class="fas fa-receipt"></i>
                Detail Pesanan
            </a>

            <a href="{{ url('/my-orders') }}" class="tracking-button">
                <i class="fas fa-list"></i>
                Riwayat Pesanan
            </a>

        </aside>

    </div>

</div>

@endsection
