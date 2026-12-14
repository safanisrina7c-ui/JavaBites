<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class MidtransSnapController extends Controller
{
    public function createSnapToken(Request $request)
    {
        $validated = $request->validate([
            'user_name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:50',
            'food_name' => 'required|string|max:150',
            'gross_amount' => 'required|integer|min:1000',
            'quantity' => 'nullable|integer|min:1',
            'schedule_date' => 'nullable|date',
            'chef_name' => 'nullable|string|max:150',
        ]);

        $serverKey = trim((string) env('MIDTRANS_SERVER_KEY'));

        if ($serverKey === '') {
            return response()->json([
                'message' => 'MIDTRANS_SERVER_KEY belum diatur di file .env.'
            ], 500);
        }

        $orderId = 'JB-' . now()->format('YmdHis') . '-' . random_int(100, 999);
        $quantity = (int) ($validated['quantity'] ?? 1);
        $grossAmount = (int) $validated['gross_amount'];
        $menuLabel = !empty($validated['chef_name'])
            ? $validated['food_name'] . ' (' . $validated['chef_name'] . ')'
            : $validated['food_name'];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->post('https://app.sandbox.midtrans.com/snap/v1/transactions', [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => $validated['user_name'],
                    'phone' => $validated['phone'],
                    'billing_address' => [
                        'first_name' => $validated['user_name'],
                        'phone' => $validated['phone'],
                        'address' => $validated['address'],
                    ],
                ],
                'item_details' => [
                    [
                        'id' => 'CLASS-' . random_int(10, 99),
                        'price' => $grossAmount,
                        'quantity' => 1,
                        'name' => mb_substr($menuLabel, 0, 50),
                    ],
                ],
            ]);

        if ($response->failed()) {
            return response()->json([
                'message' => 'Gagal membuat transaksi di Midtrans Sandbox.',
                'detail' => $response->json(),
            ], $response->status());
        }

        $snapToken = $response->json('token');
        $redirectUrl = $response->json('redirect_url');

        $booking = Booking::create([
            'user_id' => $request->user()?->id,
            'order_id' => $orderId,
            'user_name' => $validated['user_name'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'menu_or_package' => $menuLabel,
            'booking_date' => $validated['schedule_date'] ?? null,
            'quantity' => $quantity,
            'gross_amount' => $grossAmount,
            'payment_status' => 'pending',
            'snap_token' => $snapToken,
        ]);

        return response()->json([
            'order_id' => $orderId,
            'snap_token' => $snapToken,
            'redirect_url' => $redirectUrl,
            'booking_id' => $booking->id,
            'payment_status' => $booking->payment_status,
        ]);
    }

    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|string|exists:bookings,order_id',
            'payment_status' => 'nullable|string|in:pending,paid,failed,expired',
            'transaction_status' => 'nullable|string',
            'payment_type' => 'nullable|string|max:100',
        ]);

        $booking = Booking::where('order_id', $validated['order_id'])->firstOrFail();

        $status = $validated['payment_status'] ?? match ($validated['transaction_status'] ?? '') {
            'capture', 'settlement' => 'paid',
            'pending' => 'pending',
            'expire' => 'expired',
            'cancel', 'deny', 'failure' => 'failed',
            default => $booking->payment_status,
        };

        $updateData = [
            'payment_status' => $status,
        ];

        if (!empty($validated['payment_type'])) {
            $updateData['payment_method'] = $validated['payment_type'];
        }

        if ($status === 'paid' && is_null($booking->paid_at)) {
            $updateData['paid_at'] = now();
        }

        $booking->update($updateData);

        return response()->json([
            'message' => 'Status booking berhasil diperbarui.',
            'booking' => $booking->fresh(),
        ]);
    }
}