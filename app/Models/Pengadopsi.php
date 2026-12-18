<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengadopsi extends Model
{
    protected $table = 'pengadopsi';
    protected $primaryKey = 'id_pengadopsi';

    protected $fillable = [
        'kode_pengadopsi',
        'nama_lengkap',
        'nama_pengguna',
        'alamat',
        'no_hp',
        'email',
        'nik',
        'kata_sandi',
        'url_ktp',
        'status_verifikasi',
        'tanggal_verifikasi',
        'catatan_verifikasi',
        'id_pengguna',
    ];

    protected $hidden = ['kata_sandi'];

    protected $casts = [
        'tanggal_verifikasi' => 'date',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function transaksiAdopsi(): HasMany
    {
        return $this->hasMany(TransaksiAdopsi::class, 'id_pengadopsi', 'id_pengadopsi');
    }

    public function jadwalKunjungan(): HasMany
    {
        return $this->hasMany(JadwalKunjungan::class, 'id_pengadopsi', 'id_pengadopsi');
    }

    public function donasi(): HasMany
    {
        return $this->hasMany(Donasi::class, 'id_pengadopsi', 'id_pengadopsi');
    }
}
