<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajahi Kuliner - Javanese Bites</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 30px;
            background: #f8faf5;
            color: #333;
        }

        h1, h2 {
            color: #315b42;
        }

        .filter-form {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin: 25px 0;
        }

        select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            min-width: 200px;
        }

        .daerah-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
            gap: 22px;
            margin: 25px 0;
        }

        .daerah-card {
            display: block;
            text-decoration: none;
            color: #333;
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
            transition: 0.25s;
        }

        .daerah-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 7px 18px rgba(0,0,0,0.13);
        }

        .daerah-card img {
            width: 100%;
            height: 155px;
            object-fit: cover;
            display: block;
        }

        .daerah-card h3 {
            margin: 0;
            padding: 15px;
            font-size: 16px;
            text-align: center;
        }

        .foto-debug {
            display: block;
            padding: 0 10px 12px;
            text-align: center;
            font-size: 11px;
            color: #777;
            overflow-wrap: anywhere;
        }

        .kuliner-card {
            background: white;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 15px;
        }

        @media (max-width: 600px) {
            body {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

    <h1>Jelajahi Kuliner Nusantara</h1>

    <p>
        Temukan kuliner khas berdasarkan provinsi
        dan kota/kabupaten.
    </p>

    {{-- FILTER PROVINSI DAN DAERAH --}}

    <form action="{{ route('jelajah.index') }}"
          method="GET"
          class="filter-form">

        <select name="id_provinsi" onchange="this.form.submit()">
            <option value="">Pilih Provinsi</option>

            @foreach ($provinsis as $provinsi)
                <option value="{{ $provinsi->id_provinsi }}"
                    {{ request('id_provinsi') == $provinsi->id_provinsi ? 'selected' : '' }}>
                    {{ $provinsi->nama_provinsi }}
                </option>
            @endforeach
        </select>

        <select name="id_daerah" onchange="this.form.submit()">
            <option value="">Pilih Kota/Kabupaten</option>

            @foreach ($daerahs as $daerah)
                <option value="{{ $daerah->id_daerah }}"
                    {{ request('id_daerah') == $daerah->id_daerah ? 'selected' : '' }}>
                    {{ $daerah->nama_daerah }}
                </option>
            @endforeach
        </select>

    </form>

    {{-- KARTU FOTO DAERAH --}}

    @if(request()->filled('id_provinsi'))

        <h2>Jelajahi Kota dan Kabupaten</h2>

        <div class="daerah-container">

            @forelse ($daerahs as $daerah)

                <a class="daerah-card"
                   href="{{ route('jelajah.index', [
                       'id_provinsi' => $daerah->id_provinsi,
                       'id_daerah' => $daerah->id_daerah
                   ]) }}">

                    @if($daerah->foto_daerah)

                        <img
                            src="{{ asset($daerah->foto_daerah) }}"
                            alt="{{ $daerah->nama_daerah }}"
                            loading="lazy"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
                        >

                        <div style="height:155px; display:none; place-items:center;">
                            Foto gagal dimuat
                        </div>

                    @else

                        <div style="height:155px; display:grid; place-items:center;">
                            Foto belum tersedia
                        </div>

                    @endif

                    <h3>{{ $daerah->nama_daerah }}</h3>

                    {{-- PEMERIKSAAN NAMA FILE FOTO --}}

                    <small class="foto-debug">
                        {{ $daerah->foto_daerah ?? 'Belum ada nama foto' }}
                    </small>

                </a>

            @empty

                <p>Belum ada daerah pada provinsi ini.</p>

            @endforelse

        </div>

    @else

        <p>Silakan pilih provinsi untuk melihat daftar kota dan kabupaten.</p>

    @endif

    <hr>

    {{-- HASIL KULINER --}}

    <h2>Hasil Kuliner</h2>

    @forelse ($kuliners as $kuliner)

        <div class="kuliner-card">

            <h3>{{ $kuliner->nama_kuliner }}</h3>

            <p>{{ $kuliner->deskripsi }}</p>

            <p>{{ $kuliner->sejarah }}</p>

            <p>
                Daerah:
                {{ $kuliner->daerah->nama_daerah ?? '-' }}
            </p>

        </div>

    @empty

        <p>Belum ada kuliner yang ditampilkan. Silakan pilih kota/kabupaten.</p>

    @endforelse

    <script src="{{ asset('Java-Script/title-reveal.js') }}"></script>
</body>
</html>
