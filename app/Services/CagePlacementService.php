<?php

namespace App\Services;

use App\Models\Kandang;
use App\Models\PenempatanKandang;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CagePlacementService
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    public function placeAnimal(int $hewanId, int $kandangId, string $tanggalMasuk): PenempatanKandang
    {
        return DB::transaction(function () use ($hewanId, $kandangId, $tanggalMasuk) {
            $kandang = Kandang::lockForUpdate()->findOrFail($kandangId);

            $alreadyInSameCage = PenempatanKandang::where('id_hewan', $hewanId)
                ->where('id_kandang', $kandangId)
                ->where('status', 'Aktif')
                ->exists();

            if ($alreadyInSameCage) {
                throw new InvalidArgumentException('Hewan sudah aktif berada di kandang pilihan tersebut.');
            }

            $occupiedCount = PenempatanKandang::where('id_kandang', $kandangId)
                ->where('status', 'Aktif')
                ->count();

            if ($occupiedCount >= $kandang->kapasitas || $kandang->status === 'Perbaikan') {
                throw new InvalidArgumentException('Kandang sudah penuh atau sedang dalam perbaikan.');
            }

            // Keluarkan dari kandang lama jika masih aktif
            $oldPlacements = PenempatanKandang::where('id_hewan', $hewanId)
                ->where('status', 'Aktif')
                ->get();

            foreach ($oldPlacements as $old) {
                $old->update([
                    'status' => 'Riwayat',
                    'tanggal_keluar' => $tanggalMasuk,
                ]);
                $this->syncCageStatus($old->id_kandang);
            }

            $placement = PenempatanKandang::create([
                'kode_penempatan_kandang' => $this->codeGenerator->generate('penempatan_kandang', 'kode_penempatan_kandang', 'PK'),
                'id_hewan' => $hewanId,
                'id_kandang' => $kandangId,
                'tanggal_masuk' => $tanggalMasuk,
                'status' => 'Aktif',
            ]);

            $this->syncCageStatus($kandangId);

            return $placement;
        });
    }

    public function releaseAnimal(PenempatanKandang $placement, ?string $tanggalKeluar = null): void
    {
        DB::transaction(function () use ($placement, $tanggalKeluar) {
            $placement->update([
                'status' => 'Riwayat',
                'tanggal_keluar' => $tanggalKeluar ?? now()->toDateString(),
            ]);

            $this->syncCageStatus($placement->id_kandang);
        });
    }

    public function syncCageStatus(int $kandangId): void
    {
        $kandang = Kandang::find($kandangId);
        if (! $kandang || $kandang->status === 'Perbaikan') {
            return;
        }

        $activeCount = PenempatanKandang::where('id_kandang', $kandangId)
            ->where('status', 'Aktif')
            ->count();

        $kandang->update([
            'status' => $activeCount >= $kandang->kapasitas ? 'Penuh' : 'Tersedia',
        ]);
    }
}
