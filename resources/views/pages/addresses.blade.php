@extends('layouts.app')
@section('title', 'Alamat Saya')
@section('content')
@php $page = 'profile'; @endphp
<main class="container">
    <h1 class="page-title">Alamat Pengiriman</h1>
    <p class="page-subtitle">Kelola alamat untuk mempercepat checkout.</p>

    @if($errors->any())
        @foreach($errors->all() as $err)
            <div class="flash error" style="margin:0 auto 14px">{{ $err }}</div>
        @endforeach
    @endif

    <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:26px;align-items:start">
        <div style="display:grid;gap:14px">
            @if($list->isEmpty())
                <div class="empty"><div class="ico">📍</div><p>Belum ada alamat tersimpan.</p></div>
            @else
                @foreach($list as $a)
                    <div class="panel" style="padding:18px">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                            <strong style="color:var(--forest)">{{ $a->label }}
                                @if($a->is_primary)<span class="badge-pill badge-active" style="margin-left:6px">Utama</span>@endif
                            </strong>
                            <div style="display:flex;gap:8px">
                                @unless($a->is_primary)
                                    <a class="btn btn-outline" style="padding:6px 12px;font-size:.8rem" href="{{ route('addresses.primary', $a->address_id) }}">Jadikan Utama</a>
                                @endunless
                                <a class="btn btn-outline" style="padding:6px 12px;font-size:.8rem" href="{{ route('addresses.delete', $a->address_id) }}" onclick="return confirm('Hapus alamat ini?')">Hapus</a>
                            </div>
                        </div>
                        <p style="color:var(--text)">{{ $a->recipient }} · {{ $a->phone ?: '-' }}</p>
                        <p style="color:var(--muted);font-size:.9rem">{{ $a->full_address }}{{ $a->city ? ', '.$a->city : '' }}</p>
                    </div>
                @endforeach
            @endif
        </div>

        <form method="post" action="{{ route('addresses.store') }}" class="panel">
            @csrf
            <h2 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:14px">Tambah Alamat</h2>
            <div class="field"><label>Label</label>
                <select name="label">
                    @foreach(['Rumah','Kantor','Kos','Lainnya'] as $o)<option>{{ $o }}</option>@endforeach
                </select></div>
            <div class="field"><label>Nama Penerima</label>
                <input name="recipient" value="{{ old('recipient', $me->full_name) }}"></div>
            <div class="field"><label>Nomor HP</label>
                <input name="phone" value="{{ old('phone', $me->phone_number) }}" placeholder="08xxx"></div>
            <div class="field"><label>Alamat Lengkap</label>
                <textarea name="full_address" placeholder="Jalan, nomor, RT/RW, kelurahan...">{{ old('full_address') }}</textarea></div>
            <div class="field"><label>Kota</label>
                <input name="city" value="{{ old('city', $me->city) }}" placeholder="Kota"></div>
            <label style="display:flex;gap:8px;align-items:center;margin-bottom:16px;cursor:pointer">
                <input type="checkbox" name="is_primary"> <span style="font-size:.9rem">Jadikan alamat utama</span>
            </label>
            <button class="btn btn-primary btn-block" type="submit">Simpan Alamat</button>
        </form>
    </div>
</main>
@endsection