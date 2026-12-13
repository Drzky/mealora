
@extends('mealora.customer.layouts.app')

@section('title', 'Menu AI')

@section('content')

@php
    $recommendations = $recommendations ?? collect();
    $products = $products ?? collect();
    $budgetOptions = [
        '15000' => 'Di bawah Rp15.000',
        '25000' => 'Di bawah Rp25.000',
        '50000' => 'Di bawah Rp50.000',
        '100000' => 'Di bawah Rp100.000',
        'unlimited' => 'Bebas budget',
    ];

    $menuTypes = [
        'diet' => ['label' => 'Lagi Diet', 'icon' => 'fa-weight-scale', 'description' => 'Pilihan lebih ringan untuk menemani pola makanmu.'],
        'healthy' => ['label' => 'Ingin Sehat', 'icon' => 'fa-heart-pulse', 'description' => 'Menu bernutrisi untuk pilihan sehari-hari.'],
        'breakfast' => ['label' => 'Sarapan', 'icon' => 'fa-sun', 'description' => 'Mulai hari dengan menu yang mengenyangkan.'],
        'adventure' => ['label' => 'Petualang', 'icon' => 'fa-compass', 'description' => 'Coba rasa dan menu yang lebih variatif.'],
        'large' => ['label' => 'Porsi Besar', 'icon' => 'fa-bowl-rice', 'description' => 'Rekomendasi untuk kamu yang ingin makan puas.'],
        'rice' => ['label' => 'Menu Nasi', 'icon' => 'fa-utensils', 'description' => 'Berbagai pilihan menu berbahan dasar nasi.'],
    ];

    $moods = [
        ['value' => 'happy', 'icon' => 'fa-face-smile', 'label' => 'Lagi Senang'],
        ['value' => 'tired', 'icon' => 'fa-face-meh', 'label' => 'Lagi Lelah'],
        ['value' => 'hungry', 'icon' => 'fa-utensils', 'label' => 'Lagi Lapar'],
        ['value' => 'sad', 'icon' => 'fa-face-sad-tear', 'label' => 'Butuh Mood Booster'],
        ['value' => 'relax', 'icon' => 'fa-mug-hot', 'label' => 'Santai'],
    ];
@endphp

<style>
.menu-ai-page {
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 45px;
}

.ai-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(120deg, #102F82 0%, #2455D6 60%, #6388EB 100%);
    border-radius: 22px;
    padding: 38px 40px;
    color: #fff;
    margin-bottom: 25px;
}

.ai-hero::before,
.ai-hero::after {
    content: "";
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.07);
}

.ai-hero::before {
    width: 260px;
    height: 260px;
    right: 5%;
    top: -120px;
}

.ai-hero::after {
    width: 180px;
    height: 180px;
    right: 24%;
    bottom: -125px;
}

.ai-hero-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
}

.ai-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,.15);
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 20px;
    padding: 7px 12px;
    font-size: 10px;
    font-weight: 800;
    margin-bottom: 15px;
}

.ai-hero h1 {
    font-family: 'Poppins', sans-serif;
    font-size: 31px;
    font-weight: 900;
    line-height: 1.3;
    margin: 0 0 12px;
}

.ai-hero p {
    color: rgba(255,255,255,.82);
    font-size: 13px;
    line-height: 1.8;
    max-width: 540px;
    margin: 0;
}

.ai-hero-decoration {
    position: absolute;
    right: 55px;
    bottom: 20px;
    z-index: 1;
    font-size: 125px;
    opacity: .19;
    transform: rotate(-12deg);
}

.ai-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 330px;
    gap: 22px;
    align-items: start;
}

.ai-card {
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 17px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 5px 22px rgba(28,45,85,.035);
}

.ai-section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.ai-section-heading h3 {
    color: #202B45;
    font-size: 15px;
    font-weight: 800;
    margin: 0 0 5px;
}

.ai-section-heading p {
    color: #8490A5;
    font-size: 11px;
    margin: 0;
}

.ai-step {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 29px;
    height: 29px;
    border-radius: 9px;
    background: #EEF3FF;
    color: #2455D6;
    font-size: 12px;
    font-weight: 900;
    flex-shrink: 0;
}

.ai-mood-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 10px;
}

.ai-mood-option {
    position: relative;
}

.ai-mood-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.ai-mood-option label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    min-height: 100px;
    border: 1px solid #E9EDF5;
    border-radius: 12px;
    cursor: pointer;
    transition: .2s;
    padding: 10px 5px;
    text-align: center;
}

.ai-mood-option label i {
    font-size: 23px;
    color: #8490A5;
}

.ai-mood-option label span {
    color: #64728D;
    font-size: 10px;
    font-weight: 700;
}

.ai-mood-option input:checked + label {
    background: #EEF3FF;
    border-color: #2455D6;
    box-shadow: 0 0 0 2px rgba(36,85,214,.07);
}

.ai-mood-option input:checked + label i,
.ai-mood-option input:checked + label span {
    color: #2455D6;
}

.ai-field {
    margin-bottom: 20px;
}

.ai-field:last-child {
    margin-bottom: 0;
}

.ai-field label {
    display: block;
    color: #46516A;
    font-size: 12px;
    font-weight: 800;
    margin-bottom: 9px;
}

.ai-select,
.ai-textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #E4E9F2;
    border-radius: 10px;
    padding: 12px 13px;
    font-family: inherit;
    font-size: 12px;
    color: #26334F;
    outline: none;
    background: #fff;
}

.ai-select:focus,
.ai-textarea:focus {
    border-color: #2455D6;
    box-shadow: 0 0 0 3px rgba(36,85,214,.08);
}

.ai-textarea {
    resize: vertical;
    min-height: 85px;
}

.ai-category-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.ai-category-option input {
    display: none;
}

.ai-category-option span {
    display: inline-flex;
    padding: 9px 13px;
    background: #F5F7FB;
    color: #64728D;
    border: 1px solid transparent;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s;
}

.ai-category-option input:checked + span {
    background: #EEF3FF;
    border-color: #2455D6;
    color: #2455D6;
}

.ai-checkbox-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 13px;
    border-radius: 10px;
    background: #F7F9FD;
}

.ai-checkbox-row input {
    width: 16px;
    height: 16px;
    accent-color: #2455D6;
    margin-top: 2px;
}

.ai-checkbox-row strong {
    display: block;
    color: #26334F;
    font-size: 11px;
    margin-bottom: 3px;
}

.ai-checkbox-row span {
    color: #8490A5;
    font-size: 10px;
    line-height: 1.5;
}

.ai-submit-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    background: linear-gradient(110deg, #2455D6, #173EA9);
    color: #fff;
    border: 0;
    border-radius: 11px;
    padding: 15px;
    font-size: 13px;
    font-weight: 900;
    cursor: pointer;
    transition: .2s;
}

.ai-submit-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(36,85,214,.2);
}

.ai-submit-button:disabled {
    opacity: .65;
    cursor: wait;
}

.ai-info-card {
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 17px;
    padding: 22px;
    margin-bottom: 18px;
}

.ai-info-card h3 {
    color: #202B45;
    font-size: 14px;
    font-weight: 800;
    margin: 0 0 15px;
}

.ai-how-item {
    display: flex;
    gap: 11px;
    margin-bottom: 15px;
}

.ai-how-item:last-child {
    margin-bottom: 0;
}

.ai-how-icon {
    width: 34px;
    height: 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: #EEF3FF;
    color: #2455D6;
    border-radius: 10px;
}

.ai-how-item strong {
    display: block;
    color: #26334F;
    font-size: 11px;
    margin-bottom: 4px;
}

.ai-how-item p {
    color: #8490A5;
    font-size: 10px;
    line-height: 1.6;
    margin: 0;
}

.ai-tip {
    background: #FFF8ED;
    border: 1px solid #FCE9C9;
    border-radius: 14px;
    padding: 17px;
}

.ai-tip strong {
    display: block;
    color: #A96A16;
    font-size: 11px;
    margin-bottom: 6px;
}

.ai-tip p {
    color: #9B7A4D;
    font-size: 10px;
    line-height: 1.7;
    margin: 0;
}

.ai-result-section {
    margin-top: 27px;
}

.ai-result-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
}

.ai-result-heading h2 {
    color: #202B45;
    font-size: 19px;
    font-weight: 900;
    margin: 0 0 4px;
}

.ai-result-heading p {
    color: #8490A5;
    font-size: 11px;
    margin: 0;
}

.ai-result-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.ai-product-card {
    overflow: hidden;
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 14px;
    transition: .2s;
}

.ai-product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 22px rgba(28,45,85,.08);
}

.ai-product-image {
    height: 165px;
    background: #F3F5FA;
    position: relative;
    overflow: hidden;
}

.ai-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.ai-product-image .placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #AAB5C8;
    font-size: 35px;
}

.ai-product-content {
    padding: 14px;
}

.ai-product-content h4 {
    font-size: 13px;
    font-weight: 800;
    color: #26334F;
    margin: 0 0 5px;
}

.ai-product-content p {
    color: #8490A5;
    font-size: 10px;
    margin: 0 0 10px;
}

.ai-product-price {
    color: #2455D6;
    font-size: 14px;
    font-weight: 900;
}

.ai-product-link {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #EEF3FF;
    color: #2455D6;
    padding: 9px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
    margin-top: 11px;
}

.ai-empty {
    background: #fff;
    border: 1px dashed #DDE4F0;
    border-radius: 15px;
    padding: 35px 20px;
    text-align: center;
}

.ai-empty i {
    font-size: 30px;
    color: #AAB5C8;
    margin-bottom: 12px;
}

.ai-empty h3 {
    font-size: 14px;
    color: #26334F;
    margin-bottom: 5px;
}

.ai-empty p {
    font-size: 11px;
    color: #8490A5;
    margin: 0;
}

.ai-type-section {
    margin: 0 0 25px;
}
.ai-type-heading {
    margin-bottom: 14px;
}
.ai-type-heading h2 {
    color: #202B45;
    font-size: 19px;
    font-weight: 900;
    margin: 0 0 5px;
}
.ai-type-heading p {
    color: #8490A5;
    font-size: 11px;
    margin: 0;
}
.ai-type-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
}
.ai-type-link {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 76px;
    padding: 15px;
    background: #fff;
    border: 1px solid #EDF0F6;
    border-radius: 14px;
    color: inherit;
    text-decoration: none;
    transition: .2s;
}
.ai-type-link:hover,
.ai-type-link.active {
    border-color: #2455D6;
    background: #F4F7FF;
    transform: translateY(-2px);
    box-shadow: 0 7px 18px rgba(36,85,214,.08);
}
.ai-type-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #EEF3FF;
    color: #2455D6;
    font-size: 17px;
}
.ai-type-link strong {
    display: block;
    color: #26334F;
    font-size: 12px;
    font-weight: 900;
    margin-bottom: 4px;
}
.ai-type-link small {
    display: block;
    color: #8490A5;
    font-size: 10px;
    line-height: 1.45;
}
.ai-result-count {
    color: #8490A5;
    font-size: 11px;
    white-space: nowrap;
}
.ai-product-badge {
    display: inline-block;
    margin-top: 8px;
    padding: 5px 8px;
    border-radius: 20px;
    background: #F0F8F3;
    color: #218653;
    font-size: 9px;
    font-weight: 800;
}

@media(max-width: 950px) {
    .ai-layout {
        grid-template-columns: 1fr;
    }
}

@media(max-width: 650px) {
    .ai-type-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }
    .ai-type-link {
        align-items: flex-start;
        padding: 11px;
        gap: 8px;
    }
    .ai-type-icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        font-size: 14px;
    }
    .ai-type-link small {
        font-size: 9px;
    }
    .ai-hero {
        padding: 28px 22px;
    }

    .ai-hero h1 {
        font-size: 24px;
    }

    .ai-hero-decoration {
        font-size: 80px;
        right: 15px;
    }

    .ai-card {
        padding: 17px;
    }

    .ai-mood-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .ai-result-grid {
        grid-template-columns: 1fr;
    }

    .ai-product-image {
        height: 190px;
    }
}
</style>

<div class="menu-ai-page">

    {{-- HERO --}}
    <section class="ai-hero">
        <div class="ai-hero-content">

            <div class="ai-label">
                <i class="fas fa-sparkles"></i>
                MEALORA SMART FOOD ASSISTANT
            </div>

            <h1>Bingung Mau Makan Apa Hari Ini?</h1>

            <p>
                Tenang, biarkan Menu AI membantu menemukan makanan yang cocok
                dengan suasana hati, selera, dan budget kamu.
            </p>

        </div>

        <div class="ai-hero-decoration">
            <i class="fas fa-bowl-food"></i>
        </div>
    </section>

    {{-- PILIHAN KATEGORI REKOMENDASI --}}
    <section class="ai-type-section">
        <div class="ai-type-heading">
            <h2>Mau makan apa hari ini?</h2>
            <p>Pilih kategori untuk melihat banyak rekomendasi menu yang tersedia.</p>
        </div>

        <div class="ai-type-grid">
            @foreach($menuTypes as $typeKey => $type)
                <a href="{{ url('/menu-ai') }}?type={{ $typeKey }}"
                   class="ai-type-link {{ request('type') === $typeKey ? 'active' : '' }}">
                    <span class="ai-type-icon"><i class="fas {{ $type['icon'] }}"></i></span>
                    <span>
                        <strong>{{ $type['label'] }}</strong>
                        <small>{{ $type['description'] }}</small>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    <div class="ai-layout">

        {{-- FORM REKOMENDASI --}}
        <div>

            <form action="{{ url('/menu-ai') }}" method="GET" id="menuAiForm">
                <input type="hidden" name="type" value="{{ request('type') }}">

                {{-- MOOD --}}
                <section class="ai-card">

                    <div class="ai-section-heading">
                        <div>
                            <h3>Apa Suasana Hatimu?</h3>
                            <p>Pilih suasana hati untuk mendapatkan rekomendasi.</p>
                        </div>

                        <span class="ai-step">01</span>
                    </div>

                    <div class="ai-mood-grid">

                        @foreach($moods as $mood)
                            <div class="ai-mood-option">

                                <input type="radio"
                                       name="mood"
                                       id="mood_{{ $mood['value'] }}"
                                       value="{{ $mood['value'] }}"
                                       {{ request('mood') === $mood['value'] ? 'checked' : '' }}>

                                <label for="mood_{{ $mood['value'] }}">
                                    <i class="fas {{ $mood['icon'] }}"></i>
                                    <span>{{ $mood['label'] }}</span>
                                </label>

                            </div>
                        @endforeach

                    </div>

                </section>

                {{-- BUDGET DAN SELERA --}}
                <section class="ai-card">

                    <div class="ai-section-heading">
                        <div>
                            <h3>Atur Preferensi Makanan</h3>
                            <p>Sesuaikan rekomendasi dengan kebutuhanmu.</p>
                        </div>

                        <span class="ai-step">02</span>
                    </div>

                    <div class="ai-field">
                        <label for="budget">
                            <i class="fas fa-wallet"></i>
                            Budget Makanan
                        </label>

                        <select name="budget" id="budget" class="ai-select">
                            @foreach($budgetOptions as $value => $label)
                                <option value="{{ $value }}"
                                    {{ request('budget', '25000') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ai-field">
                        <label for="food_time">
                            <i class="fas fa-clock"></i>
                            Waktu Makan
                        </label>

                        <select name="food_time" id="food_time" class="ai-select">
                            <option value="">Semua Waktu</option>
                            <option value="breakfast" {{ request('food_time') == 'breakfast' ? 'selected' : '' }}>Sarapan</option>
                            <option value="lunch" {{ request('food_time') == 'lunch' ? 'selected' : '' }}>Makan Siang</option>
                            <option value="dinner" {{ request('food_time') == 'dinner' ? 'selected' : '' }}>Makan Malam</option>
                            <option value="snack" {{ request('food_time') == 'snack' ? 'selected' : '' }}>Camilan</option>
                        </select>
                    </div>

                    <div class="ai-field">
                        <label>
                            <i class="fas fa-utensils"></i>
                            Kategori Makanan
                        </label>

                        <div class="ai-category-grid">

                            @foreach(['Nasi', 'Mie', 'Ayam', 'Seafood', 'Minuman', 'Snack', 'Dessert', 'Vegetarian'] as $category)
                                <label class="ai-category-option">
                                    <input type="checkbox"
                                           name="categories[]"
                                           value="{{ $category }}"
                                           {{ in_array($category, (array) request('categories', [])) ? 'checked' : '' }}>

                                    <span>{{ $category }}</span>
                                </label>
                            @endforeach

                        </div>
                    </div>

                    <div class="ai-field">
                        <label for="taste">
                            <i class="fas fa-heart"></i>
                            Preferensi Rasa
                        </label>

                        <select name="taste" id="taste" class="ai-select">
                            <option value="">Bebas, Sesuai Rekomendasi AI</option>
                            <option value="spicy" {{ request('taste') == 'spicy' ? 'selected' : '' }}>Pedas</option>
                            <option value="sweet" {{ request('taste') == 'sweet' ? 'selected' : '' }}>Manis</option>
                            <option value="savory" {{ request('taste') == 'savory' ? 'selected' : '' }}>Gurih</option>
                            <option value="fresh" {{ request('taste') == 'fresh' ? 'selected' : '' }}>Segar</option>
                            <option value="light" {{ request('taste') == 'light' ? 'selected' : '' }}>Ringan</option>
                        </select>
                    </div>

                    <div class="ai-field">
                        <label for="additional_preference">
                            Ada Keinginan Khusus?
                        </label>

                        <textarea name="additional_preference"
                                  id="additional_preference"
                                  class="ai-textarea"
                                  placeholder="Contoh: ingin makanan berkuah, tidak terlalu pedas, atau cocok untuk makan bersama...">{{ request('additional_preference') }}</textarea>
                    </div>

                    <div class="ai-field">
                        <label class="ai-checkbox-row">
                            <input type="checkbox"
                                   name="eco_food"
                                   value="1"
                                   {{ request()->boolean('eco_food') ? 'checked' : '' }}>

                            <span>
                                <strong>
                                    <i class="fas fa-leaf" style="color:#15965A"></i>
                                    Prioritaskan Eco Food
                                </strong>
                                Cari pilihan makanan yang ditandai sebagai Eco Food oleh merchant.
                            </span>
                        </label>
                    </div>

                    <button type="submit" class="ai-submit-button" id="aiSubmitButton">
                        <i class="fas fa-wand-magic-sparkles"></i>
                        Temukan Rekomendasi Makanan
                    </button>

                </section>

            </form>

            {{-- HASIL REKOMENDASI --}}
            @if(request()->hasAny(['type', 'mood', 'budget', 'food_time', 'categories', 'taste', 'additional_preference', 'eco_food']))

                <section class="ai-result-section">

                    <div class="ai-result-heading">
                        <div>
                            <h2>{{ isset($selectedType) && isset($menuTypes[$selectedType]) ? 'Rekomendasi ' . $menuTypes[$selectedType]['label'] : 'Rekomendasi Untukmu' }}</h2>
                            <p>Berikut pilihan menu yang tersedia dan sesuai dengan kategori serta preferensimu.</p>
                        </div>
                        @if($recommendations->count() > 0)
                            <span class="ai-result-count">{{ $recommendations->count() }} menu ditemukan</span>
                        @endif
                    </div>

                    @if($recommendations->count() > 0)

                        <div class="ai-result-grid">

                            @foreach($recommendations as $product)
                                <article class="ai-product-card">

                                    <div class="ai-product-image">
                                        @if($product->image)
                                            <img src="{{ asset('storage/'.$product->image) }}"
                                                 alt="{{ $product->name }}">
                                        @else
                                            <div class="placeholder">
                                                <i class="fas fa-utensils"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="ai-product-content">

                                        <h4>{{ $product->name }}</h4>

                                        <p>
                                            {{ $product->merchant->store_name ?? $product->merchant_name ?? 'Merchant MEALORA' }}
                                        </p>

                                        <div class="ai-product-price">
                                            Rp{{ number_format($product->price, 0, ',', '.') }}
                                        </div>
                                        @if($product->is_eco_food)
                                            <span class="ai-product-badge"><i class="fas fa-leaf"></i> Eco Food</span>
                                        @endif

                                        <a href="{{ url('/products/'.($product->slug ?? $product->id)) }}"
                                           class="ai-product-link">
                                            Lihat Menu
                                            <i class="fas fa-arrow-right" style="margin-left:6px"></i>
                                        </a>

                                    </div>

                                </article>
                            @endforeach

                        </div>

                    @else

                        <div class="ai-empty">
                            <i class="fas fa-search"></i>
                            <h3>Belum Ada Rekomendasi</h3>
                            <p>
                                Coba ubah budget atau preferensi makanan untuk menemukan pilihan lainnya.
                            </p>
                        </div>

                    @endif

                </section>

            @endif

        </div>

        {{-- SIDEBAR INFORMASI --}}
        <aside>

            <section class="ai-info-card">

                <h3>
                    <i class="fas fa-lightbulb" style="color:#FFB547"></i>
                    Cara Kerja Menu AI
                </h3>

                <div class="ai-how-item">
                    <div class="ai-how-icon">
                        <i class="fas fa-smile"></i>
                    </div>
                    <div>
                        <strong>1. Pilih Suasana Hati</strong>
                        <p>Ceritakan bagaimana suasana hatimu saat ini.</p>
                    </div>
                </div>

                <div class="ai-how-item">
                    <div class="ai-how-icon">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    <div>
                        <strong>2. Atur Preferensi</strong>
                        <p>Tentukan budget, kategori, dan rasa yang diinginkan.</p>
                    </div>
                </div>

                <div class="ai-how-item">
                    <div class="ai-how-icon">
                        <i class="fas fa-wand-magic-sparkles"></i>
                    </div>
                    <div>
                        <strong>3. Dapatkan Rekomendasi</strong>
                        <p>Temukan menu yang sesuai dengan pilihanmu.</p>
                    </div>
                </div>

                <div class="ai-how-item">
                    <div class="ai-how-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div>
                        <strong>4. Pesan Makanan</strong>
                        <p>Pilih menu favorit dan lanjutkan pemesanan.</p>
                    </div>
                </div>

            </section>

            <section class="ai-tip">
                <strong>
                    <i class="fas fa-star"></i>
                    Tips dari MEALORA
                </strong>

                <p>
                    Jangan lupa sesuaikan budget dengan kebutuhanmu.
                    Kamu juga bisa mencoba pilihan Eco Food untuk menemukan
                    menu yang ditandai lebih ramah lingkungan oleh merchant.
                </p>
            </section>

        </aside>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('menuAiForm');
    const button = document.getElementById('aiSubmitButton');

    form.addEventListener('submit', function () {

        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari Rekomendasi...';

    });

});
</script>

@endsection
