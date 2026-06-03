@extends('layouts.auth')
@section('title', 'Daftar')
@section('content')
    <h2>Sign Up</h2>
    <p class="subtitle">Buat akun EverWear untuk mulai menggunakan layanan.</p>

    @if($errors->any())
        @foreach($errors->all() as $err)
            <div class="flash error" style="width:100%;margin:0 0 14px">{{ $err }}</div>
        @endforeach
    @endif

    <form method="post" action="{{ route('register.post') }}">
        @csrf
        <div class="field"><label>Nama</label>
            <input type="text" name="full_name" placeholder="Masukkan nama" value="{{ old('full_name') }}"></div>
        <div class="field"><label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}"></div>
        <div class="field"><label>Password</label>
            <input type="password" name="password" placeholder="Minimal 8 karakter"></div>
        <button class="btn btn-primary btn-block" type="submit">Sign Up</button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
@endsection