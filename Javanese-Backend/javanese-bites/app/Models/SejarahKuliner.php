<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SejarahKuliner extends Model
{
    protected $table = 'sejarah_kuliner';

    protected $primaryKey = 'id_sejarah';

    public $timestamps = false;

    protected $fillable = [
        'id_kuliner',
        'sejarah',
    ];

    public function kuliner(): BelongsTo
    {
        return $this->belongsTo(Kuliner::class, 'id_kuliner', 'id_kuliner');
    }
}
