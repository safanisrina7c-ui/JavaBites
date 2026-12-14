<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BahanKuliner extends Model
{
    protected $table = 'bahan_kuliner';

    protected $primaryKey = 'id_bahan';

    public $timestamps = false;

    protected $fillable = [
        'id_resep',
        'nama_bahan',
        'jumlah',
    ];

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'id_resep', 'id_resep');
    }
}
