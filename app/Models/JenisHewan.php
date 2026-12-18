<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisHewan extends Model
{
    protected $table = 'jenis_hewan';
    protected $primaryKey = 'id_jenis';

    protected $fillable = [
        'kode_jenis_hewan',
        'nama_jenis',
    ];

    public function ras(): HasMany
    {
        return $this->hasMany(Ras::class, 'id_jenis', 'id_jenis');
    }

    public function hewan(): HasMany
    {
        return $this->hasMany(Hewan::class, 'id_jenis', 'id_jenis');
    }
}
