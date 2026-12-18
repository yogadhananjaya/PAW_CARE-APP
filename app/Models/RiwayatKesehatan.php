<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class RiwayatKesehatan extends Model
{
    use SoftDeletes;

    protected $table = 'riwayat_kesehatan';
    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'kode_riwayat_kesehatan',
        'id_hewan',
        'id_pengguna',
        'tipe',
        'id_vaksin',
        'tanggal',
        'deskripsi',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'id_hewan', 'id_hewan');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function vaksin(): BelongsTo
    {
        return $this->belongsTo(Vaksin::class, 'id_vaksin', 'id_vaksin');
    }
}
