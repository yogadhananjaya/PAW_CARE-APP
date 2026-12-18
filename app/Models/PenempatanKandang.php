<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenempatanKandang extends Model
{
    protected $table = 'penempatan_kandang';
    protected $primaryKey = 'id_penempatan';

    protected $fillable = [
        'kode_penempatan_kandang',
        'id_hewan',
        'id_kandang',
        'tanggal_masuk',
        'tanggal_keluar',
        'status',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
    ];

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'id_hewan', 'id_hewan');
    }

    public function kandang(): BelongsTo
    {
        return $this->belongsTo(Kandang::class, 'id_kandang', 'id_kandang');
    }
}
