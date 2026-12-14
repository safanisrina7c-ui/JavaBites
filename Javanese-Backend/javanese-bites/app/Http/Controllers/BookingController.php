<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class BookingController extends Controller
{
    public function checkout()
    {
        $packages = DB::table('class_packages')
            ->where('is_active', 1)
            ->orderBy('meeting_count')
            ->get();

        return view('booking.checkout', [
            'packages'       => $packages,
            'snapJs'         => config('midtrans.snap_js'),
            'clientKey'      => config('midtrans.client_key'),
            'snapResult'     => session('snap_result'),
            'errorMessage'   => session('booking_error'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'        => ['required', 'string', 'max:120'],
            'customer_email'       => ['required', 'email', 'max:150'],
            'chef_id'              => ['required', 'integer', 'min:1'],
            'package_id'           => ['required', 'integer', 'exists:class_packages,id'],
            'batch_id'             => ['nullable', 'integer'],
            'location_type'        => ['required', 'in:AT_CHEF,HOME_SERVICE'],
            'user_address'         => ['nullable', 'required_if:location_type,HOME_SERVICE', 'string', 'max:500'],
            'schedule_starts_at'   => ['required', 'array', 'min:1'],
            'schedule_starts_at.*' => ['required', 'date'],
        ]);

        try {
            $result = DB::transaction(function () use ($validated) {
                $package = DB::table('class_packages')
                    ->where('id', $validated['package_id'])
                    ->where('is_active', 1)
                    ->first();

                if (!$package) {
                    throw new \RuntimeException('Paket kelas tidak ditemukan atau tidak aktif.');
                }

                $requiredMeetings = (int) $package->meeting_count;
                $slots = $validated['schedule_starts_at'];

                if (count($slots) !== $requiredMeetings) {
                    throw new \InvalidArgumentException("Pilih {$requiredMeetings} jadwal pertemuan sekaligus sebelum bayar.");
                }

                $totalAmount = $validated['location_type'] === 'HOME_SERVICE'
                    ? (float) ($package->price_home_service ?? $package->price)
                    : (float) ($package->price_at_chef ?? $package->price);

                foreach ($slots as $rawDt) {
                    $dt = Carbon::parse($rawDt)->format('Y-m-d H:i:s');
                    $conflict = DB::table('class_schedules')
                        ->where('chef_id', $validated['chef_id'])
                        ->where('starts_at', $dt)
                        ->where('is_available', 0)
                        ->where('schedule_status', 'LOCKED')
                        ->exists();

                    if ($conflict) {
                        throw new \RuntimeException("Jadwal {$dt} sudah terkunci untuk chef tersebut.");
                    }
                }

                $enrollmentId = DB::table('class_enrollments')->insertGetId([
                    'user_id'          => auth()->id() ?? 1,
                    'class_batch_id'   => $validated['batch_id'] ?? null,
                    'chef_id'          => $validated['chef_id'],
                    'class_package_id' => $package->id,
                    'location_type'    => $validated['location_type'],
                    'user_address'     => $validated['location_type'] === 'HOME_SERVICE'
                        ? trim((string) $validated['user_address'])
                        : null,
                    'total_amount'     => $totalAmount,
                    'status'           => 'pending',
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                foreach ($slots as $index => $rawDt) {
                    DB::table('class_schedules')->insert([
                        'class_batch_id'      => $validated['batch_id'] ?? null,
                        'class_enrollment_id' => $enrollmentId,
                        'chef_id'             => $validated['chef_id'],
                        'meeting_number'      => $index + 1,
                        'starts_at'           => Carbon::parse($rawDt)->format('Y-m-d H:i:s'),
                        'is_available'        => 1, // Dikunci permanen (0) saat status pembayaran paid
                        'schedule_status'     => 'LOCKED',
                        'created_at'          => now(),
                        'updated_at'          => now(),
                    ]);
                }

                $orderId = 'JB-' . now()->format('YmdHis') . '-' . random_int(1000, 9999);

                $response = Http::withBasicAuth(config('midtrans.server_key'), '')
                    ->acceptJson()
                    ->post(config('midtrans.snap_url'), [
                        'transaction_details' => [
                            'order_id'     => $orderId,
                            'gross_amount' => (int) round($totalAmount),
                        ],
                        'customer_details' => [
                            'first_name' => $validated['customer_name'],
                            'email'      => $validated['customer_email'],
                        ],
                    ]);

                if (!$response->successful() || empty($response->json('token'))) {
                    throw new \RuntimeException('Gagal meminta Snap token dari Midtrans: ' . $response->body());
                }

                $snapToken = $response->json('token');
                $redirectUrl = $response->json('redirect_url');

                DB::table('class_payments')->insert([
                    'class_enrollment_id' => $enrollmentId,
                    'amount'              => $totalAmount,
                    'status'              => 'pending_payment',
                    'payment_due_at'      => now()->addDay(),
                    'midtrans_order_id'   => $orderId,
                    'snap_token'          => $snapToken,
                    'snap_redirect_url'   => $redirectUrl,
                    'transaction_status'  => 'pending',
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);

                return [
                    'enrollment_id' => $enrollmentId,
                    'order_id'      => $orderId,
                    'snap_token'    => $snapToken,
                ];
            });

            return redirect()
                ->route('booking.checkout')
                ->with('snap_result', $result);
        } catch (\Throwable $e) {
            return redirect()
                ->route('booking.checkout')
                ->withInput()
                ->with('booking_error', $e->getMessage());
        }
    }

    public function confirmation(int $enrollment)
    {
        $booking = DB::table('class_enrollments as e')
            ->leftJoin('class_packages as p', 'p.id', '=', 'e.class_package_id')
            ->leftJoin('class_payments as pay', 'pay.class_enrollment_id', '=', 'e.id')
            ->select(
                'e.*',
                'p.meeting_count',
                'pay.midtrans_order_id',
                'pay.status as payment_status',
                'pay.paid_at'
            )
            ->where('e.id', $enrollment)
            ->first();

        $schedules = DB::table('class_schedules')
            ->where('class_enrollment_id', $enrollment)
            ->orderBy('meeting_number')
            ->get();

        $scheduleLines = [];
        foreach ($schedules as $s) {
            $scheduleLines[] = "- Pertemuan {$s->meeting_number}: " . Carbon::parse($s->starts_at)->format('d M Y H:i');
        }

        $lokasiLabel = ($booking->location_type ?? '') === 'HOME_SERVICE'
            ? 'Home Service (' . ($booking->user_address ?? '-') . ')'
            : 'At Chef (Studio Chef)';

        $waTemplate = "Halo Admin Javanese Bites, konfirmasi booking kelas:\n"
            . "Order ID: " . ($booking->midtrans_order_id ?? '-') . "\n"
            . "Enrollment ID: #{$enrollment}\n"
            . "Lokasi: {$lokasiLabel}\n"
            . "Total Bayar: Rp " . number_format((float) ($booking->total_amount ?? 0), 0, ',', '.') . "\n"
            . "Jadwal:\n" . implode("\n", $scheduleLines) . "\n"
            . "Catatan: Reschedule maks 1x & min H-24.";

        $waUrl = 'https://wa.me/' . config('midtrans.admin_wa') . '?text=' . urlencode($waTemplate);

        return view('booking.confirmation', [
            'booking'     => $booking,
            'schedules'   => $schedules,
            'lokasiLabel' => $lokasiLabel,
            'waTemplate'  => $waTemplate,
            'waUrl'       => $waUrl,
        ]);
    }

    public function reschedule(Request $request, int $schedule)
    {
        $request->validate([
            'new_starts_at' => ['required', 'date'],
        ]);

        try {
            DB::transaction(function () use ($request, $schedule) {
                $current = DB::table('class_schedules')->where('id', $schedule)->first();
                if (!$current) {
                    throw new \RuntimeException('Jadwal tidak ditemukan.');
                }

                if (str_contains(strtoupper((string) $current->schedule_status), 'RESCHEDULE')) {
                    throw new \RuntimeException('Jadwal sudah pernah di-reschedule (maksimal 1x).');
                }

                if (now()->diffInSeconds(Carbon::parse($current->starts_at), false) < 86400) {
                    throw new \RuntimeException('Reschedule minimal diajukan H-24 jam sebelum jadwal.');
                }

                $newDt = Carbon::parse($request->input('new_starts_at'))->format('Y-m-d H:i:s');
                $conflict = DB::table('class_schedules')
                    ->where('chef_id', $current->chef_id)
                    ->where('starts_at', $newDt)
                    ->where('is_available', 0)
                    ->where('schedule_status', 'LOCKED')
                    ->exists();

                if ($conflict) {
                    throw new \RuntimeException('Jadwal baru sudah terkunci untuk chef tersebut.');
                }

                DB::table('class_schedules')
                    ->where('id', $schedule)
                    ->update([
                        'starts_at'       => $newDt,
                        'is_available'    => 0,
                        'schedule_status' => 'LOCKED',
                        'updated_at'      => now(),
                    ]);
            });

            return back()->with('success', 'Jadwal berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}