<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chef extends Model
{
    protected $fillable = [
        'name',
        'photo_path',
        'bio',
        'description',
        'featured_dishes',
        'expertise',
        'experience_years',
        'specialization',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'experience_years' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function classes(): HasMany
    {
        return $this->hasMany(CookingClass::class);
    }
}
