<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Daerah extends Model
{
    protected $table = 'kota_kabupaten';

    protected $primaryKey = 'id_daerah';

    public $timestamps = false;

    protected $fillable = [
    'id_provinsi',
    'nama_daerah',
    'jenis_daerah',
    'foto_daerah',
];

    public function provinsi(): BelongsTo
    {
        return $this->belongsTo(Provinsi::class, 'id_provinsi', 'id_provinsi');
    }

    public function kuliners(): HasMany
    {
        return $this->hasMany(Kuliner::class, 'id_daerah', 'id_daerah');
    }
}
