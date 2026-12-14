<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CookingClass extends Model
{
    protected $fillable = [
        'chef_id',
        'id_kuliner',
        'title',
        'description',
        'class_type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'id_kuliner' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function chef(): BelongsTo
    {
        return $this->belongsTo(Chef::class);
    }

    public function kuliner(): BelongsTo
    {
        return $this->belongsTo(
            Kuliner::class,
            'id_kuliner',
            'id_kuliner'
        );
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ClassPackage::class);
    }
}
