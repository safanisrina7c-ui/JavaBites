<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3B2118">
    <title>@yield('title', 'Admin') — Javanese Bites</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('dashboard') }}">
                <span class="brand-mark" aria-hidden="true">JB</span>
                <span class="brand-name">Javanese Bites<span>Admin workspace</span></span>
            </a>
            <span class="nav-label">Menu utama</span>
            <nav class="side-nav" aria-label="Navigasi admin">
                <a class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="side-icon">01</span>Dashboard</a>
                <a class="side-link {{ request()->routeIs('kuliner.*') ? 'active' : '' }}" href="{{ route('kuliner.index') }}"><span class="side-icon">02</span>Kuliner</a>
                <a class="side-link {{ request()->routeIs('resep.*') ? 'active' : '' }}" href="{{ route('resep.index') }}"><span class="side-icon">03</span>Resep</a>
                <a class="side-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}"><span class="side-icon">04</span>Kategori</a>
                <a class="side-link {{ request()->routeIs('daerah.*') ? 'active' : '' }}" href="{{ route('daerah.index') }}"><span class="side-icon">05</span>Daerah</a>
                <a class="side-link {{ request()->routeIs('provinsi.*') ? 'active' : '' }}" href="{{ route('provinsi.index') }}"><span class="side-icon">06</span>Provinsi</a>
                <a class="side-link {{ request()->routeIs('ulasan.*') ? 'active' : '' }}" href="{{ route('ulasan.index') }}"><span class="side-icon">07</span>Ulasan</a>
               <a class="side-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <span class="side-icon">08</span>Pengguna
                </a>

                <a class="side-link {{ request()->routeIs('admin.class-payments.*') ? 'active' : '' }}"
                href="{{ route('admin.class-payments.index') }}">
                    <span class="side-icon">09</span>Verifikasi Pembayaran
                </a>
                <a class="side-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <span class="side-icon">10</span>Pengaturan
                </a>
                <a class="side-link" href="{{ url('/restoran.html') }}"><span class="side-icon">↗</span>Tempat kuliner (kurasi)</a>
            </nav>
            <div class="sidebar-bottom">
                <div class="admin-user">
                    <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div>
                        <div class="user-name">{{ auth()->user()->name }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="logout-button" type="submit">Keluar dari admin</button>
                </form>
            </div>
        </aside>
        <div class="workspace">
            <header class="topbar">
                <div class="breadcrumb">Javanese Bites <span aria-hidden="true">/</span> <strong>Admin</strong></div>
                <a class="site-link" href="/">Lihat halaman utama <span aria-hidden="true">→</span></a>
            </header>
            <main class="page-content">
                <div class="page-heading">
                    <div>
                        <span class="eyebrow">@yield('eyebrow', 'Panel admin')</span>
                        <h1>@yield('heading', 'Dashboard')</h1>
                        @hasSection('description')
                            <p>@yield('description')</p>
                        @endif
                    </div>
                    @hasSection('header_action')
                        <div class="header-action">@yield('header_action')</div>
                    @endif
                </div>
                @if (session('success'))
                    <div class="notice notice-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="notice notice-error">
                        <strong>Periksa kembali data yang dimasukkan.</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <script src="{{ asset('Java-Script/title-reveal.js') }}"></script>
</body>
</html>
