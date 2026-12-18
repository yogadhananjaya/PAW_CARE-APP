<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ras extends Model
{
    protected $table = 'ras';
    protected $primaryKey = 'id_ras';

    protected $fillable = [
        'kode_ras',
        'id_jenis',
        'nama_ras',
    ];

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisHewan::class, 'id_jenis', 'id_jenis');
    }

    public function hewan(): HasMany
    {
        return $this->hasMany(Hewan::class, 'id_ras', 'id_ras');
    }
}
