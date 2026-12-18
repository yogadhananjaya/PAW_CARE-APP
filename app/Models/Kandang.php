<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kandang extends Model
{
    protected $table = 'kandang';
    protected $primaryKey = 'id_kandang';

    protected $fillable = [
        'kode_kandang',
        'nama_kandang',
        'id_jenis',
        'kapasitas',
        'status',
    ];

    protected $casts = [
        'kapasitas' => 'integer',
    ];

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisHewan::class, 'id_jenis', 'id_jenis');
    }

    public function penempatan(): HasMany
    {
        return $this->hasMany(PenempatanKandang::class, 'id_kandang', 'id_kandang');
    }

    public function penempatanAktif(): HasMany
    {
        return $this->hasMany(PenempatanKandang::class, 'id_kandang', 'id_kandang')
            ->where('status', 'Aktif');
    }
}
