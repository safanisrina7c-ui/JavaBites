@extends('layouts.admin')

@section('title', 'Review Studio')
@section('eyebrow', 'Community voice / Review studio')
@section('heading', 'Suara Penikmat Kuliner')
@section('description', 'Setiap rasa punya cerita. Dengarkan pengalaman mereka.')

@section('header_action')
    <a class="button" href="{{ route('ulasan.create') }}">+ Tulis Ulasan</a>
@endsection

@section('content')

@php
    $totalUlasan = $ulasans->count();
    $rataRating = $totalUlasan > 0 ? round($ulasans->avg('rating'), 1) : 0;
    $totalBintang5 = $ulasans->where('rating', 5)->count();
    $persenBintang5 = $totalUlasan > 0
        ? round(($totalBintang5 / $totalUlasan) * 100)
        : 0;
@endphp

<style>
/* REVIEW STUDIO */
.review-studio {
    --rs-ink: #173D48;
    --rs-muted: #71878B;
    --rs-lime: #D9F28B;
    --rs-mint: #DDF3E9;
    --rs-blue: #DDECF8;
    --rs-paper: #F7FAF7;
    color: var(--rs-ink);
}

.review-hero {
    position: relative;
    overflow: hidden;
    display: grid;
    grid-template-columns: 1.35fr .65fr;
    gap: 25px;
    align-items: center;
    padding: 35px;
    border-radius: 25px;
    background: #173D48;
    color: white;
    margin-bottom: 22px;
}

.review-hero::after {
    content: "“";
    position: absolute;
    right: 24%;
    top: -85px;
    font-family: Georgia, serif;
    font-size: 280px;
    color: rgba(255,255,255,.055);
    pointer-events: none;
}

.review-kicker {
    color: var(--rs-lime);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
}

.review-hero h2 {
    position: relative;
    z-index: 1;
    max-width: 570px;
    margin: 13px 0;
    color: white;
    font-family: Georgia, serif;
    font-size: clamp(30px, 4vw, 49px);
    line-height: 1.08;
    letter-spacing: -1.5px;
}

.review-hero p {
    max-width: 430px;
    margin: 0;
    color: #C5DAD8;
    font-size: 13px;
    line-height: 1.8;
}

.review-hero-side {
    position: relative;
    z-index: 1;
    padding: 23px;
    border-radius: 19px;
    color: var(--rs-ink);
    background: var(--rs-lime);
}

.review-hero-side small {
    display: block;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.review-big-rating {
    display: flex;
    align-items: baseline;
    gap: 7px;
    margin: 10px 0 3px;
}

.review-big-rating strong {
    font-family: Georgia, serif;
    font-size: 57px;
    line-height: 1;
}

.review-big-rating span {
    font-size: 14px;
    font-weight: 700;
}

.review-stars {
    color: #D49B27;
    letter-spacing: 3px;
    font-size: 17px;
}

.review-hero-side p {
    color: #47636A;
    font-size: 11px;
    margin-top: 9px;
}

.review-stat-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 13px;
    margin-bottom: 28px;
}

.review-stat {
    position: relative;
    padding: 20px;
    border: 1px solid #E1EBE8;
    border-radius: 17px;
    background: white;
}

.review-stat small {
    color: #71878B;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.review-stat strong {
    display: block;
    margin-top: 10px;
    font-family: Georgia, serif;
    font-size: 32px;
    color: #173D48;
}

.review-stat span {
    display: block;
    margin-top: 4px;
    color: #819397;
    font-size: 11px;
}

.review-section-head {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 15px;
    margin: 28px 0 17px;
}

.review-section-head h2 {
    margin: 0;
    font-family: Georgia, serif;
    font-size: 27px;
    color: #173D48;
}

.review-section-head p {
    margin: 5px 0 0;
    color: #71878B;
    font-size: 12px;
}

.review-tools {
    display: flex;
    gap: 10px;
    margin-bottom: 19px;
}

.review-search,
.review-filter {
    min-height: 43px;
    border: 1px solid #DCE9E5;
    border-radius: 11px;
    background: white;
    color: #244B55;
    padding: 0 14px;
    font: inherit;
    font-size: 12px;
    outline: none;
}

.review-search {
    flex: 1;
    min-width: 0;
}

.review-search:focus,
.review-filter:focus {
    border-color: #287D70;
    box-shadow: 0 0 0 3px rgba(40,125,112,.10);
}

.review-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.review-card {
    min-width: 0;
    padding: 21px;
    border: 1px solid #E2ECE8;
    border-radius: 19px;
    background: white;
    transition: transform .2s ease, box-shadow .2s ease;
}

.review-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 13px 28px rgba(23,61,72,.08);
}

.review-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.review-person {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.review-avatar {
    display: grid;
    flex-shrink: 0;
    place-items: center;
    width: 42px;
    height: 42px;
    border-radius: 14px;
    background: #DDF3E9;
    color: #287D70;
    font-weight: 800;
    font-size: 17px;
}

.review-person strong {
    display: block;
    overflow: hidden;
    color: #244B55;
    font-size: 13px;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.review-person small {
    display: block;
    margin-top: 3px;
    color: #8A9C9E;
    font-size: 10px;
}

.review-rating {
    flex-shrink: 0;
    padding: 7px 10px;
    border-radius: 9px;
    background: #FFF5D9;
    color: #A87516;
    font-size: 12px;
    font-weight: 800;
}

.review-food {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 20px;
    padding: 7px 10px;
    border-radius: 8px;
    background: #EAF3FA;
    color: #376B82;
    font-size: 10px;
    font-weight: 800;
}

.review-comment {
    min-height: 65px;
    margin: 13px 0 18px;
    color: #536D73;
    font-family: Georgia, serif;
    font-size: 16px;
    line-height: 1.65;
    overflow-wrap: anywhere;
}

.review-card-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    padding-top: 13px;
    border-top: 1px solid #EDF2EF;
}

.review-date {
    color: #8A9C9E;
    font-size: 10px;
}

.review-actions {
    display: flex;
    gap: 7px;
}

.review-actions a,
.review-actions button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 31px;
    padding: 0 11px;
    border: 1px solid #DCE9E5;
    border-radius: 8px;
    background: white;
    color: #287D70;
    font-size: 10px;
    font-weight: 800;
    text-decoration: none;
    cursor: pointer;
}

.review-actions button {
    color: #B84F4A;
    border-color: #F1DEDC;
}

.review-actions a:hover {
    background: #EAF5FA;
}

.review-actions button:hover {
    background: #FFF0EF;
}

.review-empty {
    padding: 55px 20px;
    border: 1px dashed #BFD9D1;
    border-radius: 20px;
    background: #F7FBF8;
    text-align: center;
}

.review-empty-icon {
    display: grid;
    place-items: center;
    width: 65px;
    height: 65px;
    margin: 0 auto 16px;
    border-radius: 21px;
    background: #DDF3E9;
    font-size: 28px;
}

.review-empty h3 {
    margin: 0;
    color: #173D48;
    font-family: Georgia, serif;
    font-size: 23px;
}

.review-empty p {
    color: #71878B;
    font-size: 12px;
}

.review-empty a {
    display: inline-block;
    margin-top: 10px;
    padding: 11px 17px;
    border-radius: 10px;
    background: #287D70;
    color: white;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.review-no-result {
    display: none;
    padding: 30px;
    border-radius: 15px;
    background: white;
    color: #71878B;
    text-align: center;
    font-size: 13px;
}

@media(max-width: 760px) {
    .review-hero {
        grid-template-columns: 1fr;
        padding: 25px;
    }

    .review-hero-side {
        max-width: none;
    }

    .review-stat-grid {
        grid-template-columns: 1fr;
    }

    .review-grid {
        grid-template-columns: 1fr;
    }

    .review-section-head {
        align-items: start;
        flex-direction: column;
    }

    .review-tools {
        flex-direction: column;
    }
}

@media(max-width: 440px) {
    .review-card {
        padding: 16px;
    }

    .review-card-top {
        align-items: flex-start;
    }

    .review-card-bottom {
        align-items: flex-start;
        flex-direction: column;
    }
}
</style>

<div class="review-studio">

    {{-- HERO --}}
    <section class="review-hero">
        <div>
            <span class="review-kicker">The voice of Nusantara</span>
            <h2>Every bite<br>has a story.</h2>
            <p>
                Di balik setiap hidangan, ada pengalaman yang layak didengar.
                Kelola cerita para penikmat kuliner Indonesia di sini.
            </p>
        </div>

        <div class="review-hero-side">
            <small>COMMUNITY RATING</small>
            <div class="review-big-rating">
                <strong>{{ number_format($rataRating, 1) }}</strong>
                <span>/ 5.0</span>
            </div>
            <div class="review-stars">★★★★★</div>
            <p>
                Berdasarkan {{ $totalUlasan }} ulasan yang tersimpan.
            </p>
        </div>
    </section>

    {{-- STATISTICS --}}
    <section class="review-stat-grid">
        <div class="review-stat">
            <small>Total cerita</small>
            <strong>{{ $totalUlasan }}</strong>
            <span>Seluruh ulasan pengunjung</span>
        </div>

        <div class="review-stat">
            <small>Rating rata-rata</small>
            <strong>{{ number_format($rataRating, 1) }} <span style="display:inline;color:#D49B27">★</span></strong>
            <span>Dari skala 5 bintang</span>
        </div>

        <div class="review-stat">
            <small>Rating bintang 5</small>
            <strong>{{ $persenBintang5 }}%</strong>
            <span>{{ $totalBintang5 }} ulasan dengan rating tertinggi</span>
        </div>
    </section>

    {{-- REVIEW LIST --}}
    <div class="review-section-head">
        <div>
            <h2>Community stories.</h2>
            <p>Pengalaman nyata dari para penikmat kuliner.</p>
        </div>
        <span class="review-kicker" style="color:#287D70">
            {{ $totalUlasan }} STORIES
        </span>
    </div>

    <div class="review-tools">
        <input
            type="search"
            id="reviewSearch"
            class="review-search"
            placeholder="Cari nama pengguna, kuliner, atau komentar..."
            aria-label="Cari ulasan"
        >

        <select id="reviewFilter" class="review-filter" aria-label="Filter rating">
            <option value="all">Semua rating</option>
            <option value="5">★★★★★ 5 bintang</option>
            <option value="4">★★★★ 4 bintang</option>
            <option value="3">★★★ 3 bintang</option>
            <option value="2">★★ 2 bintang</option>
            <option value="1">★ 1 bintang</option>
        </select>
    </div>

    @if($totalUlasan > 0)
        <div class="review-grid" id="reviewGrid">

            @foreach($ulasans as $ulasan)
                <article
                    class="review-card"
                    data-rating="{{ $ulasan->rating }}"
                    data-search="{{ strtolower(($ulasan->nama_pengguna ?? '') . ' ' . ($ulasan->kuliner->nama_kuliner ?? '') . ' ' . ($ulasan->komentar ?? '')) }}"
                >
                    <div class="review-card-top">
                        <div class="review-person">
                            <div class="review-avatar">
                                {{ strtoupper(substr($ulasan->nama_pengguna ?: 'P', 0, 1)) }}
                            </div>

                            <div>
                                <strong>{{ $ulasan->nama_pengguna }}</strong>
                                <small>Pengunjung Javanese Bites</small>
                            </div>
                        </div>

                        <div class="review-rating">
                            ★ {{ $ulasan->rating }}/5
                        </div>
                    </div>

                    <div class="review-food">
                        ✦ {{ $ulasan->kuliner->nama_kuliner ?? 'Kuliner tidak ditemukan' }}
                    </div>

                    <p class="review-comment">
                        “{{ $ulasan->komentar ?: 'Tidak ada komentar.' }}”
                    </p>

                    <div class="review-card-bottom">
                        <span class="review-date">
                            {{ $ulasan->tanggal_ulasan
                                ? \Carbon\Carbon::parse($ulasan->tanggal_ulasan)->translatedFormat('d F Y')
                                : 'Tanggal tidak tersedia' }}
                        </span>

                        <div class="review-actions">
                            <a href="{{ route('ulasan.edit', $ulasan->id_ulasan) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('ulasan.destroy', $ulasan->id_ulasan) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach

        </div>

        <div class="review-no-result" id="reviewNoResult">
            Tidak ada ulasan yang cocok dengan pencarian atau filter tersebut.
        </div>

    @else
        <div class="review-empty">
            <div class="review-empty-icon">💬</div>
            <h3>Every story starts somewhere.</h3>
            <p>Belum ada ulasan yang dibagikan pengunjung.</p>
            <a href="{{ route('ulasan.create') }}">+ Tambah Ulasan Pertama</a>
        </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('reviewSearch');
    const filter = document.getElementById('reviewFilter');
    const cards = document.querySelectorAll('.review-card');
    const noResult = document.getElementById('reviewNoResult');

    if (!search || !filter) return;

    function filterReviews() {
        const keyword = search.value.toLowerCase().trim();
        const selectedRating = filter.value;
        let visibleCount = 0;

        cards.forEach(function (card) {
            const content = card.dataset.search || '';
            const rating = card.dataset.rating;

            const matchesSearch = content.includes(keyword);
            const matchesRating =
                selectedRating === 'all' || rating === selectedRating;

            const visible = matchesSearch && matchesRating;

            card.style.display = visible ? '' : 'none';

            if (visible) visibleCount++;
        });

        if (noResult) {
            noResult.style.display =
                visibleCount === 0 ? 'block' : 'none';
        }
    }

    search.addEventListener('input', filterReviews);
    filter.addEventListener('change', filterReviews);
});
</script>

@endsection
