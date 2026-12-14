<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassSchedule extends Model
{
    protected $fillable = [
        'class_batch_id',
        'meeting_number',
        'starts_at',
        'meeting_url',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'meeting_number' => 'integer',
            'starts_at' => 'datetime',
            'is_available' => 'boolean',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(
            ClassBatch::class,
            'class_batch_id'
        );
    }
}
