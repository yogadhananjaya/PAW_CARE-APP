<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengguna extends Model
{
    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'kode_pengguna',
        'nama_lengkap',
        'jabatan',
        'kontak',
        'nama_pengguna',
        'kata_sandi',
        'role',
        'status',
    ];

    protected $hidden = ['kata_sandi'];

    public function pengadopsi(): HasOne
    {
        return $this->hasOne(Pengadopsi::class, 'id_pengguna', 'id_pengguna');
    }

    public function riwayatKesehatan(): HasMany
    {
        return $this->hasMany(RiwayatKesehatan::class, 'id_pengguna', 'id_pengguna');
    }
}
