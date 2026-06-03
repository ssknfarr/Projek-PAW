@extends('layouts.app')
@section('title', 'EverCare')
@section('content')
@php $page = 'evercare'; @endphp
<main class="container">
    <h1 class="page-title">EverCare</h1>
    <p class="page-subtitle">Kirim pakaian yang sudah tidak layak jual untuk didaur ulang dan dapatkan EverPoints.</p>

    <div class="steps">
        <div class="step"><div class="num">1</div><h3>Isi Formulir</h3><p>Jenis & jumlah pakaian.</p></div>
        <div class="step"><div class="num">2</div><h3>Estimasi Poin</h3><p>Sistem menghitung EverPoints.</p></div>
        <div class="step"><div class="num">3</div><h3>Penjemputan</h3><p>Kurir menjemput pakaian.</p></div>
        <div class="step"><div class="num">4</div><h3>Poin Masuk</h3><p>EverPoints ditambahkan.</p></div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:26px;align-items:start">
        <form method="post" action="{{ route('evercare.store') }}" class="panel">
            @csrf
            <h2 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:14px">Formulir Daur Ulang</h2>
            <div class="field"><label>Jumlah Pakaian</label>
                <input type="number" name="item_count" min="1" value="{{ old('item_count', 1) }}" oninput="estimate()" id="cnt"></div>
            <div class="field"><label>Jenis Pakaian</label>
                <input name="item_type" placeholder="Contoh: kaos, celana, jaket rusak" value="{{ old('item_type') }}"></div>
            <div class="field"><label>Alamat Penjemputan</label>
                <textarea name="pickup_address" placeholder="Alamat lengkap penjemputan...">{{ old('pickup_address', auth()->user()->address) }}</textarea></div>
            <div class="field"><label>Tanggal Penjemputan</label>
                <input type="date" name="scheduled_pickup" min="{{ date('Y-m-d') }}" value="{{ old('scheduled_pickup', date('Y-m-d', strtotime('+1 day'))) }}"></div>
            <div class="flash info" style="width:100%;margin:6px 0 16px">
                Estimasi EverPoints: <strong id="est">15</strong> (15 poin per pakaian)
            </div>
            <button class="btn btn-primary btn-block" type="submit">Ajukan Daur Ulang</button>
        </form>

        <div class="panel">
            <h2 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:14px">Riwayat Pengajuan</h2>
            @forelse($history as $h)
                <div style="background:var(--cream);border-radius:14px;padding:14px;margin-bottom:10px">
                    <div style="display:flex;justify-content:space-between">
                        <strong style="color:var(--forest)">{{ $h->item_type }} ({{ (int)$h->item_count }})</strong>
                        <span class="badge-pill badge-active">+{{ (int)$h->points_awarded }} poin</span>
                    </div>
                    <p style="color:var(--muted);font-size:.82rem;margin-top:6px">Jemput: {{ $h->scheduled_pickup }} · Status: {{ $h->status }}</p>
                </div>
            @empty
                <p style="color:var(--muted)">Belum ada pengajuan daur ulang.</p>
            @endforelse
        </div>
    </div>
</main>
@endsection
@section('scripts')
<script>
function estimate(){
    const c = Math.max(1, parseInt(document.getElementById('cnt').value)||1);
    document.getElementById('est').textContent = c*15;
}
</script>
@endsection