@extends('layouts.app')
@section('title', $o->payment_status==='paid' ? 'Pembayaran Berhasil' : 'Selesaikan Pembayaran')
@section('content')
@php
    $page = 'cart';
    $labels = ['wallet'=>'Saldo Dompet','transfer'=>'Transfer Bank','ewallet'=>'E-Wallet','qris'=>'QRIS','cod'=>'COD'];
    $paid   = ($o->payment_status==='paid');
    $method = $o->payment_method;
    $isVA   = in_array($method, ['transfer','ewallet']) && !$paid;
    $isQris = ($method==='qris' && !$paid);
    $subtotal = $o->total_amount - $o->shipping_fee - $o->service_fee;
    $qrPayload = 'EVERWEAR|ORD'.$o->order_id.'|'.number_format($o->total_amount,0,'','').'|QRIS';
@endphp
<main class="container">
    <div class="panel" style="max-width:660px;margin:auto;text-align:center">
        @if($paid)
            <div style="width:80px;height:80px;border-radius:50%;background:var(--forest);color:white;display:flex;align-items:center;justify-content:center;font-size:2.4rem;margin:0 auto 18px">✓</div>
            <h1 style="font-family:'Playfair Display',serif;color:var(--forest);font-size:2.2rem">Pembayaran Berhasil</h1>
            <p style="color:var(--muted);margin:10px 0 24px">Terima kasih! Pesanan kamu sedang diproses.</p>
        @else
            <div style="width:80px;height:80px;border-radius:50%;background:var(--warm-yellow);color:var(--forest);display:flex;align-items:center;justify-content:center;font-size:2.4rem;margin:0 auto 18px">⏳</div>
            <h1 style="font-family:'Playfair Display',serif;color:var(--forest);font-size:2.2rem">Selesaikan Pembayaran</h1>
            <p style="color:var(--muted);margin:10px 0 22px">Pesanan dibuat. Selesaikan pembayaran dengan instruksi di bawah ini.</p>
        @endif

        @if($isVA)
            <div style="background:var(--cream);border-radius:16px;padding:22px;margin-bottom:18px">
                <p style="color:var(--muted);font-size:.85rem">{{ $o->payment_channel }} · Nomor Virtual Account</p>
                <div style="font-family:monospace;font-size:1.8rem;font-weight:700;color:var(--forest);letter-spacing:2px;margin:8px 0">{{ $o->payment_code }}</div>
                <button class="btn btn-outline" type="button" onclick="navigator.clipboard.writeText('{{ $o->payment_code }}');this.textContent='Tersalin ✓'">Salin Kode</button>
                <p style="color:var(--muted);font-size:.8rem;margin-top:12px">Transfer tepat <strong>{{ rupiah($o->total_amount) }}</strong> ke nomor VA di atas. (Simulasi)</p>
            </div>
        @elseif($isQris)
            <div style="background:var(--cream);border-radius:16px;padding:22px;margin-bottom:18px">
                <p style="color:var(--muted);font-size:.85rem;margin-bottom:12px">Scan QRIS untuk membayar <strong>{{ rupiah($o->total_amount) }}</strong></p>
                <div id="qrcode" style="display:flex;justify-content:center"></div>
                <p style="color:var(--muted);font-size:.8rem;margin-top:12px">Gunakan aplikasi e-wallet / m-banking apa pun. (Simulasi)</p>
            </div>
        @endif

        <div style="text-align:left;background:var(--cream);border-radius:16px;padding:20px;margin-bottom:18px">
            <div class="spec-row"><span>ID Pesanan</span><span>EVW-{{ str_pad($o->order_id,5,'0',STR_PAD_LEFT) }}</span></div>
            <div class="spec-row"><span>Metode</span><span>{{ $labels[$method] ?? $method }}{{ $o->payment_channel && $method!=='qris' ? ' · '.$o->payment_channel : '' }}</span></div>
            <div class="spec-row"><span>Status Bayar</span><span style="text-transform:capitalize;font-weight:700;color:{{ $paid?'var(--forest)':'var(--bark)' }}">{{ $paid?'Lunas':'Menunggu' }}</span></div>
            <div class="spec-row"><span>Status Pengiriman</span><span style="text-transform:capitalize">{{ $o->shipping_status }}</span></div>
            <div class="spec-row"><span>EverPoints</span><span>+{{ (int)$o->points_earned }}</span></div>
        </div>

        <div style="text-align:left;background:var(--cream);border-radius:16px;padding:20px;margin-bottom:18px">
            @foreach($items as $it)
                <div style="display:flex;gap:12px;align-items:center;margin-bottom:10px">
                    <img src="{{ item_image_url($it->item->image ?? null) }}" style="width:46px;height:46px;border-radius:10px;object-fit:cover">
                    <span style="font-size:.9rem">{{ $it->item->item_name ?? '-' }}</span>
                    <strong style="margin-left:auto;font-size:.85rem">{{ rupiah($it->unit_price) }}</strong>
                </div>
            @endforeach
            <hr style="border:none;border-top:1px solid rgba(122,94,58,.14);margin:10px 0">
            <div class="spec-row"><span>Subtotal</span><span>{{ rupiah($subtotal) }}</span></div>
            <div class="spec-row"><span>Ongkos Kirim</span><span>{{ rupiah($o->shipping_fee) }}</span></div>
            <div class="spec-row"><span>Biaya Layanan</span><span>{{ rupiah($o->service_fee) }}</span></div>
            <div class="spec-row"><span><strong>Total</strong></span><span><strong style="color:var(--bark)">{{ rupiah($o->total_amount) }}</strong></span></div>
        </div>

        <div style="text-align:left;background:var(--cream);border-radius:16px;padding:16px 20px;margin-bottom:20px">
            <p style="color:var(--muted);font-size:.8rem;margin-bottom:4px">Dikirim ke:</p>
            <p style="color:var(--text);font-size:.9rem">{{ $o->shipping_address }}</p>
        </div>

        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('orders') }}">Lihat Riwayat Pesanan</a>
            <a class="btn btn-outline" href="{{ route('everstyle') }}">Lanjut Belanja</a>
        </div>
    </div>
</main>
@endsection
@section('scripts')
@if($isQris)
<script src="{{ asset('assets/js/qrcode.min.js') }}"></script>
<script>
    new QRCode(document.getElementById("qrcode"), {
        text: @json($qrPayload), width: 200, height: 200,
        colorDark: "#2d4a2d", colorLight: "#f5f0e8"
    });
</script>
@endif
@endsection