@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>
    <p class="subtitle">Masuk ke akun EverWear untuk melanjutkan.</p>

    @if (session('error'))
        <div class="flash error" style="width:100%;margin:0 0 14px">{{ session('error') }}</div>
    @endif

    <div class="flash info" style="width:100%;margin:0 0 16px">
        <strong>Akun demo:</strong> putri@everwear.id &nbsp;|&nbsp; password: <strong>password</strong>
    </div>

    <form method="post" action="{{ route('login.post') }}">
        @csrf
        <div class="field">
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}">
        </div>
        <div class="field">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password">
        </div>
        <button class="btn btn-primary btn-block" type="submit">Login</button>
    </form>

    <p class="auth-switch">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
@endsection