<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donasi extends Model
{
    protected $table = 'donasi';
    protected $primaryKey = 'id_donasi';

    protected $fillable = [
        'kode_donasi',
        'id_pengadopsi',
        'nama_donatur',
        'nominal',
        'kategori',
        'keterangan',
        'tanggal',
        'metode_pembayaran',
        'url_bukti',
        'status_konfirmasi',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'tanggal' => 'date',
    ];

    public function pengadopsi(): BelongsTo
    {
        return $this->belongsTo(Pengadopsi::class, 'id_pengadopsi', 'id_pengadopsi');
    }
}
