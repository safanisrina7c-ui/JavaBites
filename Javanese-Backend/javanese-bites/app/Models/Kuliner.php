<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kuliner extends Model
{
    protected $table = 'kuliner';

    protected $primaryKey = 'id_kuliner';

    public $timestamps = false;

    protected $fillable = [
        'id_kategori',
        'id_daerah',
        'nama_kuliner',
        'deskripsi',
        'sejarah',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function daerah(): BelongsTo
    {
        return $this->belongsTo(Daerah::class, 'id_daerah', 'id_daerah');
    }

    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class, 'id_kuliner', 'id_kuliner');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'id_kuliner', 'id_kuliner');
    }

    public function sejarahKuliner(): HasMany
    {
        return $this->hasMany(SejarahKuliner::class, 'id_kuliner', 'id_kuliner');
    }

    public function cookingClasses(): HasMany
    {
        return $this->hasMany(CookingClass::class, 'id_kuliner', 'id_kuliner');
    }
}
