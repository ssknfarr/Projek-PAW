@extends('layouts.app')
@section('title', 'Notifikasi')
@section('content')
@php $page = 'notifications'; @endphp
<main class="container">
    <h1 class="page-title">Notifikasi</h1>
    <p class="page-subtitle">Pembaruan terbaru terkait aktivitas akunmu.</p>
    <div style="max-width:760px;margin:auto;display:grid;gap:12px">
        @forelse($notifs as $n)
            <div class="panel" style="padding:16px;display:flex;gap:14px;align-items:flex-start">
                <div style="font-size:1.4rem">{{ $n->type==='success'?'✅':($n->type==='points'?'⭐':'🔔') }}</div>
                <div>
                    <strong style="color:var(--forest)">{{ $n->title }}</strong>
                    <p style="color:var(--text);margin-top:4px">{{ $n->message }}</p>
                    <span style="color:var(--muted);font-size:.78rem">{{ $n->created_at }}</span>
                </div>
            </div>
        @empty
            <div class="empty"><div class="ico">🔔</div><p>Belum ada notifikasi.</p></div>
        @endforelse
    </div>
</main>
@endsection