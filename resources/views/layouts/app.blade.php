<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EverWear') — EverWear</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
@php $me = auth()->user(); $page = $page ?? ''; @endphp

<nav class="topnav">
    <a href="{{ $me ? route('dashboard') : url('/') }}" class="logo">Ever<span>Wear</span></a>

    <ul class="nav-links">
        <li><a class="{{ $page==='dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">Beranda</a></li>
        <li><a class="{{ $page==='everstyle' ? 'active' : '' }}" href="{{ route('everstyle') }}">EverStyle</a></li>
        <li><a class="{{ $page==='everrent' ? 'active' : '' }}" href="{{ route('everrent') }}">EverRent</a></li>
        <li><a class="{{ $page==='evercare' ? 'active' : '' }}" href="{{ route('evercare') }}">EverCare</a></li>
        <li><a class="{{ $page==='wardrobe' ? 'active' : '' }}" href="{{ route('wardrobe') }}">Wardrobe</a></li>
        @if($me)<li><a class="{{ $page==='orders' ? 'active' : '' }}" href="{{ route('orders') }}">Pesanan</a></li>@endif
    </ul>

    <div class="nav-right">
        <form action="{{ route('everstyle') }}" method="get" style="margin:0">
            <input type="text" name="q" class="search-box" placeholder="Cari pakaian..." value="{{ request('q') }}">
        </form>
        @if($me)
            @php $cartN = \App\Models\Cart::where('user_id', $me->user_id)->sum('quantity'); @endphp
            <a class="nav-icon" href="{{ route('notifications') }}" title="Notifikasi">
                <img src="{{ asset('assets/img/icon-notif.png') }}" alt="Notifikasi" class="nav-icon-img">
            </a>
            <a class="nav-icon" href="{{ route('cart') }}" title="Keranjang">
                <img src="{{ asset('assets/img/icon-cart.png') }}" alt="Keranjang" class="nav-icon-img">
                @if($cartN > 0)<span class="badge">{{ $cartN }}</span>@endif
            </a>
            <a class="profile" href="{{ route('profile') }}" title="Profil">{{ $me->initial() }}</a>
        @else
            <a class="btn btn-outline" href="{{ route('login') }}" style="padding:8px 18px">Masuk</a>
            <a class="btn btn-primary" href="{{ route('register') }}" style="padding:8px 18px">Daftar</a>
        @endif
    </div>
</nav>

@if(session('flash'))
    <div class="flash {{ session('flash.type') }}">{{ session('flash.msg') }}</div>
@endif

@yield('content')

<footer>
    <a href="{{ $me ? route('dashboard') : url('/') }}" class="logo">Ever<span>Wear</span></a>
    <p style="margin-top:10px;opacity:.85">Memberi pakaian kehidupan kedua melalui jual beli, sewa, dan daur ulang fashion berkelanjutan.</p>
    <p style="margin-top:8px;opacity:.6">© {{ date('Y') }} EverWear — Circular Fashion Economy.</p>
</footer>
@yield('scripts')
</body>
</html>