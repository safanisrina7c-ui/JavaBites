<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Jadwal Kelas - Javanese Bites</title>
</head>
<body>
    <h2>Konfirmasi Booking &amp; Jadwal</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <p><strong>Order ID:</strong> {{ $booking->midtrans_order_id ?? '-' }}</p>
    <p><strong>Status Pembayaran:</strong> {{ $booking->payment_status ?? 'pending_payment' }}</p>
    <p><strong>Lokasi:</strong> {{ $lokasiLabel }}</p>
    <p><strong>Total Bayar:</strong> Rp {{ number_format((float) ($booking->total_amount ?? 0), 0, ',', '.') }}</p>

    <h3>Daftar Jadwal Pertemuan</h3>
    <ul>
        @foreach($schedules as $s)
            <li>
                Pertemuan {{ $s->meeting_number }}:
                {{ \Carbon\Carbon::parse($s->starts_at)->format('d M Y H:i') }}
                ({{ (int) $s->is_available === 0 ? 'TERKUNCI' : 'MENUNGGU PEMBAYARAN' }})

                <form method="POST" action="{{ route('booking.reschedule', ['schedule' => $s->id]) }}" style="display:inline-block; margin-left:10px;">
                    @csrf
                    <input type="datetime-local" name="new_starts_at" required>
                    <button type="submit">Reschedule</button>
                </form>
            </li>
        @endforeach
    </ul>

    <p><small>Aturan Reschedule: maksimal 1x dan minimal H-24 jam sebelum jadwal.</small></p>

    <h3>Template Chat Admin</h3>
    <textarea rows="9" cols="60" readonly>{{ $waTemplate }}</textarea><br><br>
    <a href="{{ $waUrl }}" target="_blank">Kirim Konfirmasi ke WhatsApp Admin</a>
</body>
</html>