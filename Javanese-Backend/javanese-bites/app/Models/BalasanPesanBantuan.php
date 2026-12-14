<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BalasanPesanBantuan extends Model
{
    protected $fillable = [
        'pesan_bantuan_id',
        'admin_id',
        'pesan',
    ];

    public function pesanBantuan(): BelongsTo
    {
        return $this->belongsTo(PesanBantuan::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
