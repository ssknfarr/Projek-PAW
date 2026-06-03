@extends('layouts.app')
@section('title', 'EverStyle')
@section('content')
@php $page = 'everstyle'; @endphp
<main class="container">
    <h1 class="page-title">EverStyle</h1>
    <p class="page-subtitle">Temukan pakaian preloved berkualitas dengan harga terjangkau dan gaya berkelanjutan.</p>

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;margin-bottom:18px">
        <div class="filter-bar" style="margin:0">
            @foreach($cats as $c)
                <a class="{{ $c===$cat ? 'active' : '' }}" href="{{ route('everstyle', array_merge(request()->all(), ['cat'=>$c])) }}">{{ $c }}</a>
            @endforeach
        </div>
        <a class="btn btn-primary" href="{{ route('sell') }}">+ Jual Pakaian</a>
    </div>

    <form method="get" action="{{ route('everstyle') }}" class="panel" style="margin-bottom:30px">
        <div class="form-grid" style="grid-template-columns:repeat(5,1fr) auto;align-items:end">
            <div class="field" style="margin:0"><label>Kategori</label>
                <select name="cat">
                    @foreach(['Semua Kategori','Atasan','Bawahan','Outer','Dress'] as $o)
                        <option {{ $o===$cat ? 'selected' : '' }}>{{ $o }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="margin:0"><label>Kondisi</label>
                <select name="cond">
                    @foreach(['Semua Kondisi','Seperti Baru','Sangat Baik','Baik','Cukup'] as $o)
                        <option {{ $o===$cond ? 'selected' : '' }}>{{ $o }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="margin:0"><label>Harga Min</label>
                <input type="number" name="min" placeholder="Rp 0" value="{{ request('min') }}"></div>
            <div class="field" style="margin:0"><label>Harga Maks</label>
                <input type="number" name="max" placeholder="Rp 500.000" value="{{ request('max') }}"></div>
            <div class="field" style="margin:0"><label>Urutkan</label>
                <select name="sort">
                    @foreach(['Terbaru','Harga Terendah','Harga Tertinggi'] as $o)
                        <option {{ $o===$sort ? 'selected' : '' }}>{{ $o }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn btn-warm" type="submit" style="height:46px">Terapkan</button>
        </div>
    </form>

    @if($items->isEmpty())
        <div class="empty"><div class="ico">🔍</div><p>Tidak ada produk yang cocok dengan filter.</p></div>
    @else
        <div class="product-grid">
            @foreach($items as $it)
                <div class="product-card">
                    <img class="thumb" src="{{ item_image_url($it->image) }}" alt="{{ $it->item_name }}">
                    <div class="product-info">
                        <h3>{{ $it->item_name }}</h3>
                        <span class="meta">{{ $it->category }} · {{ $it->size }} · {{ $it->condition_level }}</span>
                        <span class="price">{{ rupiah($it->price) }}</span>
                        <a class="btn btn-primary" href="{{ route('product', $it->item_id) }}">Lihat Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>
@endsection