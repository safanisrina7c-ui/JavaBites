<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provinsi extends Model
{
    protected $table = 'provinsi';

    protected $primaryKey = 'id_provinsi';

    public $timestamps = false;

    protected $fillable = [
        'nama_provinsi',
    ];

    public function daerah(): HasMany
    {
        return $this->hasMany(Daerah::class, 'id_provinsi', 'id_provinsi');
    }
}
