<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout Kelas Memasak - Javanese Bites</title>
    <script src="{{ $snapJs }}" data-client-key="{{ $clientKey }}"></script>
</head>
<body>
    <h2>Booking &amp; Pembayaran Kelas Memasak</h2>

    @if($errorMessage)
        <p style="color: red;">{{ $errorMessage }}</p>
    @endif

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('booking.store') }}">
        @csrf

        <label>Nama Peserta:
            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required>
        </label><br><br>

        <label>Email:
            <input type="email" name="customer_email" value="{{ old('customer_email') }}" required>
        </label><br><br>

        <label>Chef ID (1 - 7):
            <input type="number" name="chef_id" min="1" max="7" value="{{ old('chef_id', 1) }}" required>
        </label><br><br>

        <label>Paket Kelas:
            <select name="package_id" id="package_id" required>
                @foreach($packages as $pkg)
                    <option
                        value="{{ $pkg->id }}"
                        data-meetings="{{ $pkg->meeting_count }}"
                        data-chef="{{ $pkg->price_at_chef ?? $pkg->price }}"
                        data-home="{{ $pkg->price_home_service ?? $pkg->price }}"
                        {{ (string) old('package_id') === (string) $pkg->id ? 'selected' : '' }}
                    >
                        {{ $pkg->name ?? ('Paket ' . $pkg->meeting_count . 'x Pertemuan') }} ({{ $pkg->meeting_count }}x)
                    </option>
                @endforeach
            </select>
        </label><br><br>

        <label>Tipe Lokasi:
            <select name="location_type" id="location_type">
                <option value="AT_CHEF" {{ old('location_type', 'AT_CHEF') === 'AT_CHEF' ? 'selected' : '' }}>
                    AT_CHEF (Studio Chef)
                </option>
                <option value="HOME_SERVICE" {{ old('location_type') === 'HOME_SERVICE' ? 'selected' : '' }}>
                    HOME_SERVICE (Rumah Peserta)
                </option>
            </select>
        </label><br><br>

        <div id="home_address_box" style="display: none;">
            <label>Alamat Peserta (wajib untuk HOME_SERVICE):<br>
                <textarea name="user_address" rows="3" cols="45">{{ old('user_address') }}</textarea>
            </label><br><br>
        </div>

        <div id="schedule_inputs"></div>

        <p><strong>Estimasi Tarif:</strong> Rp <span id="price_preview">0</span></p>
        <button type="submit">Lanjut &amp; Bayar (Midtrans Sandbox)</button>
    </form>

    <script>
        const pkgSelect = document.getElementById('package_id');
        const locSelect = document.getElementById('location_type');
        const addrBox = document.getElementById('home_address_box');
        const schedBox = document.getElementById('schedule_inputs');
        const pricePreview = document.getElementById('price_preview');

        function renderCheckoutForm() {
            if (!pkgSelect || pkgSelect.options.length === 0) return;
            const opt = pkgSelect.options[pkgSelect.selectedIndex];
            const meetings = parseInt(opt.dataset.meetings || '1', 10);
            const price = locSelect.value === 'HOME_SERVICE'
                ? parseFloat(opt.dataset.home || '0')
                : parseFloat(opt.dataset.chef || '0');

            addrBox.style.display = locSelect.value === 'HOME_SERVICE' ? 'block' : 'none';
            pricePreview.textContent = price.toLocaleString('id-ID');

            let html = '<h4>Pilih Semua Jadwal Pertemuan (' + meetings + 'x) Sebelum Bayar</h4>';
            for (let i = 1; i <= meetings; i++) {
                html += `<p>Pertemuan ${i}: <input type="datetime-local" name="schedule_starts_at[]" required></p>`;
            }
            schedBox.innerHTML = html;
        }

        pkgSelect.addEventListener('change', renderCheckoutForm);
        locSelect.addEventListener('change', renderCheckoutForm);
        renderCheckoutForm();

        @if($snapResult)
            window.snap.pay('{{ $snapResult['snap_token'] }}', {
                onSuccess: function () {
                    window.location.href = "{{ route('booking.confirmation', ['enrollment' => $snapResult['enrollment_id']]) }}";
                },
                onPending: function () {
                    window.location.href = "{{ route('booking.confirmation', ['enrollment' => $snapResult['enrollment_id']]) }}";
                },
                onError: function () {
                    alert('Pembayaran gagal atau dibatalkan.');
                }
            });
        @endif
    </script>
</body>
</html>