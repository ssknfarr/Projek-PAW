@extends('layouts.app')
@section('title', 'Profil')
@section('content')
@php $page = 'profile'; @endphp
<main class="container">
    <h1 class="page-title">Profil Saya</h1>
    <p class="page-subtitle">Kelola informasi akun dan lihat status keanggotaan kamu.</p>

    <div style="display:grid;grid-template-columns:1fr 1.4fr;gap:26px;align-items:start">
        <div class="panel" style="text-align:center">
            <div style="width:90px;height:90px;border-radius:50%;background:var(--warm);color:var(--forest);display:flex;align-items:center;justify-content:center;font-size:2.4rem;font-weight:700;margin:0 auto 14px">{{ $me->initial() }}</div>
            <h2 style="font-family:'Playfair Display',serif;color:var(--forest)">{{ $me->full_name }}</h2>
            <p style="color:var(--muted)">{{ $me->email }}</p>
            <span class="badge-pill badge-active" style="margin-top:10px">{{ $me->membership_level }} Member</span>

            <div style="margin-top:20px;text-align:left;background:var(--cream);border-radius:14px;padding:16px">
                <div class="spec-row"><span>Saldo Dompet</span><span>{{ rupiah($me->wallet_balance) }}</span></div>
                <div class="spec-row"><span>EverPoints</span><span>{{ (int)$me->everpoints }}</span></div>
            </div>
            <a class="btn btn-outline btn-block" href="{{ route('addresses') }}" style="margin-top:16px">📍 Alamat Saya</a>
            <a class="btn btn-outline btn-block" href="{{ route('orders') }}" style="margin-top:10px">🧾 Pesanan Saya</a>
            <form method="post" action="{{ route('logout') }}" style="margin-top:10px">
                @csrf
                <button class="btn btn-outline btn-block" type="submit">Keluar</button>
            </form>
        </div>

        <form method="post" action="{{ route('profile.update') }}" class="panel">
            @csrf
            <h2 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:16px">Edit Informasi</h2>
            <div class="form-grid">
                <div class="field"><label>Nama Lengkap</label>
                    <input name="full_name" value="{{ $me->full_name }}"></div>
                <div class="field"><label>Nomor HP</label>
                    <input name="phone_number" value="{{ $me->phone_number }}" placeholder="08xxx"></div>
                <div class="field"><label>Kota</label>
                    <input name="city" value="{{ $me->city }}" placeholder="Kota domisili"></div>
                <div class="field"><label>Email</label>
                    <input value="{{ $me->email }}" disabled style="opacity:.7"></div>
                <div class="field full"><label>Alamat</label>
                    <textarea name="address" placeholder="Alamat lengkap...">{{ $me->address }}</textarea></div>
            </div>
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        </form>
    </div>
</main>
@endsection