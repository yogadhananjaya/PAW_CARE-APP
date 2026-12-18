<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Hewan extends Model
{
    protected $table = 'hewan';
    protected $primaryKey = 'id_hewan';

    protected $fillable = [
        'kode_hewan',
        'id_ras',
        'id_jenis',
        'nama_hewan',
        'estimasi_umur',
        'jenis_kelamin',
        'tanggal_lahir',
        'status_adopsi',
        'rekomendasi_adopsi',
        'sumber_intake',
        'nama_donatur',
        'kontak_donatur',
        'tanggal_intake',
        'keterangan_intake',
        'url_foto_hewan',
        'deskripsi',
        'hobi',
        'funfact',
    ];

    protected $casts = [
        'estimasi_umur' => 'integer',
        'rekomendasi_adopsi' => 'boolean',
        'tanggal_lahir' => 'date',
        'tanggal_intake' => 'date',
    ];

    protected static function booted(): void
    {
        static::saving(function (Hewan $hewan) {
            if ($hewan->tanggal_lahir) {
                $hewan->estimasi_umur = max(0, (int) Carbon::parse($hewan->tanggal_lahir)->diffInMonths(now()));
            }
        });
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisHewan::class, 'id_jenis', 'id_jenis');
    }

    public function ras(): BelongsTo
    {
        return $this->belongsTo(Ras::class, 'id_ras', 'id_ras');
    }

    public function riwayatKesehatan(): HasMany
    {
        return $this->hasMany(RiwayatKesehatan::class, 'id_hewan', 'id_hewan');
    }

    public function penempatanKandang(): HasMany
    {
        return $this->hasMany(PenempatanKandang::class, 'id_hewan', 'id_hewan');
    }

    public function kandangAktif(): HasOne
    {
        return $this->hasOne(PenempatanKandang::class, 'id_hewan', 'id_hewan')
            ->where('status', 'Aktif');
    }

    public function jadwalKunjungan(): HasMany
    {
        return $this->hasMany(JadwalKunjungan::class, 'id_hewan', 'id_hewan');
    }

    public function transaksiAdopsi(): HasMany
    {
        return $this->hasMany(TransaksiAdopsi::class, 'id_hewan', 'id_hewan');
    }
}
