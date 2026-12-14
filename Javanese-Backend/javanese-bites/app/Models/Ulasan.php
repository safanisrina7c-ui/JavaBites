<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $primaryKey = 'id_ulasan';

    public $timestamps = false;

    protected $fillable = [
        'id_kuliner',
        'nama_pengguna',
        'rating',
        'komentar',
        'tanggal_ulasan',
    ];

    public function kuliner(): BelongsTo
    {
        return $this->belongsTo(Kuliner::class, 'id_kuliner', 'id_kuliner');
    }
}
