@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@php $page = 'dashboard'; @endphp
<main class="container">
    <section class="hero">
        <h1>Halo, {{ explode(' ', $me->full_name)[0] }} 👋</h1>
        <p>Berikan pakaian kehidupan kedua melalui jual beli, sewa, dan daur ulang fashion berkelanjutan.</p>
    </section>

    <div class="service-cards">
        <a class="service-card featured" href="{{ route('everstyle') }}">
            <div class="service-icon">🛍️</div>
            <div class="service-name">EverStyle</div>
            <p class="service-desc">Jual & beli pakaian bekas berkualitas yang telah melewati verifikasi kurator.</p>
            <span class="badge-pill">Jual & Beli</span>
        </a>
        <a class="service-card" href="{{ route('everrent') }}">
            <div class="service-icon">👘</div>
            <div class="service-name">EverRent</div>
            <p class="service-desc">Sewa pakaian untuk wisuda, pesta, atau acara formal tanpa membeli baru.</p>
            <span class="badge-pill">Sewa Pakaian</span>
        </a>
        <a class="service-card" href="{{ route('evercare') }}">
            <div class="service-icon">♻️</div>
            <div class="service-name">EverCare</div>
            <p class="service-desc">Kirim pakaian tak layak jual untuk didaur ulang & dapatkan EverPoints.</p>
            <span class="badge-pill">Daur Ulang</span>
        </a>
    </div>

    <section class="stats">
        <a class="stat-card" href="{{ route('profile') }}" style="text-decoration:none"><h2>{{ (int)$me->everpoints }}</h2><p>EverPoints</p></a>
        <a class="stat-card" href="{{ route('orders') }}" style="text-decoration:none"><h2>{{ (int)$orders }}</h2><p>Pesanan Saya</p></a>
        <a class="stat-card" href="{{ route('wardrobe') }}" style="text-decoration:none"><h2>{{ (int)$wardrobeN }}</h2><p>Wardrobe</p></a>
        <a class="stat-card" href="{{ route('evercare') }}" style="text-decoration:none"><h2>{{ (int)$saved }}</h2><p>Item Diselamatkan</p></a>
    </section>

    <section>
        <h2 class="section-head">Rekomendasi Untukmu</h2>
        <p style="color:var(--muted);margin-bottom:22px">Gaya yang mungkin kamu sukai</p>
        <div class="product-grid">
            @foreach($recs as $it)
                <div class="product-card">
                    <img class="thumb" src="{{ item_image_url($it->image) }}" alt="{{ $it->item_name }}">
                    <div class="product-info">
                        <h3>{{ $it->item_name }}</h3>
                        <span class="meta">{{ $it->category }} · {{ $it->condition_level }}</span>
                        <span class="price">{{ $it->type==='rent' ? rupiah($it->rent_price_per_day).'/hari' : rupiah($it->price) }}</span>
                        <a class="btn btn-primary" href="{{ route('product', $it->item_id) }}">Lihat Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</main>
@endsection