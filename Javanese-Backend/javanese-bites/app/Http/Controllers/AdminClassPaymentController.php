<?php

namespace App\Http\Controllers;

use App\Models\ClassPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminClassPaymentController extends Controller
{
    /**
     * Mengambil daftar pembayaran yang menunggu verifikasi.
     */
    private function getPendingPayments()
    {
        $payments = DB::table('class_payments')
            ->join(
                'class_enrollments',
                'class_payments.class_enrollment_id',
                '=',
                'class_enrollments.id'
            )
            ->join(
                'users',
                'class_enrollments.user_id',
                '=',
                'users.id'
            )
            ->join(
                'class_batches',
                'class_enrollments.class_batch_id',
                '=',
                'class_batches.id'
            )
            ->join(
                'class_packages',
                'class_batches.class_package_id',
                '=',
                'class_packages.id'
            )
            ->join(
                'cooking_classes',
                'class_packages.cooking_class_id',
                '=',
                'cooking_classes.id'
            )
            ->where(
                'class_payments.status',
                ClassPayment::STATUS_PENDING_REVIEW
            )
            ->select(
                'class_payments.id as payment_id',
                'users.name as user_name',
                'users.email',
                'cooking_classes.title as class_title',
                'class_batches.name as batch_name',
                'class_payments.amount',
                'class_payments.proof_path',
                'class_payments.payment_due_at',
                'class_payments.created_at'
            )
            ->orderBy('class_payments.created_at')
            ->get();

        $payments->transform(function ($payment) {
            $payment->proof_url = $payment->proof_path
                ? url(Storage::disk('public')->url($payment->proof_path))
                : null;

            return $payment;
        });

        return $payments;
    }

    /**
     * Halaman verifikasi pembayaran admin.
     */
    public function page()
    {
        return view('admin.class-payments.index', [
            'payments' => $this->getPendingPayments(),
        ]);
    }

    /**
     * API daftar pembayaran yang menunggu verifikasi.
     */
    public function index(Request $request)
    {
        $admin = $request->user();

        if (!$admin || !$admin->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk admin.',
            ], 403);
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar pembayaran berhasil diambil.',
            'data' => $this->getPendingPayments(),
        ]);
    }

    /**
     * Proses pemeriksaan pembayaran.
     */
    private function processReview($paymentId, array $validated, $admin)
    {
        return DB::transaction(function () use (
            $paymentId,
            $validated,
            $admin
        ) {
            $payment = ClassPayment::query()
                ->lockForUpdate()
                ->find($paymentId);

            if (!$payment) {
                return 'not_found';
            }

            if (
                $payment->status !==
                ClassPayment::STATUS_PENDING_REVIEW
            ) {
                return 'already_reviewed';
            }

            if (!$payment->proof_path) {
                return 'proof_missing';
            }

            $payment->status = $validated['status'];
            $payment->reviewed_by = $admin->id;
            $payment->reviewed_at = now();
            $payment->admin_note = $validated['admin_note'] ?? null;
            $payment->save();

            return 'success';
        });
    }

    /**
     * API menyetujui atau menolak pembayaran.
     */
    public function review(Request $request, $paymentId)
    {
        $admin = $request->user();

        if (!$admin || !$admin->is_admin) {
            return response()->json([
                'success' => false,
                'message' => 'Akses hanya untuk admin.',
            ], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'in:paid,rejected'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $result = $this->processReview(
            $paymentId,
            $validated,
            $admin
        );

        if ($result !== 'success') {
            $messages = [
                'not_found' => 'Pembayaran tidak ditemukan.',
                'already_reviewed' => 'Pembayaran sudah pernah diperiksa.',
                'proof_missing' => 'Bukti pembayaran belum tersedia.',
            ];

            $statusCode = $result === 'not_found' ? 404 : 422;

            return response()->json([
                'success' => false,
                'message' => $messages[$result],
            ], $statusCode);
        }

        return response()->json([
            'success' => true,
            'message' => $validated['status'] === 'paid'
                ? 'Pembayaran berhasil disetujui.'
                : 'Pembayaran berhasil ditolak.',
            'data' => [
                'payment_id' => $paymentId,
                'status' => $validated['status'],
                'reviewed_by' => $admin->id,
                'admin_note' => $validated['admin_note'] ?? null,
            ],
        ]);
    }

    /**
     * Proses verifikasi dari halaman admin.
     */
    public function reviewWeb(Request $request, $paymentId)
    {
        $admin = $request->user();

        $validated = $request->validate([
            'status' => ['required', 'in:paid,rejected'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $result = $this->processReview(
            $paymentId,
            $validated,
            $admin
        );

        if ($result !== 'success') {
            $messages = [
                'not_found' => 'Pembayaran tidak ditemukan.',
                'already_reviewed' => 'Pembayaran sudah pernah diperiksa.',
                'proof_missing' => 'Bukti pembayaran belum tersedia.',
            ];

            return back()->with('error', $messages[$result]);
        }

        $message = $validated['status'] === 'paid'
            ? 'Pembayaran berhasil disetujui.'
            : 'Pembayaran berhasil ditolak.';

        return redirect()
            ->route('admin.class-payments.index')
            ->with('success', $message);
    }
}
