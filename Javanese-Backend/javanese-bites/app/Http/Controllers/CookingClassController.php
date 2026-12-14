<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CookingClassController extends Controller
{
    /**
     * Menampilkan daftar kelas memasak untuk semua pengunjung.
     * menggunakan pilihan jadwal langsung.
     */
    public function index()
    {
        $classes = DB::table('cooking_classes')
            ->join(
                'chefs',
                'cooking_classes.chef_id',
                '=',
                'chefs.id'
            )
            ->join(
                'kuliner',
                'cooking_classes.id_kuliner',
                '=',
                'kuliner.id_kuliner'
            )
            ->join(
                'class_packages',
                'cooking_classes.id',
                '=',
                'class_packages.cooking_class_id'
            )
            ->where('cooking_classes.is_active', 1)
            ->where('class_packages.is_active', 1)
            ->where('chefs.is_active', 1)
            ->select(
                'cooking_classes.id as class_id',
                'cooking_classes.title',
                'cooking_classes.description',

                'kuliner.id_kuliner',
                'kuliner.nama_kuliner',

                'chefs.id as chef_id',
                'chefs.name as chef_name',
                'chefs.photo_path',
                'chefs.expertise',

                'class_packages.id as class_package_id',
                'class_packages.meeting_count',
                'class_packages.price',
                'class_packages.price_at_chef',
                'class_packages.price_home_service'
            )
            ->orderBy('cooking_classes.id')
            ->orderBy('class_packages.id')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kelas memasak berhasil diambil.',
            'data' => $classes,
        ]);
    }

    /**
     * Menampilkan jadwal dan tautan Zoom peserta yang sudah membayar.
     * Menggunakan class_enrollment_id untuk mendukung booking baru.
     */
    public function mySchedules(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $schedules = DB::table('class_schedules')
            ->join(
                'class_enrollments',
                'class_schedules.class_enrollment_id',
                '=',
                'class_enrollments.id'
            )
            ->join(
                'class_payments',
                'class_enrollments.id',
                '=',
                'class_payments.class_enrollment_id'
            )
            ->join(
                'class_packages',
                'class_enrollments.class_package_id',
                '=',
                'class_packages.id'
            )
            ->join(
                'cooking_classes',
                'class_packages.cooking_class_id',
                '=',
                'cooking_classes.id'
            )
            ->leftJoin(
                'class_batches',
                'class_enrollments.class_batch_id',
                '=',
                'class_batches.id'
            )
            ->where('class_enrollments.user_id', $user->id)
            ->where('class_enrollments.status', 'paid')
            ->where('class_payments.status', 'paid')
            ->whereNotNull('class_schedules.meeting_url')
            ->where('class_schedules.meeting_url', '<>', '')
            ->select(
                'class_enrollments.id as enrollment_id',
                'cooking_classes.title',
                'class_batches.name as batch_name',
                'class_packages.meeting_count',
                'class_schedules.id as schedule_id',
                'class_schedules.meeting_number',
                'class_schedules.starts_at',
                'class_schedules.meeting_url'
            )
            ->orderBy('class_schedules.starts_at')
            ->orderBy('class_schedules.meeting_number')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Jadwal kelas berhasil diambil.',
            'data' => $schedules,
        ]);
    }
}
