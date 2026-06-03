<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EverWear')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>
    <div class="logo-top">Ever<span>Wear</span></div>
    <div class="auth-wrap">
        <div class="auth-card">
            @yield('content')
        </div>
    </div>
</body>
</html>