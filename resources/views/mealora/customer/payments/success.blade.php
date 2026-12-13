
@extends('mealora.customer.layouts.app')

@section('title', 'Pembayaran Berhasil')

@section('content')

@php
    $payment = $payment ?? null;
    $order = $order ?? ($payment->order ?? null);

    $formatRupiah = fn ($amount) => 'Rp ' . number_format((float) $amount, 0, ',', '.');

    $paymentMethod = $payment->payment_method ?? 'Pembayaran MEALORA';

    $methodLabels = [
        'cash' => 'Cash on Delivery (COD)',
        'cod' => 'Cash on Delivery (COD)',
        'bank_transfer' => 'Transfer Bank',
        'e_wallet' => 'E-Wallet',
        'ewallet' => 'E-Wallet',
    ];

    $methodLabel = $methodLabels[strtolower($paymentMethod)]
        ?? ucfirst(str_replace('_', ' ', $paymentMethod));
@endphp

<style>
    .success-page {
        max-width: 950px;
        margin: 0 auto;
        padding: 20px 0 50px;
    }

    .success-card {
        background: #fff;
        border: 1px solid #EDF0F6;
        border-radius: 20px;
        padding: 38px;
        box-shadow: 0 8px 35px rgba(28, 45, 85, .05);
        text-align: center;
    }

    .success-animation {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: #E8F8EF;
        color: #169653;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 23px;
        font-size: 43px;
        box-shadow: 0 0 0 12px #F3FBF6;
    }

    .success-card h1 {
        font-family: 'Poppins', sans-serif;
        font-size: 27px;
        font-weight: 900;
        color: #202B45;
        margin-bottom: 9px;
    }

    .success-description {
        max-width: 500px;
        margin: 0 auto;
        color: #8490A5;
        font-size: 13px;
        line-height: 1.8;
    }

    .success-amount {
        margin: 27px auto;
        padding: 21px;
        max-width: 400px;
        background: #F5F8FF;
        border: 1px solid #E7EDFC;
        border-radius: 14px;
    }

    .success-amount span {
        display: block;
        color: #8490A5;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .success-amount strong {
        display: block;
        color: #2455D6;
        font-size: 29px;
        font-weight: 900;
    }

    .success-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #E8F8EF;
        color: #169653;
        padding: 8px 14px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        margin-top: 5px;
    }

    .success-divider {
        border-top: 1px dashed #E1E6F0;
        margin: 28px 0;
    }

    .transaction-details {
        text-align: left;
        max-width: 570px;
        margin: 0 auto;
    }

    .transaction-details h3 {
        color: #202B45;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 17px;
    }

    .transaction-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 12px;
    }

    .transaction-row span {
        color: #8490A5;
    }

    .transaction-row strong {
        color: #202B45;
        font-weight: 700;
        text-align: right;
        word-break: break-word;
    }

    .transaction-total {
        padding-top: 15px;
        border-top: 1px solid #F0F2F7;
        margin-top: 18px;
    }

    .transaction-total strong {
        color: #2455D6;
        font-size: 16px;
        font-weight: 900;
    }

    .success-notice {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        max-width: 570px;
        margin: 25px auto 0;
        padding: 14px;
        text-align: left;
        border-radius: 11px;
        background: #F3F7FF;
        color: #64728D;
        font-size: 11px;
        line-height: 1.7;
    }

    .success-notice i {
        color: #2455D6;
        margin-top: 2px;
    }

    .success-actions {
        display: flex;
        justify-content: center;
        gap: 11px;
        flex-wrap: wrap;
        margin-top: 28px;
    }

    .success-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 20px;
        border-radius: 10px;
        background: #2455D6;
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        transition: .2s;
    }

    .success-button:hover {
        background: #173EA9;
        color: #fff;
        transform: translateY(-2px);
    }

    .success-button.secondary {
        background: #EEF3FF;
        color: #2455D6;
    }

    .success-button.secondary:hover {
        background: #E0E9FF;
        color: #173EA9;
    }

    .success-footer {
        margin-top: 22px;
        text-align: center;
        color: #A0AABC;
        font-size: 11px;
    }

    .success-footer i {
        color: #FFB547;
        margin: 0 3px;
    }

    @media(max-width: 600px) {
        .success-page {
            padding-top: 5px;
        }

        .success-card {
            padding: 25px 17px;
        }

        .success-animation {
            width: 85px;
            height: 85px;
            font-size: 35px;
        }

        .success-card h1 {
            font-size: 22px;
        }

        .success-amount strong {
            font-size: 24px;
        }

        .success-actions {
            flex-direction: column;
        }

        .success-button {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>

<div class="success-page">

    <div class="success-card">

        <div class="success-animation">
            <i class="fas fa-check"></i>
        </div>

        <h1>Pembayaran Berhasil!</h1>

        <p class="success-description">
            Terima kasih telah berbelanja di MEALORA.
            Pembayaranmu telah berhasil dikonfirmasi dan pesanan akan diproses sesuai statusnya.
        </p>

        <div class="success-amount">
            <span>Total Pembayaran</span>

            <strong>
                {{ $formatRupiah($payment->amount ?? $order->total_amount ?? 0) }}
            </strong>

            <div>
                <span class="success-badge">
                    <i class="fas fa-check-circle"></i>
                    Pembayaran Terverifikasi
                </span>
            </div>
        </div>

        <div class="success-divider"></div>

        <div class="transaction-details">

            <h3>Rincian Transaksi</h3>

            <div class="transaction-row">
                <span>Nomor Pembayaran</span>
                <strong>{{ $payment->payment_number ?? '-' }}</strong>
            </div>

            <div class="transaction-row">
                <span>Nomor Pesanan</span>
                <strong>{{ $order->order_number ?? '-' }}</strong>
            </div>

            <div class="transaction-row">
                <span>Metode Pembayaran</span>
                <strong>{{ $methodLabel }}</strong>
            </div>

            <div class="transaction-row">
                <span>Tanggal Pembayaran</span>
                <strong>
                    {{ isset($payment->paid_at) && $payment->paid_at
                        ? $payment->paid_at->format('d M Y, H:i')
                        : ($payment->updated_at ?? now())->format('d M Y, H:i') }}
                </strong>
            </div>

            @if($payment && $payment->gateway_reference)
                <div class="transaction-row">
                    <span>Referensi Transaksi</span>
                    <strong>{{ $payment->gateway_reference }}</strong>
                </div>
            @endif

            <div class="transaction-row transaction-total">
                <span>Total Dibayar</span>
                <strong>
                    {{ $formatRupiah($payment->amount ?? $order->total_amount ?? 0) }}
                </strong>
            </div>

        </div>

        <div class="success-notice">
            <i class="fas fa-info-circle"></i>

            <span>
                Simpan informasi transaksi ini sebagai bukti pembayaran.
                Kamu dapat melihat perkembangan pesanan melalui halaman detail dan pelacakan pesanan.
            </span>
        </div>

        <div class="success-actions">

            @if($order)
                <a href="{{ url('/my-orders/' . $order->id) }}"
                   class="success-button">
                    <i class="fas fa-receipt"></i>
                    Lihat Detail Pesanan
                </a>

                <a href="{{ url('/my-orders/' . $order->id . '/tracking') }}"
                   class="success-button secondary">
                    <i class="fas fa-map-marker-alt"></i>
                    Lacak Pesanan
                </a>
            @endif

            <a href="{{ url('/products') }}"
               class="success-button secondary">
                <i class="fas fa-utensils"></i>
                Kembali Belanja
            </a>

        </div>

    </div>

    <div class="success-footer">
        Terima kasih telah memilih MEALORA
        <i class="fas fa-heart"></i>
        Selamat menikmati makananmu!
    </div>

</div>

@endsection
