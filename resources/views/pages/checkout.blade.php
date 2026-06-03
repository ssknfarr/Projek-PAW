@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
@php $page = 'cart'; @endphp
<main class="container">
    <h1 class="page-title">Checkout</h1>
    <p class="page-subtitle">Pilih alamat dan metode pembayaran.</p>

    <form method="post" action="{{ route('checkout.process') }}">
        @csrf
        @if($buyNow)<input type="hidden" name="buy" value="{{ $buyId }}">@endif
        <div style="display:grid;grid-template-columns:1.4fr 1fr;gap:26px;align-items:start">
            <div class="panel">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px">
                    <h3 style="font-family:'Playfair Display',serif;color:var(--forest)">Alamat Pengiriman</h3>
                    <a class="btn btn-outline" style="padding:6px 14px;font-size:.82rem" href="{{ route('addresses') }}">+ Kelola Alamat</a>
                </div>

                @if($addrList->isEmpty())
                    <div class="flash info" style="width:100%;margin:0 0 12px">
                        Belum ada alamat. <a href="{{ route('addresses') }}" style="color:var(--forest);font-weight:700">Tambah alamat dulu</a>.
                    </div>
                @else
                    @foreach($addrList as $i => $a)
                        <label style="display:flex;gap:10px;align-items:flex-start;padding:14px;border:1px solid rgba(122,94,58,.18);border-radius:12px;margin-bottom:10px;cursor:pointer;background:var(--cream)">
                            <input type="radio" name="address_id" value="{{ $a->address_id }}" {{ $i===0 ? 'checked' : '' }} style="margin-top:3px">
                            <span>
                                <strong style="color:var(--forest)">{{ $a->label }}
                                    @if($a->is_primary)<span class="badge-pill badge-active" style="margin-left:6px">Utama</span>@endif
                                </strong><br>
                                <span style="font-size:.9rem">{{ $a->recipient }} · {{ $a->phone ?: '-' }}</span><br>
                                <span style="color:var(--muted);font-size:.86rem">{{ $a->full_address }}{{ $a->city ? ', '.$a->city : '' }}</span>
                            </span>
                        </label>
                    @endforeach
                @endif

                <h3 style="font-family:'Playfair Display',serif;color:var(--forest);margin:18px 0 14px">Metode Pembayaran</h3>
                @php
                    $methods = [
                        'wallet'   => ['💰','Saldo Dompet EverWear','('.rupiah($me->wallet_balance).')'],
                        'transfer' => ['🏦','Transfer Bank','Virtual Account'],
                        'ewallet'  => ['📱','E-Wallet','DANA / OVO / ShopeePay / GoPay'],
                        'qris'     => ['🔳','QRIS','Scan QR untuk bayar'],
                        'cod'      => ['📦','Bayar di Tempat (COD)','Bayar saat barang tiba'],
                    ];
                @endphp
                @foreach($methods as $val => $m)
                    <label class="pay-opt" style="display:flex;gap:10px;align-items:center;padding:12px 14px;border:1px solid rgba(122,94,58,.18);border-radius:12px;margin-bottom:10px;cursor:pointer;background:var(--cream)">
                        <input type="radio" name="method" value="{{ $val }}" onchange="onMethod()">
                        <span style="font-size:1.1rem">{{ $m[0] }}</span>
                        <span style="flex:1"><strong>{{ $m[1] }}</strong><br><span style="font-size:.8rem;color:var(--muted)">{{ $m[2] }}</span></span>
                    </label>
                    @if($val==='transfer')
                        <div id="ch_transfer" class="channel-box" style="display:none;margin:-4px 0 12px 14px">
                            <select name="channel_transfer" class="channel-select" style="width:100%;border:1.4px solid rgba(122,94,58,.18);border-radius:10px;background:white;padding:10px 12px">
                                <option value="">Pilih bank...</option>
                                @foreach(payment_channels('transfer') as $b)<option value="{{ $b }}">{{ $b }}</option>@endforeach
                            </select>
                        </div>
                    @elseif($val==='ewallet')
                        <div id="ch_ewallet" class="channel-box" style="display:none;margin:-4px 0 12px 14px">
                            <select name="channel_ewallet" class="channel-select" style="width:100%;border:1.4px solid rgba(122,94,58,.18);border-radius:10px;background:white;padding:10px 12px">
                                <option value="">Pilih e-wallet...</option>
                                @foreach(payment_channels('ewallet') as $w)<option value="{{ $w }}">{{ $w }}</option>@endforeach
                            </select>
                        </div>
                    @endif
                @endforeach
                <input type="hidden" name="channel" id="channelField" value="">
            </div>

            <div class="panel">
                <h3 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:16px">Ringkasan Pesanan</h3>
                @foreach($cartItems as $c)
                    <div style="display:flex;gap:12px;align-items:center;margin-bottom:12px">
                        <img src="{{ item_image_url($c->image) }}" style="width:54px;height:54px;border-radius:10px;object-fit:cover">
                        <div style="flex:1"><span style="font-size:.9rem">{{ $c->item_name }}</span></div>
                        <strong style="font-size:.85rem">{{ rupiah($c->price) }}</strong>
                    </div>
                @endforeach
                <hr style="border:none;border-top:1px solid rgba(122,94,58,.14);margin:12px 0">
                <div class="spec-row"><span>Subtotal</span><span>{{ rupiah($subtotal) }}</span></div>
                <div class="spec-row"><span>Ongkos Kirim</span><span>{{ rupiah($ship) }}</span></div>
                <div class="spec-row"><span>Biaya Layanan</span><span>{{ rupiah($svc) }}</span></div>
                <div class="spec-row"><span><strong>Total</strong></span><span><strong style="color:var(--bark);font-size:1.05rem">{{ rupiah($grand) }}</strong></span></div>
                <p style="font-size:.82rem;color:var(--muted);margin-top:10px">Kamu akan mendapat {{ (int)floor($subtotal/10000) }} EverPoints.</p>
                <button class="btn btn-primary btn-block" type="submit" style="margin-top:16px">Bayar Sekarang</button>
            </div>
        </div>
    </form>
</main>
@endsection
@section('scripts')
<script>
function onMethod(){
    const m = document.querySelector('input[name=method]:checked');
    const t = document.getElementById('ch_transfer');
    const e = document.getElementById('ch_ewallet');
    if(t) t.style.display = (m && m.value==='transfer') ? 'block' : 'none';
    if(e) e.style.display = (m && m.value==='ewallet')  ? 'block' : 'none';
    syncChannel();
}
function syncChannel(){
    const m = document.querySelector('input[name=method]:checked');
    const f = document.getElementById('channelField');
    if(!m){ f.value=''; return; }
    if(m.value==='transfer'){ f.value = document.querySelector('select[name=channel_transfer]').value; }
    else if(m.value==='ewallet'){ f.value = document.querySelector('select[name=channel_ewallet]').value; }
    else { f.value=''; }
}
document.querySelectorAll('.channel-select').forEach(s=>s.addEventListener('change', syncChannel));
</script>
@endsection