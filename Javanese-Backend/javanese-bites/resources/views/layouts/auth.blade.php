<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#EAF5FA">

    <title>@yield('title') — Javanese Bites</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body class="{{ request()->is('user/login') ? 'user-login-page' : 'admin-login-page' }}">

    @if (request()->is('user/login'))
        <div class="snack-rain" aria-hidden="true">
            <span>🍡</span>
            <span>🥮</span>
            <span>🍘</span>
            <span>🍥</span>
            <span>🍡</span>
            <span>🥥</span>
            <span>🍘</span>
            <span>🍥</span>
            <span>🥮</span>
            <span>🍡</span>
            <span>🥥</span>
            <span>🍘</span>
        </div>
    @endif

    <main class="auth-container">

        <div class="auth-brand">
            <span class="brand-mark">JB</span>
            <span>
                Javanese Bites
                <small>Rasa dan cerita tanah Jawa</small>
            </span>
        </div>

        <div class="auth-panel">
            @yield('auth_content')
        </div>

    </main>

    <script src="{{ asset('Java-Script/title-reveal.js') }}"></script>
</body>
</html>
