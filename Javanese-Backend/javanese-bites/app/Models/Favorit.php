<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Favorit extends Model
{
    protected $table = 'favorit';

    protected $primaryKey = 'id_favorit';

    protected $fillable = [
        'user_id',
        'id_kuliner',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kuliner(): BelongsTo
    {
        return $this->belongsTo(Kuliner::class, 'id_kuliner', 'id_kuliner');
    }
}
