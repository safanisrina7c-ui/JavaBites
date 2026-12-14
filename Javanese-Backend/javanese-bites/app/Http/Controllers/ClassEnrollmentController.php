<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ClassEnrollmentController extends Controller
{
    private const DEFAULT_DURATION_MINUTES = 120;
    private const PAYMENT_HOLD_HOURS = 24;

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_package_id' => ['required', 'integer', 'exists:class_packages,id'],
            'chef_id' => ['required', 'integer', 'exists:chefs,id'],
            'location_type' => ['required', Rule::in(['AT_CHEF', 'HOME_SERVICE'])],
            'user_address' => ['nullable', 'string', 'max:500', 'required_if:location_type,HOME_SERVICE'],
            'schedules' => ['required', 'array', 'min:1'],
            'schedules.*.starts_at' => ['required', 'date', 'after:now'],
            'phone' => [
                'required',
                'string',
                'max:30',
                'regex:/^[0-9+\-\s]{9,20}$/',
            ],
        ]);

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
                'message' => 'Admin tidak dapat mendaftar kelas.',
            ], 403);
        }

        return DB::transaction(function () use ($user, $validated) {
            $hasDurationOnClass = Schema::hasColumn('cooking_classes', 'duration_minutes');
            $hasDurationOnPackage = Schema::hasColumn('class_packages', 'duration_minutes');

            $selectColumns = [
                'class_packages.id',
                'class_packages.meeting_count',
                'class_packages.price',
                'class_packages.price_at_chef',
                'class_packages.price_home_service',
            ];

            if ($hasDurationOnPackage) {
                $selectColumns[] = 'class_packages.duration_minutes as package_duration_minutes';
            }

            if ($hasDurationOnClass) {
                $selectColumns[] = 'cooking_classes.duration_minutes as class_duration_minutes';
            }

            $package = DB::table('class_packages')
                ->join(
                    'cooking_classes',
                    'class_packages.cooking_class_id',
                    '=',
                    'cooking_classes.id'
                )
                ->where('class_packages.id', $validated['class_package_id'])
                ->where('class_packages.is_active', 1)
                ->where('cooking_classes.is_active', 1)
                ->select($selectColumns)
                ->first();

            if (!$package) {
                return response()->json([
                    'success' => false,
                    'message' => 'Paket atau kelas sudah tidak tersedia.',
                ], 404);
            }

            $expectedMeetings = max(1, (int) ($package->meeting_count ?? 1));
            if (count($validated['schedules']) !== $expectedMeetings) {
                return response()->json([
                    'success' => false,
                    'message' => "Paket ini membutuhkan tepat {$expectedMeetings} jadwal pertemuan.",
                ], 422);
            }

            $chef = DB::table('chefs')
                ->where('id', $validated['chef_id'])
                ->where('is_active', 1)
                ->lockForUpdate()
                ->first();

            if (!$chef) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chef tidak tersedia.',
                ], 404);
            }

            $durationMinutes = (int) (
                ($package->package_duration_minutes ?? null)
                ?: ($package->class_duration_minutes ?? null)
                ?: self::DEFAULT_DURATION_MINUTES
            );
            $durationMinutes = max(30, $durationMinutes);

            $amount = $validated['location_type'] === 'HOME_SERVICE'
                ? ($package->price_home_service ?? $package->price)
                : ($package->price_at_chef ?? $package->price);

            // Bersihkan pembayaran pending yang sudah lewat jatuh tempo agar slot tidak tersangkut
            $expiredPaymentIds = DB::table('class_payments')
                ->where('status', 'pending_payment')
                ->whereNotNull('payment_due_at')
                ->where('payment_due_at', '<=', now())
                ->pluck('id');

            if ($expiredPaymentIds->isNotEmpty()) {
                DB::table('class_payments')
                    ->whereIn('id', $expiredPaymentIds)
                    ->update([
                        'status' => 'expired',
                        'updated_at' => now(),
                    ]);
            }

            $parsedSchedules = [];
            foreach ($validated['schedules'] as $index => $item) {
                $start = Carbon::parse($item['starts_at']);
                $end = (clone $start)->addMinutes($durationMinutes);

                // Cek irisan rentang waktu [start, end) pada jadwal chef yang sedang LOCKED
                $existingLocked = DB::table('class_schedules')
                    ->join(
                        'class_enrollments',
                        'class_schedules.class_enrollment_id',
                        '=',
                        'class_enrollments.id'
                    )
                    ->where('class_schedules.chef_id', $chef->id)
                    ->where('class_schedules.schedule_status', 'LOCKED')
                    ->whereIn('class_enrollments.status', ['pending', 'paid'])
                    ->select('class_schedules.starts_at')
                    ->get();

                foreach ($existingLocked as $locked) {
                    $existingStart = Carbon::parse($locked->starts_at);
                    $existingEnd = (clone $existingStart)->addMinutes($durationMinutes);

                    if ($existingStart->lt($end) && $existingEnd->gt($start)) {
                        return response()->json([
                            'success' => false,
                            'message' => "Jadwal pertemuan ke-" . ($index + 1) . " ({$start->format('d M Y H:i')}) bentrok dengan jadwal chef yang sudah terkunci.",
                        ], 409);
                    }
                }

                $parsedSchedules[] = [
                    'meeting_number' => $index + 1,
                    'starts_at' => $start,
                    'ends_at' => $end,
                ];
            }

            $now = now();
            $paymentDueAt = (clone $now)->addHours(self::PAYMENT_HOLD_HOURS);

            $enrollmentData = [
                'user_id' => $user->id,
                'phone' => trim($validated['phone']),
                'chef_id' => $chef->id,
                'class_package_id' => $package->id,
                'location_type' => $validated['location_type'],
                'user_address' => $validated['location_type'] === 'HOME_SERVICE'
                    ? trim($validated['user_address'])
                    : null,
                'total_amount' => $amount,
                'status' => 'pending',
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (Schema::hasColumn('class_enrollments', 'class_batch_id')) {
                $enrollmentData['class_batch_id'] = null;
            }

            $enrollmentId = DB::table('class_enrollments')->insertGetId($enrollmentData);

            foreach ($parsedSchedules as $sched) {
                $scheduleData = [
                    'class_enrollment_id' => $enrollmentId,
                    'chef_id' => $chef->id,
                    'meeting_number' => $sched['meeting_number'],
                    'starts_at' => $sched['starts_at'],
                    'is_available' => 0,
                    'schedule_status' => 'LOCKED',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];

                if (Schema::hasColumn('class_schedules', 'class_batch_id')) {
                    $scheduleData['class_batch_id'] = null;
                }

                DB::table('class_schedules')->insert($scheduleData);
            }

            $paymentId = DB::table('class_payments')->insertGetId([
                'class_enrollment_id' => $enrollmentId,
                'amount' => $amount,
                'status' => 'pending_payment',
                'payment_due_at' => $paymentDueAt,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran kelas berhasil dan seluruh jadwal telah dikunci.',
                'data' => [
                    'enrollment_id' => $enrollmentId,
                    'payment_id' => $paymentId,
                    'chef_id' => $chef->id,
                    'class_package_id' => $package->id,
                    'location_type' => $validated['location_type'],
                    'duration_minutes' => $durationMinutes,
                    'amount' => $amount,
                    'schedules' => $parsedSchedules,
                    'payment_status' => 'pending_payment',
                    'payment_due_at' => $paymentDueAt,
                ],
            ], 201);
        });
    }
}