<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClassEnrollmentHistoryController extends Controller
{
    /**
     * Menampilkan riwayat pendaftaran milik pengguna yang login.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Pastikan pengguna sudah login.
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        // Ambil riwayat booking berdasarkan akun pengguna.
        $enrollments = DB::table('class_enrollments')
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
            ->join(
                'chefs',
                'cooking_classes.chef_id',
                '=',
                'chefs.id'
            )
            ->leftJoin(
                'class_payments',
                'class_enrollments.id',
                '=',
                'class_payments.class_enrollment_id'
            )
            ->where('class_enrollments.user_id', $user->id)
            ->select(
                'class_enrollments.id as enrollment_id',
                'cooking_classes.title as class_title',
                'cooking_classes.description as class_description',
                'chefs.name as chef_name',
                'class_batches.id as batch_id',
                'class_batches.name as batch_name',
                'class_packages.meeting_count',
                'class_packages.price',
                'class_payments.id as payment_id',
                'class_payments.amount',
                'class_payments.status as payment_status',
                'class_payments.payment_due_at',
                'class_enrollments.created_at as registered_at'
            )
            ->orderByDesc('class_enrollments.created_at')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat pendaftaran berhasil diambil.',
            'data' => $enrollments,
        ]);
    }
}
