@extends('layouts.app')
@section('title', 'Wardrobe')
@section('content')
@php
    $page = 'wardrobe';
    $badge = function ($s) {
        $map = ['pending'=>['badge-pending','Menunggu Verifikasi'],'active'=>['badge-active','Aktif'],
                'sold'=>['badge-sold','Terjual'],'rented'=>['badge-active','Disewa'],'rejected'=>['badge-sold','Ditolak']];
        $m = $map[$s] ?? ['badge-active', $s];
        return '<span class="badge-pill '.$m[0].'">'.$m[1].'</span>';
    };
@endphp
<main class="container">
    <h1 class="page-title">Wardrobe Saya</h1>
    <p class="page-subtitle">Koleksi favorit dan produk yang kamu jual di EverWear.</p>

    <h2 class="section-head" style="margin-bottom:18px">♥ Favorit</h2>
    @if($wish->isEmpty())
        <div class="empty"><div class="ico">♡</div><p>Belum ada produk favorit. Tandai produk dengan tombol Wardrobe.</p></div>
    @else
        <div class="product-grid">
            @foreach($wish as $w)
                @php $it = $w->item; @endphp
                @if($it)
                    <div class="product-card">
                        <img class="thumb" src="{{ item_image_url($it->image) }}">
                        <div class="product-info">
                            <h3>{{ $it->item_name }}</h3>
                            <span class="price">{{ $it->type==='rent' ? rupiah($it->rent_price_per_day).'/hari' : rupiah($it->price) }}</span>
                            <a class="btn btn-primary" href="{{ route('product', $it->item_id) }}">Lihat</a>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif

    <h2 class="section-head" style="margin:40px 0 18px">🛍️ Produk Saya</h2>
    @if($mine->isEmpty())
        <div class="empty"><div class="ico">📦</div>
            <p>Kamu belum menjual produk apa pun.</p>
            <a class="btn btn-primary" href="{{ route('sell') }}" style="margin-top:14px">+ Jual Pakaian</a>
        </div>
    @else
        <div class="product-grid">
            @foreach($mine as $it)
                <div class="product-card">
                    <img class="thumb" src="{{ item_image_url($it->image) }}">
                    <div class="product-info">
                        <h3>{{ $it->item_name }}</h3>
                        {!! $badge($it->status) !!}
                        <span class="price">{{ $it->type==='rent' ? rupiah($it->rent_price_per_day).'/hari' : rupiah($it->price) }}</span>
                        <a class="btn btn-primary" href="{{ route('product', $it->item_id) }}">Lihat</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>
@endsection