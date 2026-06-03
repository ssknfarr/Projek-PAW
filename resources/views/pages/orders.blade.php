@extends('layouts.app')
@section('title', 'Riwayat Pesanan')
@section('content')
@php
    $page = 'orders';
    $trackLabel = ['diproses'=>'Diproses','dikemas'=>'Dikemas','dikirim'=>'Dikirim','diterima'=>'Diterima'];
@endphp
<main class="container">
    <h1 class="page-title">Riwayat Pesanan</h1>
    <p class="page-subtitle">Lacak status pesanan kamu dari diproses hingga diterima.</p>

    @if($orders->isEmpty())
        <div class="empty"><div class="ico">🧾</div><p>Belum ada transaksi.</p>
            <a class="btn btn-primary" href="{{ route('everstyle') }}" style="margin-top:14px">Mulai Belanja</a></div>
    @else
        <div style="display:grid;gap:18px;max-width:860px;margin:auto">
        @foreach($orders as $o)
            @php
                $paid   = ($o->payment_status==='paid');
                $ship   = $o->shipping_status ?: 'diproses';
                $curIdx = array_search($ship, $flow); if($curIdx===false) $curIdx=0;
                $isRent = ($o->order_type==='rent');
            @endphp
            <div class="panel" style="padding:20px">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px">
                    <div>
                        <strong style="color:var(--forest)">EVW-{{ str_pad($o->order_id,5,'0',STR_PAD_LEFT) }}</strong>
                        <span style="color:var(--muted);font-size:.85rem"> · {{ \Carbon\Carbon::parse($o->created_at)->format('d M Y, H:i') }}</span>
                    </div>
                    <div style="display:flex;gap:8px;align-items:center">
                        <span class="badge-pill {{ $paid?'badge-active':'badge-pending' }}">{{ $paid?'Lunas':'Belum Bayar' }}</span>
                        <span class="badge-pill badge-active">{{ $isRent?'Sewa':'Beli' }}</span>
                    </div>
                </div>

                <div style="display:grid;gap:8px;margin-bottom:14px">
                    @foreach($itemsByOrder[$o->order_id] as $it)
                        <div style="display:flex;gap:12px;align-items:center">
                            <img src="{{ item_image_url($it->item->image ?? null) }}" style="width:42px;height:42px;border-radius:8px;object-fit:cover">
                            <span style="flex:1;font-size:.9rem">{{ $it->item->item_name ?? '-' }}</span>
                            <strong style="font-size:.85rem">{{ rupiah($it->unit_price) }}</strong>
                        </div>
                    @endforeach
                </div>

                @unless($isRent)
                <div style="display:flex;align-items:center;margin:18px 0 8px">
                    @foreach($flow as $k => $st)
                        @php $done = $k <= $curIdx; @endphp
                        <div style="display:flex;flex-direction:column;align-items:center;flex:1;position:relative">
                            <div style="width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.85rem;font-weight:700;z-index:2;background:{{ $done?'var(--forest)':'var(--parchment)' }};color:{{ $done?'white':'var(--muted)' }}">
                                {{ $done?'✓':($k+1) }}
                            </div>
                            <span style="font-size:.72rem;margin-top:6px;color:{{ $done?'var(--forest)':'var(--muted)' }};text-align:center">{{ $trackLabel[$st] ?? ucfirst($st) }}</span>
                            @if($k < count($flow)-1)
                                <div style="position:absolute;top:15px;left:50%;width:100%;height:3px;z-index:1;background:{{ $k<$curIdx?'var(--forest)':'var(--parchment)' }}"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @endunless

                <hr style="border:none;border-top:1px solid rgba(122,94,58,.14);margin:14px 0">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
                    <div>
                        <span style="color:var(--muted);font-size:.85rem">Total</span>
                        <strong style="color:var(--bark);margin-left:8px">{{ rupiah($o->total_amount) }}</strong>
                        <span style="color:var(--muted);font-size:.8rem">· +{{ (int)$o->points_earned }} poin</span>
                    </div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                        <a class="btn btn-outline" style="padding:8px 14px;font-size:.84rem" href="{{ route('payment.success', $o->order_id) }}">Detail</a>
                        @if(!$paid)
                            <a class="btn btn-primary" style="padding:8px 14px;font-size:.84rem" href="{{ route('orders.pay', $o->order_id) }}">Bayar Sekarang</a>
                        @elseif(!$isRent && $ship!=='diterima')
                            @if($ship==='dikirim')
                                <a class="btn btn-primary" style="padding:8px 14px;font-size:.84rem" href="{{ route('orders.advance', $o->order_id) }}">Pesanan Diterima</a>
                            @else
                                <a class="btn btn-outline" style="padding:8px 14px;font-size:.84rem" href="{{ route('orders.advance', $o->order_id) }}">Perbarui Status</a>
                            @endif
                        @elseif(!$isRent && $ship==='diterima')
                            <span class="badge-pill badge-active">Selesai ✓</span>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
        </div>
    @endif
</main>
@endsection