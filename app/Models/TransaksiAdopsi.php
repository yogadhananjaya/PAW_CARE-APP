<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiAdopsi extends Model
{
    protected $table = 'transaksi_adopsi';
    protected $primaryKey = 'id_adopsi';

    protected $fillable = [
        'kode_transaksi_adopsi',
        'id_hewan',
        'id_pengadopsi',
        'id_pengguna',
        'tanggal_adopsi',
        'status_kontrak',
        'ttd_adopter',
        'ttd_admin',
    ];

    protected $casts = [
        'tanggal_adopsi' => 'date',
    ];

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'id_hewan', 'id_hewan');
    }

    public function pengadopsi(): BelongsTo
    {
        return $this->belongsTo(Pengadopsi::class, 'id_pengadopsi', 'id_pengadopsi');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
