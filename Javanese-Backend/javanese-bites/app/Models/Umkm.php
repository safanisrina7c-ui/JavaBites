<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $table = 'umkm';

    protected $primaryKey = 'id_umkm';

    public $timestamps = false;

    protected $fillable = [
        'id_daerah',
        'nama_umkm',
        'alamat_lengkap',
        'kecamatan',
        'kelurahan',
        'kode_pos',
        'no_telepon',
        'link_google_maps',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function daerah()
    {
        return $this->belongsTo(
            Daerah::class,
            'id_daerah',
            'id_daerah'
        );
    }
}
