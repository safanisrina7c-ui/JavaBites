<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ClassEnrollment extends Model
{
    protected $fillable = [
        'user_id',
        'class_batch_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(
            ClassBatch::class,
            'class_batch_id'
        );
    }

    public function payment(): HasOne
    {
        return $this->hasOne(ClassPayment::class);
    }
}
