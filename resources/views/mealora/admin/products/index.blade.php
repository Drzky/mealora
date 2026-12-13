
@extends('mealora.admin.layouts.app')

@section('title', 'Manajemen Produk')
@section('page-title', 'Manajemen Produk')

@section('content')

<div class="mealora-products">

<style>
/* MEALORA Product Management — Sky Pop 3D */
.mealora-products{
  --p-ink:#244a78;--p-muted:#879db8;--p-blue:#347fe5;--p-cyan:#67c9e5;--p-lav:#aaa0ed;
  position:relative;isolation:isolate;color:var(--p-ink);padding:2px 0 20px
}
.mealora-products *{box-sizing:border-box}
.mealora-products .product-hero{
  position:relative;isolation:isolate;overflow:hidden;padding:32px 34px;border-radius:27px;color:#fff;
  background:linear-gradient(118deg,#244f98 0%,#347fd0 50%,#66c5e3 82%,#a09be9 120%);
  box-shadow:0 18px 40px rgba(49,111,181,.21),inset 0 1px 0 rgba(255,255,255,.3);margin-bottom:24px
}
.mealora-products .product-hero:before{
  content:"";position:absolute;z-index:-1;width:260px;height:260px;right:8%;top:-155px;border-radius:50%;
  border:1px solid rgba(255,255,255,.25);background:linear-gradient(145deg,rgba(255,255,255,.22),rgba(255,255,255,.025));
  box-shadow:inset -12px -16px 28px rgba(255,255,255,.08),0 18px 34px rgba(24,65,130,.12);animation:mpFloat 8s ease-in-out infinite
}
.mealora-products .product-hero:after{
  content:"";position:absolute;z-index:-1;width:130px;height:130px;right:31%;bottom:-90px;border-radius:50%;
  background:radial-gradient(circle at 30% 25%,rgba(255,255,255,.43),rgba(255,255,255,.025) 70%);
  border:1px solid rgba(255,255,255,.18);animation:mpFloat 6s ease-in-out -2s infinite
}
.mealora-products .product-hero h1{font-size:clamp(22px,2.5vw,27px);font-weight:900;letter-spacing:-.5px;margin:0 0 9px}
.mealora-products .product-hero p{font-size:11px;color:#e4f3ff;line-height:1.85;max-width:550px;margin:0}
.mealora-products .product-orb{position:absolute;border:1px solid rgba(255,255,255,.22);border-radius:27px;pointer-events:none;background:rgba(255,255,255,.10);box-shadow:inset 2px 2px 8px rgba(255,255,255,.14),0 12px 24px rgba(20,65,130,.12);animation:mpTilt 7s ease-in-out infinite}
.mealora-products .product-orb.one{width:66px;height:66px;right:17%;top:35px;transform:rotate(18deg)}
.mealora-products .product-orb.two{width:42px;height:42px;right:8%;bottom:24px;border-radius:14px;animation-delay:-3s}
.mealora-products .product-stat{
  position:relative;isolation:isolate;overflow:hidden;display:flex;justify-content:space-between;align-items:center;gap:12px;
  min-width:0;padding:19px;border:1px solid rgba(255,255,255,.9);border-radius:20px;
  background:linear-gradient(145deg,#fff,#f5f9ff 75%,#f7f5ff);
  box-shadow:0 11px 25px rgba(48,94,150,.08),inset 0 1px 0 #fff;transition:transform .28s,box-shadow .28s
}
.mealora-products .product-stat:after{content:"";position:absolute;z-index:-1;width:105px;height:105px;right:-35px;top:-45px;border-radius:50%;background:rgba(255,255,255,.48)}
.mealora-products .product-stat:hover{transform:translateY(-5px) rotateX(2deg);box-shadow:0 17px 31px rgba(48,94,150,.14),inset 0 1px 0 #fff}
.mealora-products .product-stat-label{font-size:9px;font-weight:900;letter-spacing:.35px;color:#8198b5}
.mealora-products .product-stat-number{font-size:27px;font-weight:900;color:#28517f;margin-top:8px;letter-spacing:-.4px}
.mealora-products .product-stat-icon{
  width:45px;height:45px;flex-shrink:0;display:grid;place-items:center;border-radius:15px;
  background:linear-gradient(145deg,#f3f8ff,#dcecff 70%,#e9e6ff);color:#347fe5;font-size:17px;
  box-shadow:5px 6px 13px rgba(45,93,150,.10),inset 1px 1px 0 #fff;transition:transform .28s
}
.mealora-products .product-stat:hover .product-stat-icon{transform:translateY(-3px) rotate(-8deg)}
.mealora-products .product-filter{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:11px;margin-bottom:17px}
.mealora-products .product-filter .form-control{
  min-width:0;min-height:42px;padding:10px 12px;border:1px solid #e2ebf7;border-radius:12px;
  color:#456587;background:linear-gradient(145deg,#fff,#f7faff);font-size:10px;
  box-shadow:inset 0 1px 3px rgba(52,93,143,.035);transition:border-color .2s,box-shadow .2s
}
.mealora-products .product-filter .form-control:focus{outline:none;border-color:#8bbcf0;box-shadow:0 0 0 3px rgba(76,148,224,.12),0 5px 14px rgba(76,148,224,.07)}
.mealora-products .product-filter-actions{display:flex;gap:9px;flex-wrap:wrap;margin-bottom:20px}
.mealora-products .product-filter-actions .btn,.mealora-products .product-toolbar .btn{
  border-radius:12px;font-size:9px;font-weight:850;transition:transform .22s,box-shadow .22s
}
.mealora-products .product-filter-actions .btn-primary,.mealora-products .product-toolbar .btn-primary{
  border:0;background:linear-gradient(105deg,#347fe5,#4ca9e5 65%,#75c8df);
  box-shadow:0 8px 17px rgba(55,131,213,.2),inset 0 1px 0 rgba(255,255,255,.3)
}
.mealora-products .product-filter-actions .btn:hover,.mealora-products .product-toolbar .btn:hover{transform:translateY(-2px);box-shadow:0 11px 20px rgba(55,131,213,.18)}
.mealora-products .product-image{
  width:51px;height:51px;border-radius:15px;flex-shrink:0;overflow:hidden;display:grid;place-items:center;
  background:linear-gradient(145deg,#f2f8ff,#dcecff 70%,#e9e6ff);color:#347fe5;font-size:18px;
  box-shadow:4px 5px 12px rgba(48,99,157,.10),inset 1px 1px 0 #fff
}
.mealora-products .product-image img{width:100%;height:100%;object-fit:cover;transition:transform .35s}
.mealora-products tr:hover .product-image img{transform:scale(1.07)}
.mealora-products .product-name{color:#294f7d;font-size:10px;font-weight:850}
.mealora-products .product-sub{color:#94a7bf;font-size:9px;margin-top:4px}
.mealora-products .product-price{color:#347fe5;font-size:11px;font-weight:900}
.mealora-products .product-stock{font-size:10px;font-weight:850;white-space:nowrap}
.mealora-products .stock-good{color:#239b78}.mealora-products .stock-low{color:#c58b36}.mealora-products .stock-empty{color:#d65f78}
.mealora-products .product-actions{display:flex;gap:6px;align-items:center}
.mealora-products .product-actions .btn{
  width:34px;height:34px;padding:0;border-radius:11px;display:inline-grid;place-items:center;
  box-shadow:0 5px 11px rgba(48,94,150,.09);transition:transform .2s,box-shadow .2s
}
.mealora-products .product-actions .btn:hover{transform:translateY(-2px) rotate(-4deg);box-shadow:0 8px 15px rgba(48,94,150,.15)}
.mealora-products .product-empty{padding:46px 15px;text-align:center;color:#8b9db5}
.mealora-products .product-empty i{font-size:39px;color:#a7c9ef;margin-bottom:13px;filter:drop-shadow(3px 5px 4px rgba(75,132,190,.16))}
.mealora-products .product-toolbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:17px}
.mealora-products .product-eco{display:inline-flex;align-items:center;gap:5px;padding:6px 9px;border-radius:20px;background:linear-gradient(110deg,#e5f8f0,#e8f8f6);color:#219878;font-size:8px;font-weight:850;box-shadow:inset 0 1px 0 #fff}
.mealora-products .product-toolbar-info{font-size:10px;color:#8b9fba}
.mealora-products .panel{
  padding:22px;border:1px solid #e4edf8;border-radius:22px;
  background:linear-gradient(145deg,rgba(255,255,255,.99),rgba(248,251,255,.97));
  box-shadow:0 13px 29px rgba(48,94,150,.075),inset 0 1px 0 #fff
}
.mealora-products .panel-title{color:#294f7d;font-weight:900;font-size:14px}
.mealora-products .table-wrapper{overflow-x:auto;border-radius:14px}
.mealora-products .admin-table{width:100%;border-collapse:separate;border-spacing:0;min-width:820px}
.mealora-products .admin-table thead th{
  padding:13px 11px;text-align:left;white-space:nowrap;
  background:linear-gradient(100deg,#edf5ff,#eef4ff 65%,#f3f0ff);
  color:#8098b7;font-size:9px;font-weight:900;border:0
}
.mealora-products .admin-table thead th:first-child{border-radius:11px 0 0 11px}
.mealora-products .admin-table thead th:last-child{border-radius:0 11px 11px 0}
.mealora-products .admin-table tbody td{padding:14px 11px;border-bottom:1px solid #edf2f9;color:#58779c;font-size:10px;vertical-align:middle}
.mealora-products .admin-table tbody tr{transition:background .2s}
.mealora-products .admin-table tbody tr:hover{background:#f7fbff}
.mealora-products .admin-table tbody tr:last-child td{border-bottom:0}
.mealora-products .status{border-radius:20px;padding:5px 9px;font-size:8px;font-weight:850;white-space:nowrap}
.mealora-products .pagination{gap:5px;flex-wrap:wrap}
.mealora-products .page-link{border:1px solid #e4edf8;border-radius:9px!important;color:#52749c;font-size:10px;box-shadow:0 3px 8px rgba(48,94,150,.04)}
.mealora-products .page-item.active .page-link{background:linear-gradient(110deg,#347fe5,#64bce2);border-color:transparent;color:#fff}
@keyframes mpFloat{0%,100%{transform:translate3d(0,0,0) rotate(0)}50%{transform:translate3d(0,-15px,0) rotate(9deg)}}
@keyframes mpTilt{0%,100%{transform:translateY(0) rotate(18deg)}50%{transform:translateY(-9px) rotate(29deg)}}
@media(max-width:900px){.mealora-products .product-filter{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){
  .mealora-products .product-hero{padding:24px 22px}.mealora-products .product-hero h1{font-size:21px}
  .mealora-products .product-filter{grid-template-columns:1fr}.mealora-products .panel{padding:16px}
  .mealora-products .product-stat{padding:15px}.mealora-products .product-stat-number{font-size:23px}
}
@media(prefers-reduced-motion:reduce){
  .mealora-products *, .mealora-products *:before, .mealora-products *:after{
    animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important;scroll-behavior:auto!important
  }
}
</style>

@php
    $totalProductCount = $totalProducts ?? 0;
    $availableProductCount = $availableProducts ?? 0;
    $unavailableProductCount = $unavailableProducts ?? 0;
    $lowStockCount = $lowStockProducts ?? 0;
    $emptyStockCount = $outOfStockProducts ?? 0;
@endphp

<!-- HERO -->

<div class="product-hero">

    <div style="position:relative;z-index:2">

        <div style="font-size:9px;font-weight:800;letter-spacing:2px;color:#bce3ff;margin-bottom:12px">
            MEALORA PRODUCT MANAGEMENT
        </div>

        <h1>Product Control Center</h1>

        <p>
            Pusat pengelolaan katalog makanan MEALORA.
            Pantau produk dari seluruh merchant, kontrol ketersediaan,
            periksa stok, dan pastikan informasi produk selalu terkelola
            dengan baik.
        </p>

    </div>

    <div class="product-orb one"></div>
    <div class="product-orb two"></div>

</div>

<!-- STATISTIK -->

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:14px;margin-bottom:23px">

    <div class="product-stat">
        <div>
            <div class="product-stat-label">TOTAL PRODUK</div>
            <div class="product-stat-number">{{ number_format($totalProductCount) }}</div>
        </div>
        <div class="product-stat-icon">
            <i class="fa-solid fa-box-open"></i>
        </div>
    </div>

    <div class="product-stat">
        <div>
            <div class="product-stat-label">PRODUK TERSEDIA</div>
            <div class="product-stat-number">{{ number_format($availableProductCount) }}</div>
        </div>
        <div class="product-stat-icon" style="background:#e5f8f0;color:#20b486">
            <i class="fa-solid fa-circle-check"></i>
        </div>
    </div>

    <div class="product-stat">
        <div>
            <div class="product-stat-label">PRODUK NONAKTIF</div>
            <div class="product-stat-number">{{ number_format($unavailableProductCount) }}</div>
        </div>
        <div class="product-stat-icon" style="background:#fff0f2;color:#e76c83">
            <i class="fa-solid fa-eye-slash"></i>
        </div>
    </div>

    <div class="product-stat">
        <div>
            <div class="product-stat-label">STOK MENIPIS</div>
            <div class="product-stat-number">{{ number_format($lowStockCount) }}</div>
        </div>
        <div class="product-stat-icon" style="background:#fff4df;color:#d59a35">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
    </div>

    <div class="product-stat">
        <div>
            <div class="product-stat-label">STOK HABIS</div>
            <div class="product-stat-number">{{ number_format($emptyStockCount) }}</div>
        </div>
        <div class="product-stat-icon" style="background:#fff0f2;color:#e76c83">
            <i class="fa-solid fa-box"></i>
        </div>
    </div>

</div>

<!-- DAFTAR PRODUK -->

<div class="panel">

    <div class="product-toolbar">

        <div>
            <div class="panel-title" style="margin-bottom:5px">
                Katalog Seluruh Produk
            </div>

            <div class="product-toolbar-info">
                Produk dari semua merchant yang terdaftar di MEALORA.
            </div>
        </div>

        @if(\Illuminate\Support\Facades\Route::has('admin.products.create'))

            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i>
                Tambah Produk
            </a>

        @endif

    </div>

    <!-- FILTER -->

    <form action="{{ route('admin.products.index') }}" method="GET">

        <div class="product-filter">

            <input
                type="text"
                name="search"
                class="form-control"
                value="{{ request('search') }}"
                placeholder="Cari nama produk..."
            >

            <select name="category" class="form-control">

                <option value="">Semua Kategori</option>

                @foreach(($categories ?? collect()) as $category)

                    <option value="{{ $category }}"
                        @selected(request('category') == $category)>
                        {{ $category }}
                    </option>

                @endforeach

            </select>

            <select name="merchant_id" class="form-control">

                <option value="">Semua Merchant</option>

                @foreach(($merchants ?? collect()) as $merchant)

                    <option value="{{ $merchant->id }}"
                        @selected(request('merchant_id') == $merchant->id)>
                        {{ $merchant->store_name }}
                    </option>

                @endforeach

            </select>

            <select name="availability" class="form-control">

                <option value="">Semua Ketersediaan</option>
                <option value="1" @selected(request('availability') === '1')>
                    Tersedia
                </option>
                <option value="0" @selected(request('availability') === '0')>
                    Nonaktif
                </option>

            </select>

            <select name="stock_status" class="form-control">

                <option value="">Semua Kondisi Stok</option>
                <option value="available" @selected(request('stock_status') === 'available')>
                    Stok tersedia
                </option>
                <option value="low" @selected(request('stock_status') === 'low')>
                    Stok menipis
                </option>
                <option value="empty" @selected(request('stock_status') === 'empty')>
                    Stok habis
                </option>

            </select>

            <select name="eco_food" class="form-control">

                <option value="">Semua Jenis Produk</option>
                <option value="1" @selected(request('eco_food') === '1')>
                    Eco Food
                </option>
                <option value="0" @selected(request('eco_food') === '0')>
                    Produk reguler
                </option>

            </select>

            <select name="sort" class="form-control">

                <option value="latest" @selected(request('sort','latest') === 'latest')>
                    Terbaru
                </option>

                <option value="oldest" @selected(request('sort') === 'oldest')>
                    Terlama
                </option>

                <option value="price_low" @selected(request('sort') === 'price_low')>
                    Harga terendah
                </option>

                <option value="price_high" @selected(request('sort') === 'price_high')>
                    Harga tertinggi
                </option>

                <option value="stock_low" @selected(request('sort') === 'stock_low')>
                    Stok terendah
                </option>

                <option value="stock_high" @selected(request('sort') === 'stock_high')>
                    Stok tertinggi
                </option>

            </select>

            <input
                type="number"
                name="min_price"
                class="form-control"
                min="0"
                value="{{ request('min_price') }}"
                placeholder="Harga minimum"
            >

            <input
                type="number"
                name="max_price"
                class="form-control"
                min="0"
                value="{{ request('max_price') }}"
                placeholder="Harga maksimum"
            >

        </div>

        <div class="product-filter-actions">

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-filter"></i>
                Terapkan Filter
            </button>

            <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-rotate-left"></i>
                Reset Filter
            </a>

        </div>

    </form>

    <!-- TABEL -->

    <div class="product-toolbar">

        <div class="product-toolbar-info">
            Menampilkan {{ $products->firstItem() ?? 0 }}
            - {{ $products->lastItem() ?? 0 }}
            dari {{ $products->total() }} produk.
        </div>

    </div>

    <div class="table-wrapper">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Merchant</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Ketersediaan</th>
                    <th>Jenis</th>
                </tr>
            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>

                        <!-- PRODUK -->

                        <td>

                            <div style="display:flex;align-items:center;gap:10px">

                                <div class="product-image">

                                    @if($product->image)

                                        <img src="{{ asset('storage/'.$product->image) }}"
                                             alt="{{ $product->name }}">

                                    @else

                                        <i class="fa-solid fa-bowl-food"></i>

                                    @endif

                                </div>

                                <div>

                                    <div class="product-name">
                                        {{ $product->name }}
                                    </div>

                                    <div class="product-sub">
                                        ID Produk #{{ $product->id }}
                                    </div>

                                </div>

                            </div>

                        </td>

                        <!-- MERCHANT -->

                        <td>

                            <div class="product-name">
                                {{ $product->merchant->store_name ?? $product->merchant_name ?? 'Belum terhubung' }}
                            </div>

                            <div class="product-sub">
                                {{ $product->merchant->city ?? '-' }}
                            </div>

                        </td>

                        <!-- KATEGORI -->

                        <td>
                            <span class="status status-default">
                                {{ $product->category ?: 'Belum dikategorikan' }}
                            </span>
                        </td>

                        <!-- HARGA -->

                        <td>
                            <div class="product-price">
                                Rp {{ number_format((float)$product->price,0,',','.') }}
                            </div>
                        </td>

                        <!-- STOK -->

                        <td>

                            @if($product->stock <= 0)

                                <span class="product-stock stock-empty">
                                    <i class="fa-solid fa-circle-xmark"></i>
                                    Habis
                                </span>

                            @elseif($product->stock <= 5)

                                <span class="product-stock stock-low">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    {{ $product->stock }} tersisa
                                </span>

                            @else

                                <span class="product-stock stock-good">
                                    <i class="fa-solid fa-box"></i>
                                    {{ $product->stock }} tersedia
                                </span>

                            @endif

                        </td>

                        <!-- KETERSEDIAAN -->

                        <td>

                            @if($product->is_available && $product->stock > 0)

                                <span class="status status-active">
                                    Aktif
                                </span>

                            @elseif(!$product->is_available)

                                <span class="status status-default">
                                    Nonaktif
                                </span>

                            @else

                                <span class="status status-rejected">
                                    Stok Habis
                                </span>

                            @endif

                        </td>

                        <!-- ECO FOOD -->

                        <td>

                            @if($product->is_eco_food)

                                <span class="product-eco">
                                    <i class="fa-solid fa-leaf"></i>
                                    Eco Food
                                </span>

                            @else

                                <span class="status status-default">
                                    Reguler
                                </span>

                            @endif

                        </td>

                        <!-- AKSI -->

                        <td>

                            <div class="product-actions">

                                @if(\Illuminate\Support\Facades\Route::has('admin.products.show'))

                                    <a href="{{ route('admin.products.show',$product->id) }}"
                                       
                                       

                                       

                                    </a>

                                @endif

                                @if(\Illuminate\Support\Facades\Route::has('admin.products.edit'))

                                    <a href="{{ route('admin.products.edit',$product->id) }}"
                                       class="btn btn-primary"
                                       title="Edit produk">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>

                                @endif

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8">

                            <div class="product-empty">

                                <i class="fa-solid fa-box-open"></i>

                                <div style="font-weight:800;color:#52749c">
                                    Produk Belum Ditemukan
                                </div>

                                <p style="font-size:10px;margin-top:7px">
                                    Coba ubah kata kunci atau filter pencarian.
                                </p>

                            </div>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:20px">
        {{ $products->withQueryString()->links() }}
    </div>

</div>

</div>

@endsection
