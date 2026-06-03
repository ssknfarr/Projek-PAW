@extends('layouts.app')
@section('title', $it->item_name)
@section('content')
@php $page = 'everstyle'; @endphp
<main class="container">
    <a href="{{ route('everstyle') }}" style="color:var(--muted);text-decoration:none">← Kembali ke katalog</a>

    <div class="detail-wrap" style="margin-top:18px">
        <img class="detail-img" src="{{ item_image_url($it->image) }}" alt="{{ $it->item_name }}">

        <div class="detail-info">
            <span class="badge-pill badge-active">{{ $it->condition_level }}</span>
            <h1>{{ $it->item_name }}</h1>
            <p style="color:var(--muted)">oleh {{ $it->seller->full_name ?? '-' }} · {{ $it->seller->city ?? 'Indonesia' }}</p>

            <div class="detail-price">
                @if($it->type==='rent')
                    {{ rupiah($it->rent_price_per_day) }} <small style="font-size:1rem;color:var(--muted)">/hari</small>
                @else
                    {{ rupiah($it->price) }}
                @endif
            </div>

            <p style="line-height:1.7;color:var(--text);margin-bottom:18px">{!! nl2br(e($it->description)) !!}</p>

            <div class="panel" style="padding:18px;margin-bottom:20px">
                <div class="spec-row"><span>Kategori</span><span>{{ $it->category }}</span></div>
                <div class="spec-row"><span>Ukuran</span><span>{{ $it->size }}</span></div>
                <div class="spec-row"><span>Kondisi</span><span>{{ $it->condition_level }}</span></div>
                <div class="spec-row"><span>Brand</span><span>{{ $it->brand ?: '-' }}</span></div>
                @if($avg->c > 0)
                    <div class="spec-row"><span>Rating</span><span>⭐ {{ $avg->a }} ({{ $avg->c }} ulasan)</span></div>
                @endif
            </div>

            @if($isOwner)
                <div class="flash info" style="width:100%;margin:0">Ini produk milikmu sendiri.</div>
            @elseif($it->status !== 'active')
                <div class="flash error" style="width:100%;margin:0">Produk sudah tidak tersedia.</div>
            @else
                <div style="display:flex;gap:12px;flex-wrap:wrap">
                    @if($it->type==='rent')
                        <a class="btn btn-primary" href="{{ route('rent', $it->item_id) }}" style="flex:1">👘 Sewa Sekarang</a>
                    @else
                        <a class="btn btn-primary" href="{{ route('checkout', ['buy'=>$it->item_id]) }}" style="flex:1">⚡ Beli Sekarang</a>
                        <form action="{{ route('cart.add') }}" method="post" style="flex:1;margin:0">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $it->item_id }}">
                            <button class="btn btn-outline btn-block" type="submit">🛒 Tambah ke Keranjang</button>
                        </form>
                    @endif
                    <form action="{{ route('wishlist.toggle') }}" method="post" style="margin:0">
                        @csrf
                        <input type="hidden" name="item_id" value="{{ $it->item_id }}">
                        <button class="btn btn-outline" type="submit">{{ $inWish ? '♥ Di Wardrobe' : '♡ Wardrobe' }}</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <section style="margin-top:44px">
        <h2 class="section-head">Ulasan</h2>
        <div style="margin-top:16px;display:grid;gap:12px">
            @forelse($reviews as $r)
                <div class="panel" style="padding:16px">
                    <strong style="color:var(--forest)">{{ $r->user->full_name ?? '-' }}</strong>
                    <span style="color:var(--bark)"> · {{ str_repeat('⭐', (int)$r->rating) }}</span>
                    <p style="margin-top:6px;color:var(--text)">{!! nl2br(e($r->comment)) !!}</p>
                </div>
            @empty
                <p style="color:var(--muted)">Belum ada ulasan untuk produk ini.</p>
            @endforelse
        </div>

        @unless($isOwner)
            <form action="{{ route('review.add') }}" method="post" class="panel" style="margin-top:18px;padding:18px">
                @csrf
                <input type="hidden" name="item_id" value="{{ $it->item_id }}">
                <div class="field"><label>Rating</label>
                    <select name="rating">
                        <option value="5">⭐⭐⭐⭐⭐ (5)</option>
                        <option value="4">⭐⭐⭐⭐ (4)</option>
                        <option value="3">⭐⭐⭐ (3)</option>
                        <option value="2">⭐⭐ (2)</option>
                        <option value="1">⭐ (1)</option>
                    </select>
                </div>
                <div class="field"><label>Komentar</label>
                    <textarea name="comment" placeholder="Bagikan pengalamanmu..."></textarea></div>
                <button class="btn btn-primary" type="submit">Kirim Ulasan</button>
            </form>
        @endunless
    </section>
</main>
@endsection