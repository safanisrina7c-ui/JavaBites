@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('eyebrow', 'KELAS MEMASAK')
@section('heading', 'Verifikasi Pembayaran')
@section('description', 'Periksa bukti transfer peserta sebelum menyetujui atau menolak pembayaran.')

@section('content')

<style>
    .payment-page {
        display: grid;
        gap: 20px;
    }

    .payment-summary {
        padding: 20px;
        border-radius: 16px;
        background: #eaf5fa;
        border: 1px solid #d5e9ef;
    }

    .payment-summary small {
        color: #66828a;
    }

    .payment-summary h2 {
        margin: 8px 0 0;
        color: #244b55;
        font-size: 28px;
    }

    .payment-card {
        padding: 22px;
        border: 1px solid #e0e9ec;
        border-radius: 16px;
        background: #fff;
        display: grid;
        gap: 18px;
    }

    .payment-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 12px;
    }

    .payment-card h3 {
        margin: 0 0 6px;
        color: #244b55;
        font-size: 18px;
    }

    .payment-muted {
        color: #66828a;
        font-size: 13px;
    }

    .payment-status {
        padding: 7px 12px;
        border-radius: 20px;
        background: #fff4d8;
        color: #936b16;
        font-size: 12px;
        font-weight: 700;
    }

    .payment-details {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .payment-detail {
        padding: 13px;
        border-radius: 10px;
        background: #f7fafb;
    }

    .payment-detail small {
        display: block;
        color: #66828a;
        margin-bottom: 5px;
    }

    .payment-detail strong {
        color: #244b55;
        overflow-wrap: anywhere;
    }

    .payment-amount {
        color: #287d70 !important;
        font-size: 20px;
    }

    .payment-proof {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 14px;
        border: 1px dashed #b9d6d4;
        border-radius: 12px;
        background: #f5fbf9;
    }

    .payment-proof a {
        color: #287d70;
        font-weight: 700;
        text-decoration: none;
    }

    .payment-proof a:hover {
        text-decoration: underline;
    }

    .payment-note label {
        display: block;
        margin-bottom: 8px;
        color: #244b55;
        font-weight: 700;
    }

    .payment-note textarea {
        width: 100%;
        min-height: 85px;
        padding: 12px;
        border: 1px solid #d5e1e5;
        border-radius: 10px;
        font: inherit;
        resize: vertical;
        box-sizing: border-box;
    }

    .payment-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
    }

    .payment-actions button {
        border: 0;
        border-radius: 9px;
        padding: 11px 18px;
        font-weight: 700;
        cursor: pointer;
    }

    .payment-approve {
        background: #287d70;
        color: white;
    }

    .payment-reject {
        background: #fff0ef;
        color: #bd4942;
    }

    .payment-approve:hover {
        background: #20675d;
    }

    .payment-reject:hover {
        background: #ffe0dd;
    }

    .payment-alert {
        padding: 13px 16px;
        border-radius: 10px;
        font-size: 14px;
    }

    .payment-alert.success {
        background: #e7f6ed;
        color: #267348;
    }

    .payment-alert.error {
        background: #fff0ef;
        color: #b33d36;
    }

    .payment-empty {
        padding: 45px 20px;
        text-align: center;
        border: 1px dashed #cbdde2;
        border-radius: 16px;
        background: #f8fbfc;
    }

    .payment-empty h3 {
        color: #244b55;
        margin-bottom: 8px;
    }

    .payment-empty p {
        color: #66828a;
        margin: 0;
    }

    @media (max-width: 600px) {
        .payment-details {
            grid-template-columns: 1fr;
        }

        .payment-actions {
            flex-direction: column;
        }

        .payment-actions button {
            width: 100%;
        }
    }
</style>

<div class="payment-page">

    @if (session('success'))
        <div class="payment-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="payment-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="payment-alert error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="payment-summary">
        <small>PEMBAYARAN MENUNGGU VERIFIKASI</small>
        <h2>{{ $payments->count() }} Pembayaran</h2>
    </div>

    @forelse ($payments as $payment)

        <article class="payment-card">

            <div class="payment-card-header">
                <div>
                    <h3>{{ $payment->class_title }}</h3>
                    <div class="payment-muted">
                        {{ $payment->batch_name }}
                    </div>
                </div>

                <span class="payment-status">
                    Menunggu Verifikasi
                </span>
            </div>

            <div class="payment-details">

                <div class="payment-detail">
                    <small>Nama Peserta</small>
                    <strong>{{ $payment->user_name }}</strong>
                </div>

                <div class="payment-detail">
                    <small>Email Peserta</small>
                    <strong>{{ $payment->email }}</strong>
                </div>

                <div class="payment-detail">
                    <small>Nominal Pembayaran</small>
                    <strong class="payment-amount">
                        Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="payment-detail">
                    <small>Waktu Pengiriman</small>
                    <strong>
                        {{ \Carbon\Carbon::parse($payment->created_at)->format('d-m-Y H:i') }}
                    </strong>
                </div>

            </div>

            <div class="payment-proof">
                <div>
                    <strong>Bukti Pembayaran</strong>
                    <div class="payment-muted">
                        Periksa file bukti transfer peserta.
                    </div>
                </div>

                @if ($payment->proof_url)
                    <a href="{{ $payment->proof_url }}" target="_blank" rel="noopener">
                        Lihat Bukti Pembayaran ↗
                    </a>
                @else
                    <span class="payment-muted">
                        Bukti belum tersedia
                    </span>
                @endif
            </div>

            <form
                action="{{ route('admin.class-payments.review', $payment->payment_id) }}"
                method="POST"
            >
                @csrf

                <div class="payment-note">
                    <label for="admin_note_{{ $payment->payment_id }}">
                        Catatan Admin (Opsional)
                    </label>

                    <textarea
                        id="admin_note_{{ $payment->payment_id }}"
                        name="admin_note"
                        maxlength="1000"
                        placeholder="Tulis catatan jika diperlukan..."
                    ></textarea>
                </div>

                <div class="payment-actions">
                    <button
                        type="submit"
                        name="status"
                        value="rejected"
                        class="payment-reject"
                        onclick="return confirm('Yakin ingin menolak pembayaran ini?')"
                    >
                        Tolak Pembayaran
                    </button>

                    <button
                        type="submit"
                        name="status"
                        value="paid"
                        class="payment-approve"
                        onclick="return confirm('Yakin ingin menyetujui pembayaran ini?')"
                    >
                        Setujui Pembayaran
                    </button>
                </div>

            </form>

        </article>

    @empty

        <div class="payment-empty">
            <h3>Belum Ada Pembayaran</h3>
            <p>
                Saat ini tidak ada bukti pembayaran yang menunggu verifikasi.
            </p>
        </div>

    @endforelse

</div>

@endsection
