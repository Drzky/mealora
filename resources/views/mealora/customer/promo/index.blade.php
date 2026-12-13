@extends('mealora.customer.layouts.app')

@section('title', 'Promo & Voucher')

@section('content')
@php
    $formatRupiah = fn ($amount) => 'Rp' . number_format((float) $amount, 0, ',', '.');
@endphp

<style>
.promo-page{max-width:1200px;margin:0 auto;padding-bottom:45px;color:#202B45}
.promo-header{display:flex;justify-content:space-between;align-items:center;gap:16px;margin-bottom:22px}
.promo-heading h1{font-family:'Poppins',sans-serif;font-size:25px;font-weight:900;margin:0 0 5px}
.promo-heading p{font-size:13px;color:#8490A5;margin:0}
.promo-search{display:flex;align-items:center;gap:9px;background:#fff;border:1px solid #E8ECF3;border-radius:10px;padding:0 13px;height:43px;width:290px}
.promo-search input{border:0;outline:0;width:100%;font-size:12px}
.promo-hero{display:flex;align-items:center;justify-content:space-between;gap:20px;position:relative;overflow:hidden;background:linear-gradient(115deg,#173EA9,#2455D6 65%,#6388EB);border-radius:20px;padding:30px 36px;color:#fff;margin-bottom:25px}
.promo-hero h2{font-size:29px;line-height:1.2;margin:10px 0}
.promo-hero p{max-width:560px;font-size:13px;line-height:1.7;color:#E6EDFF;margin:0}
.promo-hero-art{font-size:88px;opacity:.9;padding:0 25px}
.promo-filter{display:flex;gap:9px;flex-wrap:wrap;margin:22px 0}
.promo-filter a{padding:9px 15px;border:1px solid #E5EAF3;border-radius:30px;text-decoration:none;color:#65718A;background:#fff;font-size:12px;font-weight:700}
.promo-filter a.active{background:#2455D6;border-color:#2455D6;color:#fff}
.promo-section-heading{display:flex;justify-content:space-between;align-items:center;margin:25px 0 15px}
.promo-section-heading h2{font-size:18px;font-weight:800;margin:0}
.promo-section-heading span{font-size:12px;color:#8490A5}
.promo-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.promo-ticket{display:flex;min-height:175px;background:#fff;border:1px solid #E9EDF5;border-radius:15px;overflow:hidden;box-shadow:0 5px 20px rgba(28,45,85,.035)}
.promo-ticket-left{width:125px;flex-shrink:0;background:#2455D6;color:#fff;display:flex;flex-direction:column;justify-content:center;align-items:center;gap:8px;padding:12px}
.promo-ticket-left.orange{background:#E78A38}.promo-ticket-left.green{background:#1FAE80}.promo-ticket-left.purple{background:#7950C9}
.promo-ticket-left i{font-size:23px}.promo-ticket-left strong{font-size:21px;font-weight:900;text-align:center}.promo-ticket-left span{font-size:10px;font-weight:800;letter-spacing:1px}
.promo-ticket-right{padding:17px;min-width:0;flex:1}
.promo-ticket-right h3{font-size:15px;font-weight:800;margin:0 0 6px}
.promo-ticket-right p{font-size:11px;line-height:1.6;color:#8490A5;margin:0 0 9px}
.promo-code-row{display:flex;align-items:center;gap:9px;margin:10px 0}
.promo-code{font-size:12px;font-weight:900;letter-spacing:1px;color:#2455D6;background:#EEF3FF;border:1px dashed #A9BDF4;padding:7px 10px;border-radius:7px}
.promo-use{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:8px;background:#2455D6;color:#fff;text-decoration:none;font-size:11px;font-weight:800}
.promo-validity{font-size:10px;color:#8490A5;line-height:1.7}
.promo-empty{grid-column:1/-1;text-align:center;padding:45px 20px;background:#fff;border:1px solid #EDF0F6;border-radius:15px;color:#8490A5}
.promo-empty i{font-size:35px;color:#2455D6;margin-bottom:12px}
.promo-info{margin-top:25px;padding:15px;border-radius:12px;background:#F3F7FF;color:#64728D;font-size:12px;line-height:1.7}
@media(max-width:800px){.promo-grid{grid-template-columns:1fr}.promo-hero-art{font-size:65px}}
@media(max-width:600px){.promo-header{align-items:flex-start;flex-direction:column}.promo-search{width:100%;box-sizing:border-box}.promo-hero{padding:23px 20px}.promo-hero h2{font-size:22px}.promo-hero-art{display:none}.promo-ticket-left{width:105px}.promo-ticket-left strong{font-size:17px}}
</style>

<div class="promo-page">
    <div class="promo-header">
        <div class="promo-heading">
            <h1>Promo & Voucher 🎁</h1>
            <p>Nikmati berbagai penawaran menarik dari MEALORA.</p>
        </div>
        <form action="{{ route('customer.promo.index') }}" method="GET" class="promo-search">
            <i class="fas fa-search" style="color:#8490A5"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode promo...">
        </form>
    </div>

    <section class="promo-hero">
        <div>
            <div style="font-size:10px;font-weight:900;letter-spacing:1.5px;color:#DCE6FF">
                <i class="fas fa-gift"></i> PENAWARAN SPESIAL MEALORA
            </div>
            <h2>Lebih Hemat,<br>Lebih Banyak Nikmat!</h2>
            <p>Temukan voucher menarik dan gunakan kode promo saat berbelanja untuk mendapatkan potongan harga.</p>
        </div>
        <div class="promo-hero-art"><i class="fas fa-ticket-alt"></i></div>
    </section>

    <div class="promo-filter">
        <a href="{{ route('customer.promo.index') }}" class="{{ !request('type') ? 'active' : '' }}">Semua Promo</a>
        <a href="{{ route('customer.promo.index', ['type'=>'percentage']) }}" class="{{ request('type')==='percentage' ? 'active' : '' }}">Diskon Persen</a>
        <a href="{{ route('customer.promo.index', ['type'=>'fixed']) }}" class="{{ request('type')==='fixed' ? 'active' : '' }}">Potongan Harga</a>
        <a href="{{ route('customer.promo.index', ['type'=>'shipping']) }}" class="{{ request('type')==='shipping' ? 'active' : '' }}">Gratis Ongkir</a>
    </div>

    <section>
        <div class="promo-section-heading">
            <h2>Voucher Tersedia</h2>
            <span>{{ $promos->count() }} voucher aktif</span>
        </div>

        <div class="promo-grid">
            @forelse($promos as $index => $promo)
                @php
                    $type = $promo->type;
                    $valueLabel = $type === 'percentage'
                        ? rtrim(rtrim(number_format((float)$promo->value, 2, ',', '.'), '0'), ',') . '%'
                        : ($type === 'fixed' ? $formatRupiah($promo->value) : 'ONGKIR');
                    $colors = ['', 'orange', 'green', 'purple'];
                    $icons = ['percentage'=>'fa-percent', 'fixed'=>'fa-wallet', 'shipping'=>'fa-truck'];
                @endphp
                <article class="promo-ticket">
                    <div class="promo-ticket-left {{ $colors[$index % count($colors)] }}">
                        <i class="fas {{ $icons[$type] ?? 'fa-ticket-alt' }}"></i>
                        <strong>{{ $valueLabel }}</strong>
                        <span>{{ $type === 'shipping' ? 'ONGKIR' : 'HEMAT' }}</span>
                    </div>
                    <div class="promo-ticket-right">
                        <h3>{{ $promo->name }}</h3>
                        <p>{{ $promo->description ?: 'Nikmati penawaran spesial dari MEALORA.' }}</p>
                        @if($promo->maximum_discount)
                            <p>Maksimal diskon {{ $formatRupiah($promo->maximum_discount) }}</p>
                        @endif
                        <div class="promo-code-row">
                            <span class="promo-code">{{ $promo->code }}</span>
                            <form method="POST" action="{{ route('customer.cart.apply-voucher') }}" style="margin:0;">
                                @csrf
                                <input type="hidden" name="code" value="{{ $promo->code }}">
                                <button class="promo-use" type="submit" style="border:0;cursor:pointer;">Gunakan</button>
                            </form>
                        </div>
                        <div class="promo-validity">
                            Minimum belanja {{ $formatRupiah($promo->minimum_purchase) }}
                            @if($promo->end_date)
                                <br>Berlaku sampai {{ $promo->end_date->format('d M Y') }}
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="promo-empty">
                    <i class="fas fa-ticket-alt"></i>
                    <h3>Belum Ada Promo Tersedia</h3>
                    <p>Voucher aktif akan ditampilkan di halaman ini.</p>
                </div>
            @endforelse
        </div>
    </section>

    <div class="promo-info">
        <strong><i class="fas fa-info-circle"></i> Cara menggunakan voucher</strong><br>
        Salin kode voucher, buka keranjang, masukkan kode pada kolom voucher, lalu tekan Pakai. Diskon akan dihitung kembali oleh server saat checkout.
        <br><strong>Catatan:</strong> Voucher gratis ongkir belum aktif digunakan sampai biaya pengiriman MEALORA dikonfigurasi.
    </div>
</div>
@endsection
