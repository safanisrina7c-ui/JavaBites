<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3B2118">
    <meta name="description" content="Welcome to Javanese Bites — jelajahi rasa, cerita, dan budaya Jawa.">
    <title>Welcome — Javanese Bites</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>
    <main class="welcome-page">
        <div class="welcome-pattern" aria-hidden="true"></div>
        <section class="welcome-content" aria-labelledby="welcome-title">
            <img class="welcome-logo" src="{{ asset('Logo/logo javanese bites.jpeg') }}" alt="Logo Javanese Bites">
            <p class="welcome-kicker">Welcome to Javanese Bites</p>
            <h1 id="welcome-title">Javanese <em>Bites</em></h1>
            <p class="welcome-slogan">Rasa, Cerita, dan Budaya Jawa</p>
            <p class="welcome-description">Jelajahi kekayaan kuliner Jawa, temukan resep autentik, dan kenali cerita di balik setiap hidangan.</p>
            <a class="welcome-button" href="{{ url('/beranda.html') }}">Mulai Jelajah <span aria-hidden="true">→</span></a>
        </section>
        <span class="welcome-footnote">MERAYAKAN WARISAN RASA TANAH JAWA</span>
    </main>
    <script src="{{ asset('Java-Script/title-reveal.js') }}"></script>
</body>
</html>
