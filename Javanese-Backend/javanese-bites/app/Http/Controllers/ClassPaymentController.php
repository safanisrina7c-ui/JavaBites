<?php

namespace App\Http\Controllers;

use App\Models\ClassPayment;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ClassPaymentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        if ($user->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak dapat mengakses pembayaran peserta.',
            ], 403);
        }

        $payments = DB::table('class_payments')
            ->join(
                'class_enrollments',
                'class_payments.class_enrollment_id',
                '=',
                'class_enrollments.id'
            )
            ->leftJoin(
                'class_batches',
                'class_enrollments.class_batch_id',
                '=',
                'class_batches.id'
            )
            ->leftJoin(
                'class_packages',
                function ($join) {
                    $join->on(
                        'class_enrollments.class_package_id',
                        '=',
                        'class_packages.id'
                    )->orOn(
                        'class_batches.class_package_id',
                        '=',
                        'class_packages.id'
                    );
                }
            )
            ->leftJoin(
                'cooking_classes',
                'class_packages.cooking_class_id',
                '=',
                'cooking_classes.id'
            )
            ->leftJoin(
                'chefs',
                'class_enrollments.chef_id',
                '=',
                'chefs.id'
            )
            ->where('class_enrollments.user_id', $user->id)
            ->select(
                'class_payments.id as payment_id',
                'class_enrollments.id as enrollment_id',
                'class_enrollments.location_type',
                'class_enrollments.user_address',
                'class_enrollments.status as enrollment_status',
                'cooking_classes.title as class_title',
                'chefs.name as chef_name',
                'chefs.phone as chef_phone',
                'chefs.studio_address as chef_studio_address',
                'class_batches.name as batch_name',
                'class_payments.amount',
                'class_payments.status',
                'class_payments.payment_due_at',
                'class_payments.midtrans_order_id',
                'class_payments.transaction_status',
                'class_payments.payment_type',
                'class_payments.paid_at',
                'class_payments.created_at'
            )
            ->orderByDesc('class_payments.created_at')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat pembayaran berhasil diambil.',
            'data' => $payments,
        ]);
    }

    public function createSnap(Request $request, $paymentId, MidtransService $midtrans)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        if ($user->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak dapat melakukan pembayaran peserta.',
            ], 403);
        }

        $payment = ClassPayment::query()
            ->join(
                'class_enrollments',
                'class_payments.class_enrollment_id',
                '=',
                'class_enrollments.id'
            )
            ->where('class_payments.id', $paymentId)
            ->where('class_enrollments.user_id', $user->id)
            ->select('class_payments.*')
            ->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Data pembayaran tidak ditemukan.',
            ], 404);
        }

        if ($payment->status !== ClassPayment::STATUS_PENDING_PAYMENT) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran tidak sedang menunggu pembayaran.',
            ], 422);
        }

        if (!$payment->payment_due_at || $payment->payment_due_at->isPast()) {
            DB::transaction(function () use ($payment) {
                $payment->update(['status' => ClassPayment::STATUS_EXPIRED]);
                DB::table('class_enrollments')
                    ->where('id', $payment->class_enrollment_id)
                    ->update(['status' => 'cancelled', 'updated_at' => now()]);
                DB::table('class_schedules')
                    ->where('class_enrollment_id', $payment->class_enrollment_id)
                    ->update([
                        'is_available' => 1,
                        'schedule_status' => 'RESCHEDULED',
                        'updated_at' => now(),
                    ]);
            });

            return response()->json([
                'success' => false,
                'message' => 'Batas waktu pembayaran sudah berakhir.',
            ], 422);
        }

        if ($payment->snap_token && $payment->snap_redirect_url && $payment->midtrans_order_id) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi pembayaran tersedia.',
                'data' => [
                    'order_id' => $payment->midtrans_order_id,
                    'snap_token' => $payment->snap_token,
                    'redirect_url' => $payment->snap_redirect_url,
                ],
            ]);
        }

        try {
            $transaction = $midtrans->createTransaction($payment, [
                'name' => $user->name,
                'email' => $user->email,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Transaksi Midtrans berhasil dibuat.',
                'data' => $transaction,
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Gagal membuat transaksi Midtrans.', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Transaksi belum dapat dibuat. Periksa konfigurasi Midtrans.',
            ], 503);
        }
    }

    public function uploadProof(Request $request, $paymentId)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        if ($user->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Admin tidak dapat mengunggah bukti pembayaran peserta.',
            ], 403);
        }

        $validated = $request->validate([
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        return DB::transaction(function () use ($user, $paymentId, $validated) {
            $payment = DB::table('class_payments')
                ->join(
                    'class_enrollments',
                    'class_payments.class_enrollment_id',
                    '=',
                    'class_enrollments.id'
                )
                ->where('class_payments.id', $paymentId)
                ->where('class_enrollments.user_id', $user->id)
                ->select(
                    'class_payments.id',
                    'class_payments.status',
                    'class_payments.payment_due_at'
                )
                ->lockForUpdate()
                ->first();

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data pembayaran tidak ditemukan.',
                ], 404);
            }

            if ($payment->status !== ClassPayment::STATUS_PENDING_PAYMENT) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pembayaran tidak dapat menerima bukti saat ini.',
                ], 422);
            }

            if (!$payment->payment_due_at || now()->greaterThanOrEqualTo($payment->payment_due_at)) {
                DB::table('class_payments')
                    ->where('id', $paymentId)
                    ->update([
                        'status' => ClassPayment::STATUS_EXPIRED,
                        'updated_at' => now(),
                    ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Batas waktu pembayaran sudah berakhir.',
                ], 422);
            }

            $proofPath = $validated['proof']->store('payment-proofs', 'public');

            if (!$proofPath) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bukti pembayaran gagal disimpan.',
                ], 500);
            }

            DB::table('class_payments')
                ->where('id', $paymentId)
                ->update([
                    'proof_path' => $proofPath,
                    'status' => ClassPayment::STATUS_PENDING_REVIEW,
                    'updated_at' => now(),
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Bukti pembayaran berhasil diunggah.',
                'data' => [
                    'payment_id' => $paymentId,
                    'proof_path' => $proofPath,
                    'proof_url' => Storage::url($proofPath),
                    'status' => ClassPayment::STATUS_PENDING_REVIEW,
                ],
            ]);
        });
    }
}