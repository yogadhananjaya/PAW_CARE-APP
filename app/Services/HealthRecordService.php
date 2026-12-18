<?php

namespace App\Services;

use App\Models\Hewan;
use App\Models\RiwayatKesehatan;
use App\Models\Vaksin;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class HealthRecordService
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    public function createRecord(array $data, int $penggunaId): RiwayatKesehatan
    {
        return DB::transaction(function () use ($data, $penggunaId) {
            $vaksin = null;

            if ($data['tipe'] === 'Vaksinasi') {
                if (empty($data['id_vaksin'])) {
                    throw new InvalidArgumentException('Jenis vaksin wajib dipilih untuk tindakan Vaksinasi.');
                }

                $vaksin = Vaksin::lockForUpdate()->findOrFail($data['id_vaksin']);
                if ($vaksin->stok <= 0 || $vaksin->status !== 'Tersedia') {
                    throw new InvalidArgumentException('Stok vaksin "' . $vaksin->nama_vaksin . '" tidak mencukupi.');
                }

                $newStock = $vaksin->stok - 1;
                $vaksin->update([
                    'stok' => $newStock,
                    'status' => $newStock === 0 ? 'Habis' : $vaksin->status,
                ]);
            }

            return RiwayatKesehatan::create([
                'kode_riwayat_kesehatan' => $this->codeGenerator->generate('riwayat_kesehatan', 'kode_riwayat_kesehatan', 'RK'),
                'id_hewan' => $data['id_hewan'],
                'id_pengguna' => $penggunaId,
                'tipe' => $data['tipe'],
                'id_vaksin' => $data['tipe'] === 'Vaksinasi' ? $data['id_vaksin'] : null,
                'tanggal' => $data['tanggal'],
                'deskripsi' => $data['deskripsi'],
            ]);
        });
    }

    public function recommendForAdoption(Hewan $hewan): void
    {
        $hasCare = $hewan->riwayatKesehatan()->where('tipe', 'Perawatan')->exists();
        $hasVaccine = $hewan->riwayatKesehatan()->where('tipe', 'Vaksinasi')->exists();

        if (! $hasCare || ! $hasVaccine) {
            throw new InvalidArgumentException('Hewan harus memiliki riwayat Perawatan dan Vaksinasi sebelum direkomendasikan siap adopsi.');
        }

        $hewan->update(['rekomendasi_adopsi' => true]);
    }

    public function approveQuarantineRelease(Hewan $hewan): void
    {
        if ($hewan->status_adopsi !== 'Karantina') {
            throw new InvalidArgumentException('Hanya hewan berstatus Karantina yang dapat dirilis ke status Tersedia.');
        }

        $hewan->update([
            'status_adopsi' => 'Tersedia',
            'rekomendasi_adopsi' => true,
        ]);
    }
}
