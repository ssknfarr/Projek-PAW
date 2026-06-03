@extends('layouts.app')
@section('title', 'Keranjang')
@section('content')
@php $page = 'cart'; @endphp
<main class="container">
    <h1 class="page-title">Keranjang Belanja</h1>
    <p class="page-subtitle">Tinjau produk sebelum melanjutkan ke pembayaran.</p>

    @if($cartItems->isEmpty())
        <div class="empty"><div class="ico">🛒</div>
            <p>Keranjang kamu masih kosong.</p>
            <a class="btn btn-primary" href="{{ route('everstyle') }}" style="margin-top:16px">Mulai Belanja</a>
        </div>
    @else
        <div style="display:grid;grid-template-columns:1.6fr 1fr;gap:26px;align-items:start">
            <div style="display:grid;gap:14px">
                @foreach($cartItems as $c)
                    <div class="panel" style="display:flex;gap:16px;align-items:center;padding:16px">
                        <img src="{{ item_image_url($c->item->image) }}" style="width:90px;height:90px;border-radius:14px;object-fit:cover">
                        <div style="flex:1">
                            <h3 style="color:var(--forest)">{{ $c->item->item_name }}</h3>
                            <p style="color:var(--muted);font-size:.85rem">{{ $c->item->category }} · {{ $c->item->size }}</p>
                            <strong style="color:var(--bark)">{{ rupiah($c->item->price) }}</strong>
                        </div>
                        <form action="{{ route('cart.remove') }}" method="post" style="margin:0">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $c->item->item_id }}">
                            <button class="btn btn-outline" type="submit" style="padding:8px 14px">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <div class="panel">
                <h3 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:16px">Ringkasan</h3>
                <div class="spec-row"><span>Subtotal ({{ $cartItems->count() }} item)</span><span>{{ rupiah($total) }}</span></div>
                <div class="spec-row"><span>Ongkir</span><span>Dihitung saat checkout</span></div>
                <div class="spec-row"><span><strong>Total</strong></span><span><strong style="color:var(--bark)">{{ rupiah($total) }}</strong></span></div>
                <a class="btn btn-primary btn-block" href="{{ route('checkout') }}" style="margin-top:18px">Lanjut ke Checkout</a>
            </div>
        </div>
    @endif
</main>
@endsection