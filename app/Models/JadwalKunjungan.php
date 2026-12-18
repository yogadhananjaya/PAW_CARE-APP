<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalKunjungan extends Model
{
    protected $table = 'jadwal_kunjungan';
    protected $primaryKey = 'id_jadwal';

    protected $fillable = [
        'kode_jadwal_kunjungan',
        'id_pengadopsi',
        'id_hewan',
        'id_pengguna',
        'metode',
        'tanggal_jadwal',
        'alamat_tujuan',
        'status_jadwal',
    ];

    protected $casts = [
        'tanggal_jadwal' => 'datetime',
    ];

    public function pengadopsi(): BelongsTo
    {
        return $this->belongsTo(Pengadopsi::class, 'id_pengadopsi', 'id_pengadopsi');
    }

    public function hewan(): BelongsTo
    {
        return $this->belongsTo(Hewan::class, 'id_hewan', 'id_hewan');
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
