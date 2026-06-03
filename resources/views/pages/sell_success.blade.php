@extends('layouts.app')
@section('title', 'Verifikasi Produk')
@section('content')
@php $page = 'everstyle'; @endphp
<main class="container">
    <h1 class="page-title">Verifikasi Produk</h1>
    <p class="page-subtitle">Produk berhasil diajukan dan sedang menunggu pengecekan kurator EverWear.</p>

    <div class="panel">
        <div style="display:flex;gap:20px;align-items:center;background:var(--cream);border-radius:18px;padding:22px;margin-bottom:24px">
            <div style="font-size:2.4rem">⏳</div>
            <div>
                <h2 style="font-family:'Playfair Display',serif;color:var(--forest)">Menunggu Verifikasi</h2>
                <p style="color:var(--muted)">Tim kurator akan memeriksa foto, kategori, kondisi, dan kelayakan produk sebelum ditampilkan di katalog.</p>
            </div>
        </div>

        <div class="steps">
            <div class="step"><div class="num">1</div><h3>Produk Diajukan</h3><p>Data berhasil dikirim.</p></div>
            <div class="step"><div class="num">2</div><h3>Pengecekan Kurator</h3><p>Foto & detail diperiksa.</p></div>
            <div class="step"><div class="num">3</div><h3>Keputusan</h3><p>Diterima atau diperbaiki.</p></div>
            <div class="step"><div class="num">4</div><h3>Tampil di Katalog</h3><p>Produk aktif & terlihat.</p></div>
        </div>

        <div class="detail-wrap">
            <div class="panel" style="background:var(--cream)">
                <h3 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:14px">Ringkasan Produk</h3>
                <div style="display:flex;gap:18px;align-items:center">
                    <img src="{{ item_image_url($it->image) }}" style="width:120px;height:120px;border-radius:16px;object-fit:cover">
                    <div>
                        <h4 style="color:var(--forest);font-size:1.2rem">{{ $it->item_name }}</h4>
                        <p style="color:var(--muted);line-height:1.6">Kategori: {{ $it->category }}<br>Ukuran: {{ $it->size }}<br>Kondisi: {{ $it->condition_level }}</p>
                        <span class="badge-pill badge-pending" style="margin-top:10px">Status: Pending</span>
                    </div>
                </div>
            </div>
            <div class="panel" style="background:var(--cream)">
                <h3 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:14px">Detail Pengajuan</h3>
                <div class="spec-row"><span>ID Pengajuan</span><span>EVS-{{ str_pad($it->item_id,4,'0',STR_PAD_LEFT) }}</span></div>
                <div class="spec-row"><span>Estimasi Verifikasi</span><span>1–2 Hari</span></div>
                <div class="spec-row"><span>Status</span><span>Menunggu</span></div>
                <div class="spec-row"><span>Harga</span><span>{{ $it->type==='rent' ? rupiah($it->rent_price_per_day).'/hari' : rupiah($it->price) }}</span></div>
            </div>
        </div>

        <div style="display:flex;gap:14px;justify-content:center;margin-top:28px;flex-wrap:wrap">
            <a class="btn btn-primary" href="{{ route('sell.approve', $it->item_id) }}">✓ Simulasi: Setujui (Kurator)</a>
            <a class="btn btn-outline" href="{{ route('everstyle') }}">Kembali ke EverStyle</a>
        </div>
        <p style="text-align:center;color:var(--muted);font-size:.8rem;margin-top:12px">
            Tombol simulasi ini menggantikan peran admin/kurator agar alur bisa kamu coba langsung.
        </p>
    </div>
</main>
@endsection