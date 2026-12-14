<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restoran extends Model
{
    protected $table = 'restoran';

    protected $primaryKey = 'id_restoran';

    public $timestamps = false;

    protected $fillable = [
        'id_daerah',
        'nama_restoran',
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
