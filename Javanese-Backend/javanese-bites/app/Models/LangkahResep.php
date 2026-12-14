<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LangkahResep extends Model
{
    protected $table = 'langkah_resep';

    protected $primaryKey = 'id_langkah';

    public $timestamps = false;

    protected $fillable = [
        'id_resep',
        'nomor_langkah',
        'instruksi',
    ];

    protected function casts(): array
    {
        return ['nomor_langkah' => 'integer'];
    }

    public function resep(): BelongsTo
    {
        return $this->belongsTo(Resep::class, 'id_resep', 'id_resep');
    }
}
