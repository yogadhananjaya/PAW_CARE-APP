<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vaksin extends Model
{
    protected $table = 'vaksin';
    protected $primaryKey = 'id_vaksin';

    protected $fillable = [
        'kode_vaksin',
        'nama_vaksin',
        'id_jenis',
        'deskripsi',
        'status',
        'stok',
    ];

    protected $casts = [
        'stok' => 'integer',
    ];

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisHewan::class, 'id_jenis', 'id_jenis');
    }

    public function riwayatKesehatan(): HasMany
    {
        return $this->hasMany(RiwayatKesehatan::class, 'id_vaksin', 'id_vaksin');
    }
}
