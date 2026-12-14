<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PesanBantuan extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'kategori',
        'subjek',
        'pesan',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function balasan(): HasMany
    {
        return $this->hasMany(BalasanPesanBantuan::class)
            ->orderBy('created_at');
    }
}
