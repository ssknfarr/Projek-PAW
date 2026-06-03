@extends('layouts.app')
@section('title', 'Sewa '.$it->item_name)
@section('content')
@php $page = 'everrent'; @endphp
<main class="container">
    <h1 class="page-title">Sewa Pakaian</h1>
    <p class="page-subtitle">Tentukan tanggal penyewaan dan selesaikan pembayaran.</p>

    <div class="detail-wrap">
        <div><img class="detail-img" src="{{ item_image_url($it->image) }}" alt="{{ $it->item_name }}"></div>
        <form method="post" action="{{ route('rent.process', $it->item_id) }}" class="panel">
            @csrf
            <h2 style="font-family:'Playfair Display',serif;color:var(--forest)">{{ $it->item_name }}</h2>
            <p style="color:var(--muted);margin-bottom:6px">{{ $it->category }} · {{ $it->size }} · {{ $it->condition_level }}</p>
            <div class="detail-price">{{ rupiah($it->rent_price_per_day) }} <small style="font-size:1rem;color:var(--muted)">/hari</small></div>

            <div class="form-grid">
                <div class="field"><label>Tanggal Mulai</label>
                    <input type="date" name="start_date" min="{{ date('Y-m-d') }}" value="{{ old('start_date', date('Y-m-d')) }}"></div>
                <div class="field"><label>Tanggal Selesai</label>
                    <input type="date" name="end_date" min="{{ date('Y-m-d') }}" value="{{ old('end_date', date('Y-m-d', strtotime('+2 days'))) }}"></div>
            </div>

            <div class="field"><label>Metode Pembayaran</label>
                <select name="method">
                    <option value="">Pilih metode</option>
                    <option value="wallet">Saldo Dompet ({{ rupiah(auth()->user()->wallet_balance) }})</option>
                    <option value="transfer">Transfer Bank</option>
                    <option value="ewallet">E-Wallet</option>
                    <option value="cod">COD</option>
                </select>
            </div>

            <div class="flash info" style="width:100%;margin:6px 0 16px">
                Total dihitung otomatis: <strong>(jumlah hari) × {{ rupiah($it->rent_price_per_day) }}</strong>.
            </div>

            <button class="btn btn-primary btn-block" type="submit">Booking & Bayar</button>
        </form>
    </div>
</main>
@endsection