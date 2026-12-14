@extends('layouts.admin')

@section('title', 'Dashboard')
@section('eyebrow', 'Javanese Bites · Admin Workspace')
@section('heading', 'Dashboard Overview')
@section('description', 'Pantau dan kelola seluruh informasi kuliner Nusantara melalui satu pusat kendali.')

@section('content')

    {{-- WELCOME HERO --}}
    <section class="welcome-card">
        <div class="welcome-content">
            <span class="welcome-tag">ADMINISTRATOR WORKSPACE</span>

            <h2>
                Selamat datang kembali,<br>
                {{ auth()->user()->name }}!
            </h2>

            <p>
                Saatnya mengelola kekayaan kuliner Jawa dan menjaga
                setiap cerita di balik hidangan tetap hidup.
            </p>

            <a href="{{ route('kuliner.index') }}" class="welcome-button">
                Kelola Kuliner
                <span>→</span>
            </a>
        </div>

        <div class="welcome-decoration" aria-hidden="true">
            <div class="decoration-circle circle-one"></div>
            <div class="decoration-circle circle-two"></div>
            <div class="decoration-icon">✦</div>
            <span class="decoration-text">JAVANESE<br>BITES</span>
        </div>
    </section>

    {{-- STATISTICS --}}
    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <span class="section-eyebrow">OVERVIEW</span>
                <h2>Ringkasan Website</h2>
                <p>Informasi jumlah data yang tersimpan dalam sistem.</p>
            </div>
        </div>

        <div class="stats-grid">

            <article class="stat-card stat-blue">
                <div class="stat-top">
                    <span class="stat-icon">🍲</span>
                    <span class="stat-label">KATALOG</span>
                </div>
                <span class="stat-title">Total Kuliner</span>
                <strong>{{ number_format($stats['culinary']) }}</strong>
                <small>Data kuliner tersimpan</small>
            </article>

            <article class="stat-card stat-mint">
                <div class="stat-top">
                    <span class="stat-icon">📍</span>
                    <span class="stat-label">WILAYAH</span>
                </div>
                <span class="stat-title">Total Daerah</span>
                <strong>{{ number_format($stats['regions']) }}</strong>
                <small>Kota dan kabupaten</small>
            </article>

            <article class="stat-card stat-gold">
                <div class="stat-top">
                    <span class="stat-icon">🏪</span>
                    <span class="stat-label">TEMPAT</span>
                </div>
                <span class="stat-title">Rekomendasi Tempat</span>
                <strong>{{ number_format($stats['places']) }}</strong>
                <small>Kurasi tempat kuliner</small>
            </article>

            <article class="stat-card stat-purple">
                <div class="stat-top">
                    <span class="stat-icon">👥</span>
                    <span class="stat-label">AKUN</span>
                </div>
                <span class="stat-title">Total Pengguna</span>
                <strong>{{ number_format($stats['users']) }}</strong>
                <small>Seluruh akun terdaftar</small>
            </article>

        </div>
    </section>


{{-- ANALISIS KULINER TERPOPULER --}}
<section class="dashboard-section popularity-section">

    <div class="section-heading">
        <div>
            <span class="section-eyebrow">POPULARITY ANALYTICS</span>
            <h2>Analisis Kuliner Terpopuler</h2>
            <p>Perbandingan jumlah favorit kuliner pengunjung.</p>
        </div>
    </div>

    <div class="popularity-card">

        <div class="popularity-header">
            <div>
                <h3>Top 10 Kuliner Terpopuler</h3>
                <p>Diurutkan berdasarkan jumlah favorit terbanyak.</p>
            </div>
            <span class="popularity-badge">TOP 10</span>
        </div>

        @if(isset($topKuliners) && $topKuliners->isNotEmpty())

            @php
                $maxFavorit = max(1, (int) $topKuliners->max('jumlah_favorit'));
            @endphp

            <div class="popularity-chart">

                @foreach($topKuliners as $index => $kuliner)
                    <div class="popularity-row">

                        <div class="popularity-name">
                            <span class="popularity-rank">
                                {{ $index + 1 }}
                            </span>

                            <span>{{ $kuliner->nama_kuliner }}</span>
                        </div>

                        <div class="popularity-bar-area">
                            <div class="popularity-track">
                                <div
                                    class="popularity-bar"
                                    style="width: {{ ((int) $kuliner->jumlah_favorit / $maxFavorit) * 100 }}%"
                                ></div>
                            </div>

                            <strong>
                                {{ number_format($kuliner->jumlah_favorit) }}
                            </strong>
                        </div>

                    </div>
                @endforeach

            </div>

        @else

            <div class="popularity-empty">
                <span>📊</span>
                <h3>Data popularitas belum tersedia</h3>
                <p>
                    Diagram akan menampilkan 10 kuliner dengan favorit
                    terbanyak setelah data popularitas tersedia.
                </p>
            </div>

        @endif

    </div>

    {{-- TABEL KULINER SELAIN TOP 10 --}}
    <div class="popularity-card other-culinary-card">

        <div class="popularity-header">
            <div>
                <h3>Kuliner Lainnya</h3>
                <p>Daftar kuliner di luar 10 peringkat teratas.</p>
            </div>
            <span class="other-badge">PERINGKAT 11+</span>
        </div>

        @if(isset($otherKuliners) && $otherKuliners->isNotEmpty())

            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Kuliner</th>
                            <th>Jumlah Favorit</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($otherKuliners as $index => $kuliner)
                            <tr>
                                <td>{{ $index + 11 }}</td>
                                <td>
                                    <strong>{{ $kuliner->nama_kuliner }}</strong>
                                </td>
                                <td>
                                    {{ number_format($kuliner->jumlah_favorit) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <div class="popularity-empty compact-empty">
                <p>Data kuliner lainnya belum tersedia untuk ditampilkan.</p>
            </div>

        @endif

    </div>

</section>

    {{-- QUICK MANAGEMENT --}}
    <section class="dashboard-section">
        <div class="section-heading">
            <div>
                <span class="section-eyebrow">MANAGEMENT CENTER</span>
                <h2>Pusat Pengelolaan</h2>
                <p>Pilih bagian yang ingin kamu kelola.</p>
            </div>
        </div>

        <div class="quick-grid">

            <a class="quick-card" href="{{ route('kuliner.index') }}">
                <span class="quick-icon">🍜</span>
                <span class="quick-number">01</span>
                <h3>Data Kuliner</h3>
                <p>Kelola informasi, deskripsi, foto, dan sejarah kuliner.</p>
                <span class="quick-arrow">→</span>
            </a>

            <a class="quick-card" href="{{ route('resep.index') }}">
                <span class="quick-icon">📖</span>
                <span class="quick-number">02</span>
                <h3>Data Resep</h3>
                <p>Kelola bahan, waktu memasak, dan langkah pembuatan.</p>
                <span class="quick-arrow">→</span>
            </a>

            <a class="quick-card" href="{{ route('kategori.index') }}">
                <span class="quick-icon">🗂️</span>
                <span class="quick-number">03</span>
                <h3>Kategori</h3>
                <p>Atur kategori makanan, minuman, dan jajanan.</p>
                <span class="quick-arrow">→</span>
            </a>

            <a class="quick-card" href="{{ route('daerah.index') }}">
                <span class="quick-icon">📍</span>
                <span class="quick-number">04</span>
                <h3>Kota & Kabupaten</h3>
                <p>Kelola daerah asal kuliner beserta informasinya.</p>
                <span class="quick-arrow">→</span>
            </a>

            <a class="quick-card" href="{{ route('provinsi.index') }}">
                <span class="quick-icon">🗺️</span>
                <span class="quick-number">05</span>
                <h3>Provinsi</h3>
                <p>Atur data provinsi yang terhubung dengan daerah.</p>
                <span class="quick-arrow">→</span>
            </a>

            <a class="quick-card" href="{{ route('ulasan.index') }}">
                <span class="quick-icon">⭐</span>
                <span class="quick-number">06</span>
                <h3>Ulasan</h3>
                <p>Pantau dan kelola ulasan dari pengguna website.</p>
                <span class="quick-arrow">→</span>
            </a>

            <a class="quick-card" href="{{ route('users.index') }}">
                <span class="quick-icon">👤</span>
                <span class="quick-number">07</span>
                <h3>Pengguna</h3>
                <p>Kelola akun pengguna dan hak akses administrator.</p>
                <span class="quick-arrow">→</span>
            </a>

            <a class="quick-card" href="{{ route('admin.class-payments.index') }}">
                <span class="quick-icon">💳</span>
                <span class="quick-number">08</span>
                <h3>Verifikasi Pembayaran</h3>
                <p>Periksa bukti pembayaran kelas memasak.</p>
                <span class="quick-arrow">→</span>
            </a>

            <a class="quick-card" href="{{ route('profile.edit') }}">
                <span class="quick-icon">⚙️</span>
                <span class="quick-number">09</span>
                <h3>Pengaturan</h3>
                <p>Kelola informasi profil administrator.</p>
                <span class="quick-arrow">→</span>
            </a>

        </div>
    </section>

@endsection
