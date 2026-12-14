<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resep extends Model
{
    protected $table = 'resep';

    protected $primaryKey = 'id_resep';

    public $timestamps = false;

    protected $fillable = [
        'id_kuliner',
        'bahan',
        'cara_pembuatan',
        'waktu_persiapan',
        'waktu_memasak',
        'porsi',
    ];

    public function kuliner(): BelongsTo
    {
        return $this->belongsTo(Kuliner::class, 'id_kuliner', 'id_kuliner');
    }

    public function ingredients(): HasMany
    {
        return $this->hasMany(BahanKuliner::class, 'id_resep', 'id_resep')
            ->orderBy('id_bahan');
    }

    public function steps(): HasMany
    {
        return $this->hasMany(LangkahResep::class, 'id_resep', 'id_resep')
            ->orderBy('nomor_langkah');
    }

    public function getAdminIngredientsAttribute(): string
    {
        if (array_key_exists('bahan', $this->attributes)) {
            return (string) $this->attributes['bahan'];
        }

        return $this->relationLoaded('ingredients')
            ? $this->ingredients->map(fn (BahanKuliner $ingredient): string => "{$ingredient->nama_bahan} | {$ingredient->jumlah}")->implode("\n")
            : '';
    }

    public function getAdminStepsAttribute(): string
    {
        if (array_key_exists('cara_pembuatan', $this->attributes)) {
            return (string) $this->attributes['cara_pembuatan'];
        }

        return $this->relationLoaded('steps')
            ? $this->steps->pluck('instruksi')->implode("\n")
            : '';
    }
}
