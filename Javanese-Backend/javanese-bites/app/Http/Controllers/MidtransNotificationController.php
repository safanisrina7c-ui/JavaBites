<?php

namespace App\Http\Controllers;

use App\Models\ClassPayment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $serverKey = config('midtrans.server_key');

            if (empty($serverKey)) {
                throw new \RuntimeException(
                    'Midtrans Server Key belum dikonfigurasi.'
                );
            }

            Config::$serverKey = $serverKey;
            Config::$isProduction = (bool) config('midtrans.is_production');

            // Verifikasi notifikasi melalui Midtrans SDK.
            $notification = new Notification();

            $orderId = $notification->order_id;
            $grossAmount = $notification->gross_amount;
            $transactionStatus = $notification->transaction_status;
            $paymentType = $notification->payment_type;
            $fraudStatus = $notification->fraud_status;

            if (
                empty($orderId) ||
                $grossAmount === null ||
                empty($transactionStatus)
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data notifikasi tidak lengkap.',
                ], 400);
            }

            DB::transaction(function () use (
                $orderId,
                $grossAmount,
                $transactionStatus,
                $paymentType,
                $fraudStatus
            ) {
                // Kunci data pembayaran agar notifikasi berulang
                // tidak membuat booking ganda.
                $payment = ClassPayment::where(
                    'midtrans_order_id',
                    $orderId
                )
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    throw (new ModelNotFoundException())
                        ->setModel(ClassPayment::class, [$orderId]);
                }

                // Pastikan nominal dari Midtrans sesuai database.
                $databaseAmount = (int) round((float) $payment->amount);
                $midtransAmount = (int) round((float) $grossAmount);

                if ($databaseAmount !== $midtransAmount) {
                    throw new \RuntimeException(
                        'Nominal transaksi tidak sesuai dengan tagihan.'
                    );
                }

                $alreadyPaid =
                    $payment->status === ClassPayment::STATUS_PAID;

                $newStatus = $payment->status;
                $paidAt = $payment->paid_at;
                $enrollmentStatus = null;
                $releaseSchedules = false;

                // Jika sudah paid, jangan sampai notifikasi lama
                // mengubah status menjadi expired atau rejected.
                if ($alreadyPaid) {
                    $newStatus = ClassPayment::STATUS_PAID;
                    $paidAt = $paidAt ?? now();
                    $enrollmentStatus = 'paid';
                } elseif (
                    $transactionStatus === 'settlement' ||
                    (
                        $transactionStatus === 'capture' &&
                        $fraudStatus === 'accept'
                    )
                ) {
                    $newStatus = ClassPayment::STATUS_PAID;
                    $paidAt = now();
                    $enrollmentStatus = 'paid';
                } elseif ($transactionStatus === 'expire') {
                    $newStatus = ClassPayment::STATUS_EXPIRED;
                    $enrollmentStatus = 'cancelled';
                    $releaseSchedules = true;
                } elseif (
                    $transactionStatus === 'deny' ||
                    $transactionStatus === 'cancel'
                ) {
                    $newStatus = ClassPayment::STATUS_REJECTED;
                    $enrollmentStatus = 'cancelled';
                    $releaseSchedules = true;
                }

                // Simpan status pembayaran.
                $payment->update([
                    'status' => $newStatus,
                    'transaction_status' => $transactionStatus,
                    'payment_type' => $paymentType,
                    'paid_at' => $paidAt,
                ]);

                // Perbarui status pendaftaran kelas.
                if ($enrollmentStatus !== null) {
                    DB::table('class_enrollments')
                        ->where('id', $payment->class_enrollment_id)
                        ->update([
                            'status' => $enrollmentStatus,
                            'updated_at' => now(),
                        ]);
                }

                // Lepaskan jadwal jika pembayaran gagal.
                if ($releaseSchedules) {
                    DB::table('class_schedules')
                        ->where(
                            'class_enrollment_id',
                            $payment->class_enrollment_id
                        )
                        ->update([
                            'is_available' => 1,
                            'schedule_status' => 'RESCHEDULED',
                            'updated_at' => now(),
                        ]);
                }

                // Jangan membuat booking jika belum paid.
                if ($newStatus !== ClassPayment::STATUS_PAID) {
                    return;
                }

                // Ambil data pendaftaran, pengguna, chef,
                // paket kelas, dan nama kelas memasak.
                $enrollment = DB::table('class_enrollments as ce')
                    ->join('users as u', 'u.id', '=', 'ce.user_id')
                    ->join('chefs as ch', 'ch.id', '=', 'ce.chef_id')
                    ->join(
                        'class_packages as cp',
                        'cp.id',
                        '=',
                        'ce.class_package_id'
                    )
                    ->join(
                        'cooking_classes as cc',
                        'cc.id',
                        '=',
                        'cp.cooking_class_id'
                    )
                    ->where('ce.id', $payment->class_enrollment_id)
                    ->select([
                        'ce.id',
                        'ce.user_id',
                        'ce.phone',
                        'ce.location_type',
                        'ce.user_address',
                        'u.name as user_name',
                        'ch.name as chef_name',
                        'ch.studio_address',
                        'cp.meeting_count',
                        'cc.title as class_title',
                    ])
                    ->first();

                if (!$enrollment) {
                    throw new \RuntimeException(
                        'Data enrollment kelas memasak tidak ditemukan.'
                    );
                }

                // Ambil tanggal pertemuan pertama.
                $firstSchedule = DB::table('class_schedules')
                    ->where(
                        'class_enrollment_id',
                        $payment->class_enrollment_id
                    )
                    ->orderBy('meeting_number')
                    ->orderBy('starts_at')
                    ->value('starts_at');

                if (!$firstSchedule) {
                    throw new \RuntimeException(
                        'Jadwal pertemuan kelas tidak ditemukan.'
                    );
                }

                $bookingDate = \Carbon\Carbon::parse(
                    $firstSchedule
                )->toDateString();

                // Tentukan alamat berdasarkan jenis lokasi.
                if ($enrollment->location_type === 'HOME_SERVICE') {
                    $bookingAddress = $enrollment->user_address;
                } else {
                    $bookingAddress = $enrollment->studio_address
                        ?: 'Lokasi kelas bersama Chef ' .
                            $enrollment->chef_name;
                }

                // Gabungkan informasi kelas dan paket.
                $packageDescription =
                    $enrollment->class_title .
                    ' - Chef ' . $enrollment->chef_name .
                    ' (' . $enrollment->meeting_count . ' pertemuan)';

                // Siapkan data untuk tabel bookings.
                $bookingData = [
                    'user_id' => $enrollment->user_id,
                    'user_name' => $enrollment->user_name,
                    'address' => $bookingAddress,
                    'phone' => $enrollment->phone,
                    'menu_or_package' => $packageDescription,
                    'booking_date' => $bookingDate,
                    'quantity' => $enrollment->meeting_count,
                    'gross_amount' => $payment->amount,
                    'payment_method' => $paymentType ?: 'Midtrans',
                    'payment_status' => 'paid',
                    'snap_token' => $payment->snap_token,
                    'paid_at' => $paidAt ?? now(),
                    'updated_at' => now(),
                ];

                // Pertahankan waktu pembuatan jika booking
                // sudah pernah disinkronkan sebelumnya.
                $existingBooking = DB::table('bookings')
                    ->where('order_id', $orderId)
                    ->first();

                $bookingData['created_at'] =
                    $existingBooking->created_at ?? now();

                // Gunakan order_id sebagai identitas booking.
                // Notifikasi berulang akan memperbarui baris
                // yang sama, bukan menambah baris baru.
                DB::table('bookings')->updateOrInsert(
                    ['order_id' => $orderId],
                    $bookingData
                );
            });

            return response()->json([
                'success' => true,
                'message' => 'Notifikasi pembayaran berhasil diproses.',
            ]);

        } catch (ModelNotFoundException $e) {
            Log::warning(
                'Notifikasi Midtrans untuk order yang tidak ditemukan.',
                ['error' => $e->getMessage()]
            );

            return response()->json([
                'success' => false,
                'message' => 'Data pembayaran tidak ditemukan.',
            ], 404);

        } catch (\Throwable $e) {
            Log::error(
                'Notifikasi Midtrans gagal diproses.',
                ['error' => $e->getMessage()]
            );

            return response()->json([
                'success' => false,
                'message' => 'Notifikasi pembayaran gagal diproses.',
            ], 500);
        }
    }
}
