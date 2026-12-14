<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $notif = $request->all();

        if (empty($notif['order_id']) || empty($notif['transaction_status'])) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $expectedSignature = hash(
            'sha512',
            $notif['order_id']
            . ($notif['status_code'] ?? '')
            . ($notif['gross_amount'] ?? '')
            . config('midtrans.server_key')
        );

        if (!empty($notif['signature_key']) && !hash_equals($expectedSignature, $notif['signature_key'])) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $txStatus = $notif['transaction_status'];
        $paymentType = $notif['payment_type'] ?? null;
        $fraudStatus = $notif['fraud_status'] ?? 'accept';

        $isPaid = ($txStatus === 'settlement') || ($txStatus === 'capture' && $fraudStatus === 'accept');
        $isFailed = in_array($txStatus, ['expire', 'cancel', 'deny'], true);

        DB::transaction(function () use ($notif, $txStatus, $paymentType, $isPaid, $isFailed) {
            $payment = DB::table('class_payments')
                ->where('midtrans_order_id', $notif['order_id'])
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return;
            }

            $enrollmentId = $payment->class_enrollment_id;

            if ($isPaid) {
                DB::table('class_payments')
                    ->where('id', $payment->id)
                    ->update([
                        'transaction_status' => $txStatus,
                        'payment_type'       => $paymentType,
                        'status'             => 'paid',
                        'paid_at'            => $payment->paid_at ?? now(),
                        'updated_at'         => now(),
                    ]);

                DB::table('class_enrollments')
                    ->where('id', $enrollmentId)
                    ->update([
                        'status'     => 'paid',
                        'updated_at' => now(),
                    ]);

                DB::table('class_schedules')
                    ->where('class_enrollment_id', $enrollmentId)
                    ->update([
                        'is_available'    => 0,
                        'schedule_status' => 'LOCKED',
                        'updated_at'      => now(),
                    ]);
            } elseif ($isFailed) {
                DB::table('class_payments')
                    ->where('id', $payment->id)
                    ->update([
                        'transaction_status' => $txStatus,
                        'payment_type'       => $paymentType,
                        'status'             => $txStatus,
                        'updated_at'         => now(),
                    ]);

                DB::table('class_enrollments')
                    ->where('id', $enrollmentId)
                    ->update([
                        'status'     => $txStatus,
                        'updated_at' => now(),
                    ]);

                DB::table('class_schedules')
                    ->where('class_enrollment_id', $enrollmentId)
                    ->update([
                        'is_available' => 1,
                        'updated_at'   => now(),
                    ]);
            } else {
                DB::table('class_payments')
                    ->where('id', $payment->id)
                    ->update([
                        'transaction_status' => $txStatus,
                        'payment_type'       => $paymentType,
                        'updated_at'         => now(),
                    ]);
            }
        });

        return response()->json(['message' => 'OK'], 200);
    }
}