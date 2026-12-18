<?php

namespace App\Services;

use App\Models\Hewan;
use App\Models\JadwalKunjungan;
use App\Models\Pengadopsi;
use App\Models\TransaksiAdopsi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AdoptionService
{
    public function __construct(private CodeGeneratorService $codeGenerator)
    {
    }

    /**
     * Check 1-month cooldown policy between non-cancelled adoptions.
     *
     * @return array{allowed: bool, reason: string|null, next_available: string|null}
     */
    public function canAdoptAgain(Pengadopsi $adopter): array
    {
        $lastAdoption = TransaksiAdopsi::where('id_pengadopsi', $adopter->id_pengadopsi)
            ->where('status_kontrak', '!=', 'Batal')
            ->latest('tanggal_adopsi')
            ->first();

        if (! $lastAdoption) {
            return ['allowed' => true, 'reason' => null, 'next_available' => null];
        }

        $nextDate = Carbon::parse($lastAdoption->tanggal_adopsi)->addMonth();
        if (now()->lt($nextDate)) {
            return [
                'allowed' => false,
                'reason' => 'Anda baru saja mengajukan adopsi. Masa tunggu 1 bulan berlaku hingga ' . $nextDate->format('d M Y') . '.',
                'next_available' => $nextDate->format('d M Y'),
            ];
        }

        return ['allowed' => true, 'reason' => null, 'next_available' => null];
    }

    public function submitAdoption(Pengadopsi $adopter, Hewan $hewan, array $visitData): TransaksiAdopsi
    {
        if ($adopter->status_verifikasi !== 'Terverifikasi') {
            throw new InvalidArgumentException('Akun Anda harus terverifikasi KTP sebelum mengajukan adopsi.');
        }

        if ($hewan->status_adopsi !== 'Tersedia') {
            throw new InvalidArgumentException('Hewan ini sedang tidak tersedia untuk diadopsi.');
        }

        $cooldown = $this->canAdoptAgain($adopter);
        if (! $cooldown['allowed']) {
            throw new InvalidArgumentException($cooldown['reason']);
        }

        $hasActiveVisit = JadwalKunjungan::where('id_hewan', $hewan->id_hewan)
            ->whereIn('status_jadwal', ['Menunggu', 'Dikonfirmasi'])
            ->exists();

        if ($hasActiveVisit) {
            throw new InvalidArgumentException('Hewan ini sudah memiliki jadwal kunjungan aktif dari pengadopsi lain.');
        }

        return DB::transaction(function () use ($adopter, $hewan, $visitData) {
            $transaksi = TransaksiAdopsi::create([
                'kode_transaksi_adopsi' => $this->codeGenerator->generate('transaksi_adopsi', 'kode_transaksi_adopsi', 'TX'),
                'id_hewan' => $hewan->id_hewan,
                'id_pengadopsi' => $adopter->id_pengadopsi,
                'tanggal_adopsi' => now()->toDateString(),
                'status_kontrak' => 'Draft',
            ]);

            JadwalKunjungan::create([
                'kode_jadwal_kunjungan' => $this->codeGenerator->generate('jadwal_kunjungan', 'kode_jadwal_kunjungan', 'JK'),
                'id_pengadopsi' => $adopter->id_pengadopsi,
                'id_hewan' => $hewan->id_hewan,
                'metode' => $visitData['metode'],
                'tanggal_jadwal' => $visitData['tanggal_jadwal'],
                'alamat_tujuan' => $visitData['alamat_tujuan'] ?? $adopter->alamat,
                'status_jadwal' => 'Menunggu',
            ]);

            $hewan->update(['status_adopsi' => 'Dalam Proses']);

            return $transaksi;
        });
    }

    public function signByAdopter(TransaksiAdopsi $transaksi, string $signatureData): void
    {
        $transaksi->update([
            'ttd_adopter' => $signatureData,
            'status_kontrak' => 'Ditandatangani',
        ]);
    }

    public function signByAdmin(TransaksiAdopsi $transaksi, string $signatureData, int $adminId): void
    {
        $transaksi->update([
            'ttd_admin' => $signatureData,
            'id_pengguna' => $adminId,
        ]);
    }

    public function activateContract(TransaksiAdopsi $transaksi, int $adminId): void
    {
        DB::transaction(function () use ($transaksi, $adminId) {
            $transaksi->update([
                'status_kontrak' => 'Aktif',
                'id_pengguna' => $adminId,
            ]);

            $transaksi->hewan()->update(['status_adopsi' => 'Diadopsi']);

            JadwalKunjungan::where('id_hewan', $transaksi->id_hewan)
                ->where('id_pengadopsi', $transaksi->id_pengadopsi)
                ->whereIn('status_jadwal', ['Menunggu', 'Dikonfirmasi'])
                ->update(['status_jadwal' => 'Selesai']);
        });
    }

    public function cancelAdoption(TransaksiAdopsi $transaksi): void
    {
        DB::transaction(function () use ($transaksi) {
            $transaksi->update(['status_kontrak' => 'Batal']);

            if ($transaksi->hewan && $transaksi->hewan->status_adopsi === 'Dalam Proses') {
                $transaksi->hewan->update(['status_adopsi' => 'Tersedia']);
            }

            JadwalKunjungan::where('id_hewan', $transaksi->id_hewan)
                ->where('id_pengadopsi', $transaksi->id_pengadopsi)
                ->whereIn('status_jadwal', ['Menunggu', 'Dikonfirmasi'])
                ->update(['status_jadwal' => 'Batal']);
        });
    }
}
