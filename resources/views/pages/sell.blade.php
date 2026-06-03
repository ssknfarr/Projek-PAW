@extends('layouts.app')
@section('title', 'Jual Pakaian')
@section('content')
@php $page = 'everstyle'; @endphp
<main class="container">
    <h1 class="page-title">Jual Pakaian</h1>
    <p class="page-subtitle">Unggah pakaian preloved kamu untuk diverifikasi sebelum tampil di katalog EverStyle.</p>

    @if($errors->any())
        @foreach($errors->all() as $err)
            <div class="flash error" style="margin:0 auto 14px">{{ $err }}</div>
        @endforeach
    @endif

    <form method="post" action="{{ route('sell.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="detail-wrap">
            <div class="panel">
                <label class="upload-box" for="foto">
                    <input type="file" id="foto" name="foto" accept="image/*">
                    <div id="uploadContent">
                        <div style="font-size:3rem">☁️</div>
                        <h3 style="color:var(--forest)">Unggah Foto Pakaian</h3>
                        <p>Klik untuk memilih gambar produk</p>
                    </div>
                    <img id="preview" alt="Preview">
                </label>
                <p style="margin-top:14px;font-size:.82rem;color:var(--muted)">
                    Gunakan foto yang jelas dan terang. Maks 5MB. Jika tidak diunggah, sistem memakai gambar placeholder.
                </p>
                <div class="flash info" style="width:100%;margin-top:14px">
                    <strong>Catatan:</strong> Produk akan melewati verifikasi kurator sebelum tampil di katalog.
                </div>
            </div>

            <div class="panel" style="background:var(--warm)">
                <h2 style="font-family:'Playfair Display',serif;color:var(--forest);margin-bottom:6px">Informasi Produk</h2>
                <p style="color:#5f5141;margin-bottom:18px;font-size:.9rem">Lengkapi detail pakaian agar pembeli lebih mudah memahami kondisi produk.</p>

                <div class="form-grid">
                    <div class="field"><label>Nama Produk</label>
                        <input name="item_name" placeholder="Contoh: Kemeja Flanel Vintage" value="{{ old('item_name') }}"></div>
                    <div class="field"><label>Kategori</label>
                        <select name="category">
                            @foreach(['Pilih Kategori','Atasan','Bawahan','Outer','Dress','Aksesoris'] as $o)
                                <option {{ old('category')===$o ? 'selected' : '' }}>{{ $o }}</option>
                            @endforeach
                        </select></div>
                    <div class="field"><label>Ukuran</label>
                        <select name="size">
                            @foreach(['XS','S','M','L','XL','All Size'] as $o)<option>{{ $o }}</option>@endforeach
                        </select></div>
                    <div class="field"><label>Kondisi</label>
                        <select name="condition_level">
                            @foreach(['Seperti Baru','Sangat Baik','Baik','Cukup'] as $o)<option>{{ $o }}</option>@endforeach
                        </select></div>
                    <div class="field"><label>Tipe Layanan</label>
                        <select name="type" id="typeSel" onchange="togglePrice()">
                            <option value="sell">Jual</option>
                            <option value="rent">Sewa</option>
                        </select></div>
                    <div class="field" id="priceField"><label>Harga Jual (Rp)</label>
                        <input type="number" name="price" placeholder="85000" value="{{ old('price') }}"></div>
                    <div class="field" id="rentField" style="display:none"><label>Harga Sewa /hari (Rp)</label>
                        <input type="number" name="rent_price" placeholder="15000" value="{{ old('rent_price') }}"></div>
                    <div class="field"><label>Brand (opsional)</label>
                        <input name="brand" placeholder="Opsional" value="{{ old('brand') }}"></div>
                    <div class="field full"><label>Deskripsi Produk</label>
                        <textarea name="description" placeholder="Bahan, warna, kekurangan, alasan dijual...">{{ old('description') }}</textarea></div>
                </div>

                <div style="display:flex;gap:12px;margin-top:18px">
                    <a class="btn btn-outline" href="{{ route('everstyle') }}" style="flex:1">Batal</a>
                    <button class="btn btn-primary" type="submit" style="flex:1">Ajukan Verifikasi</button>
                </div>
            </div>
        </div>
    </form>
</main>
@endsection
@section('scripts')
<script>
const foto = document.getElementById('foto');
const preview = document.getElementById('preview');
const uc = document.getElementById('uploadContent');
foto.addEventListener('change', function(){
    const file = this.files[0];
    if(file){
        const r = new FileReader();
        r.onload = e => { preview.src=e.target.result; preview.style.display='block'; uc.style.display='none'; };
        r.readAsDataURL(file);
    }
});
function togglePrice(){
    const t = document.getElementById('typeSel').value;
    document.getElementById('priceField').style.display = t==='sell'?'block':'none';
    document.getElementById('rentField').style.display = t==='rent'?'block':'none';
}
</script>
@endsection