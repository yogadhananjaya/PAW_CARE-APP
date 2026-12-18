<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'kode_pembayaran',
        'id_pengadopsi',
        'metode',
        'provider',
        'reference',
        'amount',
        'status',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
    ];

    public function pengadopsi(): BelongsTo
    {
        return $this->belongsTo(Pengadopsi::class, 'id_pengadopsi', 'id_pengadopsi');
    }
}
