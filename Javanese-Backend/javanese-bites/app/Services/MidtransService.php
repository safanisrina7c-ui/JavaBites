<?php

namespace App\Services;

use App\Models\ClassPayment;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    private function configure(): void
    {
        $serverKey = config('midtrans.server_key');

        if (empty($serverKey)) {
            throw new \RuntimeException('Midtrans Server Key belum dikonfigurasi.');
        }

        Config::$serverKey = $serverKey;
        Config::$isProduction = (bool) config('midtrans.is_production');
        Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

    public function createTransaction(ClassPayment $payment, array $customer): array
    {
        $this->configure();

        if ($payment->status !== ClassPayment::STATUS_PENDING_PAYMENT) {
            throw new \RuntimeException('Pembayaran tidak berada dalam status menunggu pembayaran.');
        }

        if (!$payment->payment_due_at || $payment->payment_due_at->isPast()) {
            throw new \RuntimeException('Batas waktu pembayaran sudah berakhir.');
        }

        $grossAmount = (int) round((float) $payment->amount);
        if ($grossAmount <= 0) {
            throw new \RuntimeException('Nominal pembayaran tidak valid.');
        }

        $orderId = 'JB-CLASS-' . $payment->id . '-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
        $firstName = trim((string) ($customer['name'] ?? '')) ?: 'Peserta';

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $firstName,
                'email' => $customer['email'],
            ],
            'item_details' => [
                [
                    'id' => 'CLASS-PAY-' . $payment->id,
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => 'Kelas Memasak Javanese Bites',
                ],
            ],
        ];

        $snap = Snap::createTransaction($params);

        $payment->update([
            'midtrans_order_id' => $orderId,
            'snap_token' => $snap->token,
            'snap_redirect_url' => $snap->redirect_url,
        ]);

        return [
            'order_id' => $orderId,
            'snap_token' => $snap->token,
            'redirect_url' => $snap->redirect_url,
        ];
    }
}