<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassBatch extends Model
{
    protected $fillable = [
        'class_package_id',
        'name',
        'capacity',
        'registration_deadline',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'registration_deadline' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(
            ClassPackage::class,
            'class_package_id'
        );
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(
            ClassSchedule::class,
            'class_batch_id'
        );
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(
            ClassEnrollment::class,
            'class_batch_id'
        );
    }
}
