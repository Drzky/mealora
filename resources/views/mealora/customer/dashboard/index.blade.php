@extends('mealora.customer.layouts.app')

@section('title', 'Dashboard | MEALORA')

@section('content')

@php
    $customerName = auth()->user()->name ?? 'Pelanggan';
    $firstName = explode(' ', trim($customerName))[0] ?? 'Pelanggan';

    // Kategori fallback jika controller belum mengirimkan data kategori.
    $categories = $categories ?? collect([
        ['name' => 'Nasi & Rice'],
        ['name' => 'Ayam'],
        ['name' => 'Mie'],
        ['name' => 'Seafood'],
        ['name' => 'Minuman'],
        ['name' => 'Snack'],
        ['name' => 'Dessert'],
        ['name' => 'Lainnya'],
    ]);

    $products = $products ?? collect();
    $merchants = $merchants ?? collect();
    $promos = $promos ?? collect();

    // Nama kategori dipetakan ke aset yang benar di public/images.
    $categoryImageMap = [
        'nasi & rice'       => 'makananberat.png',
        'nasi dan rice'     => 'makananberat.png',
        'makanan berat'     => 'makananberat.png',
        'ayam'              => 'makananberat.png',
        'mie'               => 'midanpasta.png',
        'mi'                => 'midanpasta.png',
        'mi & pasta'        => 'midanpasta.png',
        'mie & pasta'       => 'midanpasta.png',
        'seafood'           => 'makananberat.png',
        'minuman'           => 'minuman.png',
        'snack'             => 'fastfood.png',
        'cepat saji'        => 'fastfood.png',
        'fast food'         => 'fastfood.png',
        'makanan penutup'   => 'dessert.png',
        'dessert'           => 'dessert.png',
        'makanan sehat'     => 'healtyfood.png',
        'healthy food'      => 'healtyfood.png',
        'lainnya'           => 'healtyfood.png',
    ];
@endphp

<div class="customer-dashboard">

    {{-- HERO / RECOMMENDATION --}}
    <section class="customer-hero">
        <div class="hero-copy">
            <span class="hero-eyebrow">REKOMENDASI MEALORA UNTUK KAMU</span>
            <h1>Hai, {{ $firstName }}!<br>Mau makan apa hari ini?</h1>
            <p>Temukan makanan favoritmu, jelajahi pilihan kuliner, dan nikmati pengalaman pesan makanan yang praktis bersama MEALORA.</p>
            <a href="{{ url('/products') }}" class="hero-button">
                Pesan Sekarang <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        <div class="hero-image-wrap">
            <img src="{{ asset('images/mealora-hero-food.jpg') }}" alt="Pilihan makanan MEALORA">
        </div>
    </section>

    {{-- QUICK SEARCH --}}
    <section class="customer-search-section">
        <form action="{{ url('/products') }}" method="GET" class="customer-search-form">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari makanan, minuman, atau merchant favoritmu..." aria-label="Cari menu">
            <button type="submit">Cari Sekarang</button>
        </form>
    </section>

    {{-- CATEGORIES --}}
    <section class="customer-section" id="categories">
        <div class="section-heading-row">
            <div class="section-heading">
                <h2>Jelajahi Kategori</h2>
                <p>Temukan pilihan kuliner sesuai keinginanmu.</p>
            </div>
            <a href="{{ url('/products') }}" class="section-link">Semua Menu <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="customer-category-grid">
            @foreach($categories as $category)
                @php
                    $categoryName = is_array($category)
                        ? ($category['name'] ?? 'Kategori')
                        : ($category->name ?? 'Kategori');

                    $normalizedName = mb_strtolower(trim($categoryName));
                    $categoryImage = $categoryImageMap[$normalizedName] ?? 'makananberat.png';
                @endphp

                <a href="{{ url('/products?category=' . urlencode($categoryName)) }}" class="customer-category-card">
                    <div class="category-image">
                        <img src="{{ asset('images/' . $categoryImage) }}" alt="{{ $categoryName }}" loading="lazy">
                    </div>
                    <strong>{{ $categoryName }}</strong>
                </a>
            @endforeach
        </div>
    </section>

    {{-- FEATURED FEATURES --}}
    <section class="customer-section">
        <div class="section-heading">
            <h2>Fitur Unggulan MEALORA</h2>
            <p>Pengalaman kuliner yang lebih cerdas, hemat, dan menyenangkan.</p>
        </div>

        <div class="customer-feature-grid">
            <a href="{{ url('/menu-ai') }}" class="customer-feature-card feature-ai">
                <div class="feature-image"><img src="{{ asset('images/otak.png') }}" alt="Menu AI" loading="lazy"></div>
                <div class="feature-copy">
                    <span>SMART RECOMMENDATION</span>
                    <h3>Rekomendasi Menu AI</h3>
                    <p>Temukan rekomendasi menu sesuai suasana hati dan kebutuhanmu.</p>
                    <b>Coba sekarang <i class="fa-solid fa-arrow-right"></i></b>
                </div>
            </a>

            <a href="{{ url('/eco-food') }}" class="customer-feature-card feature-eco">
                <div class="feature-image"><img src="{{ asset('images/daun.png') }}" alt="Eco Food" loading="lazy"></div>
                <div class="feature-copy">
                    <span>SAVE FOOD, SAVE MONEY</span>
                    <h3>Eco Food</h3>
                    <p>Pangan surplus hemat budget yang masih layak konsumsi.</p>
                    <b>Jelajahi Eco Food <i class="fa-solid fa-arrow-right"></i></b>
                </div>
            </a>

            <a href="{{ url('/komunitas') }}" class="customer-feature-card feature-community">
                <div class="feature-image"><img src="{{ asset('images/komunitas.png') }}" alt="Komunitas" loading="lazy"></div>
                <div class="feature-copy">
                    <span>ORDER TOGETHER</span>
                    <h3>Komunitas</h3>
                    <p>Ikuti voting menu dan patungan pesanan bersama teman.</p>
                    <b>Gabung komunitas <i class="fa-solid fa-arrow-right"></i></b>
                </div>
            </a>
        </div>
    </section>

    {{-- FEATURED PROMO --}}
    <section class="customer-section">
        <div class="section-heading-row">
            <div class="section-heading">
                <h2>Promo Spesial untukmu</h2>
                <p>Nikmati berbagai penawaran menarik dari MEALORA.</p>
            </div>
            <a href="{{ url('/promo') }}" class="section-link">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        @if($promos->isNotEmpty())
            <div class="customer-promo-grid">
                @foreach($promos->take(3) as $promo)
                    @include('mealora.customer.components.promo-card', ['promo' => $promo])
                @endforeach
            </div>
        @else
            <div class="customer-promo-banner">
                <div class="promo-copy">
                    <span class="promo-eyebrow"><i class="fa-solid fa-gift"></i> MEALORA SPECIAL OFFER</span>
                    <h3>Makan Enak,<br><span>Lebih Hemat!</span></h3>
                    <p>Temukan menu favorit dan berbagai penawaran menarik untuk pengalaman makanmu.</p>
                    <a href="{{ url('/promo') }}" class="promo-button">Jelajahi Promo <i class="fa-solid fa-arrow-right"></i></a>
                </div>
                <img src="{{ asset('images/promo.png') }}" alt="Promo MEALORA" loading="lazy">
            </div>
        @endif
    </section>

    {{-- BOTTOM CTA --}}
    <section class="customer-bottom-cta">
        <div class="bottom-cta-icon"><i class="fa-solid fa-bowl-food"></i></div>
        <div class="bottom-cta-copy">
            <h3>Sudah menemukan makanan favoritmu?</h3>
            <p>Pesan sekarang dan nikmati kemudahan bersama MEALORA.</p>
        </div>
        <a href="{{ url('/products') }}">Pesan Sekarang <i class="fa-solid fa-arrow-right"></i></a>
    </section>

</div>
@endsection

@push('styles')
<style>
/* ==========================================================
   MEALORA — SKY POP 3D CUSTOMER DASHBOARD
   Visual-only refresh. Blade data, routes and actions intact.
========================================================== */
.customer-dashboard{
    --ink:#20365d;
    --muted:#7183a2;
    --blue:#397ee8;
    --blue-deep:#2455b8;
    --cyan:#73d9ee;
    --lavender:#b9a8f5;
    --peach:#ffd5b8;
    width:100%;
    max-width:1480px;
    margin:0 auto;
    padding:12px 0 42px;
    color:var(--ink);
    isolation:isolate;
}
.customer-dashboard *{box-sizing:border-box}
.customer-dashboard section{margin-bottom:30px}
.customer-dashboard a{-webkit-tap-highlight-color:transparent}
.customer-dashboard .section-heading h2{
    margin:0 0 6px;color:#294878;font-size:22px;line-height:1.25;
    font-weight:850;letter-spacing:-.55px
}
.customer-dashboard .section-heading p{
    margin:0;color:var(--muted);font-size:12px;line-height:1.6
}
.customer-dashboard .section-heading-row{
    display:flex;justify-content:space-between;align-items:flex-end;
    gap:14px;margin-bottom:16px
}
.customer-dashboard .section-heading-row .section-heading{margin:0}
.customer-dashboard .section-link{
    display:inline-flex;align-items:center;gap:8px;white-space:nowrap;
    color:#3975d4;font-size:11px;font-weight:850;text-decoration:none;
    transition:transform .25s ease,color .25s ease
}
.customer-dashboard .section-link:hover{color:#765bd2;transform:translateX(3px)}

/* HERO — soft blue, lilac and aqua with floating 3D bubbles */
.customer-dashboard .customer-hero{
    position:relative;min-height:290px;display:flex;align-items:center;
    overflow:hidden;padding:42px 48px;border:1px solid rgba(255,255,255,.8);
    border-radius:30px;
    background:
      radial-gradient(circle at 78% 18%,rgba(255,255,255,.62),transparent 19%),
      radial-gradient(circle at 9% 100%,rgba(116,220,239,.35),transparent 30%),
      linear-gradient(112deg,#dcecff 0%,#e6e8ff 48%,#d9f5f4 100%);
    box-shadow:0 18px 38px rgba(74,112,177,.13),inset 0 1px 0 rgba(255,255,255,.9);
}
.customer-dashboard .customer-hero:before,
.customer-dashboard .customer-hero:after{
    content:"";position:absolute;border-radius:50%;pointer-events:none;
    filter:blur(.2px)
}
.customer-dashboard .customer-hero:before{
    width:210px;height:210px;right:31%;top:-145px;
    background:linear-gradient(145deg,rgba(255,255,255,.8),rgba(141,181,255,.22));
    box-shadow:inset -12px -15px 28px rgba(89,130,205,.10),0 20px 40px rgba(83,125,193,.08);
    animation:mealoraFloat 7s ease-in-out infinite
}
.customer-dashboard .customer-hero:after{
    width:105px;height:105px;left:43%;bottom:-70px;
    background:linear-gradient(145deg,#fff9,#9be5ee66);
    animation:mealoraFloat 6s ease-in-out infinite reverse
}
.customer-dashboard .hero-copy{position:relative;z-index:2;width:59%;max-width:650px}
.customer-dashboard .hero-eyebrow{
    display:inline-flex;align-items:center;gap:8px;padding:8px 13px;
    border:1px solid rgba(255,255,255,.8);border-radius:30px;
    background:rgba(255,255,255,.55);backdrop-filter:blur(10px);
    color:#4775bd;font-size:9px;font-weight:900;letter-spacing:1.35px;
    box-shadow:0 5px 14px rgba(75,112,176,.08)
}
.customer-dashboard .hero-copy h1{
    margin:15px 0 9px;color:#244779;font-size:clamp(29px,3.1vw,42px);
    line-height:1.15;letter-spacing:-1.2px;font-weight:900
}
.customer-dashboard .hero-copy h1::first-line{color:#244779}
.customer-dashboard .hero-copy p{
    max-width:490px;margin:0;color:#5e7395;font-size:13px;line-height:1.75
}
.customer-dashboard .hero-button{
    display:inline-flex;align-items:center;gap:10px;margin-top:21px;
    padding:13px 21px;border:1px solid rgba(255,255,255,.55);border-radius:15px;
    color:#fff;background:linear-gradient(115deg,#397ee8,#5d91e9 55%,#8d83e8);
    box-shadow:0 8px 0 #2c60b9,0 15px 25px rgba(58,107,190,.24),inset 0 1px 0 #ffffff80;
    font-size:11px;font-weight:900;text-decoration:none;
    transition:transform .22s ease,box-shadow .22s ease
}
.customer-dashboard .hero-button:hover{
    transform:translateY(-4px);
    box-shadow:0 11px 0 #2c60b9,0 20px 28px rgba(58,107,190,.25),inset 0 1px 0 #ffffff80
}
.customer-dashboard .hero-button:active{transform:translateY(3px);box-shadow:0 3px 0 #2c60b9}
.customer-dashboard .hero-image-wrap{
    position:absolute;z-index:1;right:4%;top:50%;width:36%;height:91%;
    display:flex;align-items:center;justify-content:center;
    transform:translateY(-50%)
}
.customer-dashboard .hero-image-wrap:before{
    content:"";position:absolute;width:76%;aspect-ratio:1;border-radius:50%;
    background:linear-gradient(145deg,#ffffffbd,#a8dff0a8 55%,#c4b7f4a8);
    box-shadow:inset 8px 9px 20px #ffffffb5,inset -12px -15px 24px #799fd333,
      0 20px 35px #688cc22b;
    animation:mealoraFloat 5.5s ease-in-out infinite
}
.customer-dashboard .hero-image-wrap img{
    position:relative;width:100%;height:100%;object-fit:contain;
    filter:drop-shadow(0 17px 17px rgba(55,82,128,.2));
    animation:mealoraFoodFloat 5s ease-in-out infinite
}

/* SEARCH */
.customer-dashboard .customer-search-section{margin:0 auto 30px!important;padding:0 0 2px}
.customer-dashboard .customer-search-form{
    display:flex;align-items:center;gap:13px;max-width:880px;margin:0 auto;
    padding:9px 10px 9px 21px;border:1px solid #e1eaff;border-radius:24px;
    background:linear-gradient(110deg,#fff,#f5f8ff);
    box-shadow:0 10px 24px rgba(76,111,171,.09),inset 0 1px 0 #fff;
    transition:box-shadow .25s,border-color .25s
}
.customer-dashboard .customer-search-form:focus-within{
    border-color:#9fc3ff;box-shadow:0 0 0 4px #8db9f31c,0 12px 26px #557fba1c
}
.customer-dashboard .customer-search-form>i{color:#7396cb;font-size:16px}
.customer-dashboard .customer-search-form input{
    flex:1;min-width:0;border:0;outline:0;background:transparent;
    color:#29466f;font-size:12px
}
.customer-dashboard .customer-search-form input::placeholder{color:#9aaac2}
.customer-dashboard .customer-search-form button{
    border:0;border-radius:15px;padding:12px 22px;color:#fff;
    background:linear-gradient(115deg,#397ee8,#6e8fe8);
    box-shadow:0 4px 0 #2c61ba,0 8px 14px #4d80c52b;
    font-size:10px;font-weight:900;cursor:pointer;transition:.2s
}
.customer-dashboard .customer-search-form button:hover{transform:translateY(-2px);filter:saturate(1.08)}

/* CATEGORY — floating soft tiles */
.customer-dashboard .customer-category-grid{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px
}
.customer-dashboard .customer-category-card{
    position:relative;min-width:0;min-height:108px;display:grid;
    grid-template-columns:100px minmax(0,1fr);align-items:center;gap:16px;
    padding:13px 19px;border:1px solid #fff;border-radius:21px;
    background:linear-gradient(135deg,#f0f6ff,#f2efff 58%,#edfbfb);
    box-shadow:0 7px 17px rgba(63,99,157,.075),inset 0 1px 0 #fff;
    text-decoration:none;overflow:hidden;
    transition:transform .25s ease,box-shadow .25s ease,background .25s ease
}
.customer-dashboard .customer-category-card:after{
    content:"";position:absolute;width:90px;height:90px;right:-44px;top:-48px;
    border-radius:50%;background:linear-gradient(145deg,#fff9,#9bd9f333)
}
.customer-dashboard .customer-category-card:hover{
    transform:translateY(-5px) rotate(-.4deg);
    background:linear-gradient(135deg,#fff,#f0f4ff 55%,#e8fbfb);
    box-shadow:0 15px 25px rgba(63,99,157,.13),inset 0 1px 0 #fff
}
.customer-dashboard .category-image{
    width:100px;height:88px;flex-shrink:0;overflow:hidden;display:flex;
    align-items:center;justify-content:center;border-radius:17px;
    background:linear-gradient(145deg,#fff,#e4efff);
    box-shadow:inset 0 2px 5px #fff,0 5px 10px #6d92c31b
}
.customer-dashboard .category-image img{
    width:100%;height:100%;display:block;object-fit:contain;padding:4px;
    transition:transform .35s cubic-bezier(.2,.8,.2,1)
}
.customer-dashboard .customer-category-card:hover .category-image img{transform:scale(1.12) rotate(-4deg)}
.customer-dashboard .customer-category-card strong{
    position:relative;z-index:1;min-height:0;display:flex;align-items:center;
    justify-content:flex-start;text-align:left;color:#34547f;font-size:14px;
    line-height:1.35;font-weight:850
}

/* FEATURE CARDS */
.customer-dashboard .customer-feature-grid{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:15px
}
.customer-dashboard .customer-feature-card{
    position:relative;min-width:0;min-height:158px;display:flex;align-items:flex-start;
    gap:14px;padding:18px;border:1px solid #fff;border-radius:21px;
    background:linear-gradient(135deg,#f1f7ff,#f2f0ff 60%,#effafa);
    box-shadow:0 7px 17px rgba(63,99,157,.075),inset 0 1px 0 #fff;
    text-decoration:none;overflow:hidden;transition:transform .25s,box-shadow .25s
}
.customer-dashboard .customer-feature-card:after{
    content:"";position:absolute;width:120px;height:120px;right:-65px;bottom:-78px;
    border-radius:50%;background:#fff8
}
.customer-dashboard .customer-feature-card:hover{
    transform:translateY(-5px);box-shadow:0 15px 26px rgba(63,99,157,.13),inset 0 1px 0 #fff
}
.customer-dashboard .feature-image{
    position:relative;z-index:1;width:70px;height:70px;flex:0 0 70px;
    display:flex;align-items:center;justify-content:center;overflow:hidden;
    border:1px solid #fff;border-radius:18px;
    background:linear-gradient(145deg,#fff,#e3edff);
    box-shadow:0 7px 14px #6489bd20,inset 0 1px 0 #fff
}
.customer-dashboard .feature-image img{
    width:100%;height:100%;object-fit:contain;padding:5px;
    transition:transform .3s ease
}
.customer-dashboard .customer-feature-card:hover .feature-image img{transform:scale(1.1) rotate(-5deg)}
.customer-dashboard .feature-copy{position:relative;z-index:1;min-width:0}
.customer-dashboard .feature-copy>span{color:#4c83d5;font-size:8px;font-weight:900;letter-spacing:.9px}
.customer-dashboard .feature-copy h3{margin:5px 0;color:#34527e;font-size:14px;font-weight:900}
.customer-dashboard .feature-copy p{margin:0;color:#7183a0;font-size:11px;line-height:1.6}
.customer-dashboard .feature-copy b{display:inline-block;margin-top:9px;color:#4c83d5;font-size:10px}
.customer-dashboard .feature-eco .feature-copy>span{color:#399b83}
.customer-dashboard .feature-community .feature-copy>span{color:#a17bd8}

/* PROMO */
.customer-dashboard .customer-promo-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.customer-dashboard .customer-promo-banner{
    position:relative;min-height:205px;display:flex;align-items:center;overflow:hidden;
    padding:27px 30px;border:1px solid #ffffff80;border-radius:23px;
    background:
      radial-gradient(circle at 82% 18%,#ffffff6b,transparent 22%),
      linear-gradient(112deg,#dceaff 0%,#dcdfff 53%,#d8f4f1 100%);
    color:#294b7a;box-shadow:0 13px 27px rgba(73,108,167,.12)
}
.customer-dashboard .promo-copy{position:relative;z-index:2;max-width:58%}
.customer-dashboard .promo-eyebrow{color:#6688bd;font-size:9px;font-weight:900;letter-spacing:1.2px}
.customer-dashboard .promo-copy h3{margin:9px 0 6px;color:#294b7a;font-size:26px;line-height:1.15;font-weight:900}
.customer-dashboard .promo-copy h3 span{color:#6b76d6}
.customer-dashboard .promo-copy p{max-width:390px;margin:0;color:#667c9e;font-size:10px;line-height:1.65}
.customer-dashboard .promo-button{
    display:inline-flex;align-items:center;gap:8px;margin-top:15px;padding:11px 16px;
    border-radius:14px;color:#fff;background:linear-gradient(110deg,#397ee8,#8b82df);
    box-shadow:0 5px 0 #3768b8,0 10px 16px #4d80c52b;
    font-size:10px;font-weight:900;text-decoration:none;transition:.2s
}
.customer-dashboard .promo-button:hover{transform:translateY(-3px)}
.customer-dashboard .customer-promo-banner>img{
    position:absolute;right:4%;top:50%;transform:translateY(-50%);
    width:34%;height:88%;object-fit:contain;filter:drop-shadow(0 12px 13px #5274a52e);
    animation:mealoraFoodFloat 6s ease-in-out infinite
}

/* BOTTOM CTA */
.customer-dashboard .customer-bottom-cta{
    position:relative;display:flex;align-items:center;gap:16px;overflow:hidden;
    padding:22px 25px;border:1px solid #ffffff8c;border-radius:22px;
    background:linear-gradient(110deg,#dceaff,#e6e2ff 58%,#d9f5f1);
    box-shadow:0 12px 25px rgba(73,108,167,.11)
}
.customer-dashboard .bottom-cta-icon{
    width:50px;height:50px;flex:0 0 50px;display:grid;place-items:center;
    border:1px solid #fff;border-radius:17px;
    background:linear-gradient(145deg,#fff,#d9e9ff);color:#4c80d5;font-size:21px;
    box-shadow:0 7px 13px #6489bd24,inset 0 1px 0 #fff;
    animation:mealoraFloat 5s ease-in-out infinite
}
.customer-dashboard .bottom-cta-copy{flex:1;min-width:0}
.customer-dashboard .bottom-cta-copy h3{margin:0 0 4px;color:#34527e;font-size:15px;font-weight:900}
.customer-dashboard .bottom-cta-copy p{margin:0;color:#7183a0;font-size:11px}
.customer-dashboard .customer-bottom-cta>a{
    display:inline-flex;align-items:center;gap:8px;padding:12px 18px;
    border-radius:14px;background:linear-gradient(110deg,#397ee8,#817fe0);
    color:#fff;font-size:10px;font-weight:900;text-decoration:none;white-space:nowrap;
    box-shadow:0 5px 0 #3768b8,0 9px 15px #4d80c52b;transition:.2s
}
.customer-dashboard .customer-bottom-cta>a:hover{transform:translateY(-3px)}

/* gentle 3D motion */
@keyframes mealoraFloat{0%,100%{transform:translateY(0) rotate(0)}50%{transform:translateY(-10px) rotate(3deg)}}
@keyframes mealoraFoodFloat{0%,100%{transform:translateY(-2px) rotate(0)}50%{transform:translateY(-10px) rotate(2deg)}}

/* TABLET */
@media(max-width:1100px){
    .customer-dashboard .customer-category-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
    .customer-dashboard .customer-feature-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
/* MOBILE */
@media(max-width:700px){
    .customer-dashboard{padding:5px 0 25px}
    .customer-dashboard section{margin-bottom:23px}
    .customer-dashboard .customer-hero{min-height:190px;padding:22px 19px;border-radius:21px}
    .customer-dashboard .hero-copy{width:65%}
    .customer-dashboard .hero-eyebrow{font-size:7px;letter-spacing:.8px;padding:6px 9px}
    .customer-dashboard .hero-copy h1{font-size:20px;margin:10px 0 6px;letter-spacing:-.5px}
    .customer-dashboard .hero-copy p{font-size:9px;line-height:1.55}
    .customer-dashboard .hero-button{margin-top:12px;padding:9px 12px;border-radius:11px;font-size:8px;box-shadow:0 4px 0 #2c60b9,0 8px 12px #3a6bbe25}
    .customer-dashboard .hero-image-wrap{right:0;width:37%;height:86%}
    .customer-dashboard .customer-search-form{gap:8px;padding:6px 7px 6px 13px;border-radius:18px}
    .customer-dashboard .customer-search-form>i{font-size:13px}
    .customer-dashboard .customer-search-form input{font-size:9px}
    .customer-dashboard .customer-search-form button{padding:9px 11px;border-radius:11px;font-size:8px}
    .customer-dashboard .section-heading h2{font-size:17px}
    .customer-dashboard .section-heading p{font-size:9px}
    .customer-dashboard .section-link{font-size:8px}
    .customer-dashboard .section-heading-row{align-items:flex-start}
    .customer-dashboard .customer-category-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:9px}
    .customer-dashboard .customer-category-card{min-height:72px;grid-template-columns:49px minmax(0,1fr);gap:8px;padding:8px;border-radius:14px}
    .customer-dashboard .category-image{width:49px;height:49px;border-radius:11px}
    .customer-dashboard .customer-category-card strong{font-size:9px}
    .customer-dashboard .customer-promo-banner{min-height:155px;padding:17px;border-radius:17px}
    .customer-dashboard .promo-copy{max-width:65%}
    .customer-dashboard .promo-copy h3{font-size:18px}
    .customer-dashboard .promo-copy p{font-size:8px}
    .customer-dashboard .promo-eyebrow{font-size:7px}
    .customer-dashboard .promo-button{padding:8px 10px;font-size:8px;border-radius:10px}
    .customer-dashboard .customer-promo-banner>img{right:0;width:36%;height:82%}
    .customer-dashboard .customer-feature-grid{grid-template-columns:1fr;gap:9px}
    .customer-dashboard .customer-feature-card{min-height:102px;padding:11px;gap:11px;border-radius:15px}
    .customer-dashboard .feature-image{width:62px;height:62px;flex-basis:62px;border-radius:13px}
    .customer-dashboard .feature-copy h3{font-size:12px}
    .customer-dashboard .feature-copy p{font-size:9px}
    .customer-dashboard .customer-bottom-cta{flex-wrap:wrap;padding:14px;gap:10px;border-radius:16px}
    .customer-dashboard .bottom-cta-icon{width:42px;height:42px;flex-basis:42px}
    .customer-dashboard .bottom-cta-copy{flex:1 1 calc(100% - 55px)}
    .customer-dashboard .bottom-cta-copy h3{font-size:11px}
    .customer-dashboard .bottom-cta-copy p{font-size:9px}
    .customer-dashboard .customer-bottom-cta>a{width:100%;justify-content:center}
}
@media(max-width:380px){
    .customer-dashboard .hero-copy{width:68%}
    .customer-dashboard .hero-copy h1{font-size:17px}
    .customer-dashboard .hero-image-wrap{width:33%}
    .customer-dashboard .section-link{padding-top:3px}
    .customer-dashboard .customer-category-grid{gap:6px}
    .customer-dashboard .customer-category-card{padding:6px}
    .customer-dashboard .customer-category-card strong{font-size:8px}
}
/* Accessibility */
@media(prefers-reduced-motion:reduce){
    .customer-dashboard *,
    .customer-dashboard *:before,
    .customer-dashboard *:after{
        animation-duration:.01ms!important;animation-iteration-count:1!important;
        scroll-behavior:auto!important;transition-duration:.01ms!important
    }
}
</style>
@endpush
