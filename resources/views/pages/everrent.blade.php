@extends('layouts.app')
@section('title', 'EverRent')
@section('content')
@php $page = 'everrent'; @endphp
<main class="container">
    <h1 class="page-title">EverRent</h1>
    <p class="page-subtitle">Sewa pakaian untuk wisuda, pesta, atau acara formal tanpa harus membeli baru.</p>

    @if($items->isEmpty())
        <div class="empty"><div class="ico">👘</div><p>Belum ada pakaian yang tersedia untuk disewa.</p></div>
    @else
        <div class="product-grid">
            @foreach($items as $it)
                <div class="product-card">
                    <img class="thumb" src="{{ item_image_url($it->image) }}" alt="{{ $it->item_name }}">
                    <div class="product-info">
                        <h3>{{ $it->item_name }}</h3>
                        <span class="meta">{{ $it->category }} · {{ $it->size }}</span>
                        <span class="price">{{ rupiah($it->rent_price_per_day) }} <small style="color:var(--muted)">/hari</small></span>
                        <a class="btn btn-primary" href="{{ route('rent', $it->item_id) }}">Sewa</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</main>
@endsection