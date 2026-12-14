<?php

namespace App\Console\Commands;

use App\Models\ClassPayment;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireClassPayments extends Command
{
    protected $signature = 'payments:expire';

    protected $description = 'Mengubah pembayaran yang melewati batas waktu menjadi expired';

    public function handle(): int
    {
        $updated = DB::table('class_payments')
            ->where('status', ClassPayment::STATUS_PENDING_PAYMENT)
            ->whereNotNull('payment_due_at')
            ->where('payment_due_at', '<', now())
            ->update([
                'status' => ClassPayment::STATUS_EXPIRED,
                'updated_at' => now(),
            ]);

        $this->info("Berhasil memperbarui {$updated} pembayaran kedaluwarsa.");

        return self::SUCCESS;
    }
}
