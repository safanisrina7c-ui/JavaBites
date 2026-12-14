<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassPackage extends Model
{
    protected $fillable = [
        'cooking_class_id',
        'meeting_count',
        'price',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'meeting_count' => 'integer',
            'price' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function cookingClass(): BelongsTo
    {
        return $this->belongsTo(CookingClass::class);
    }

    public function batches(): HasMany
    {
        return $this->hasMany(ClassBatch::class);
    }
}
