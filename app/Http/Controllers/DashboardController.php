<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Hewan;
use App\Models\JadwalKunjungan;
use App\Models\Kandang;
use App\Models\Pengadopsi;
use App\Models\RiwayatKesehatan;
use App\Models\TransaksiAdopsi;
use App\Services\AuthService;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private AuthService $auth)
    {
    }

    public function superAdmin(): View
    {
        $metrics = [
            'tersedia' => Hewan::where('status_adopsi', 'Tersedia')->count(),
            'karantina' => Hewan::where('status_adopsi', 'Karantina')->count(),
            'belum_verifikasi' => Pengadopsi::whereIn('status_verifikasi', ['Belum', 'Menunggu'])->count(),
            'donasi_bulan_ini' => Donasi::where('kategori', 'Pemasukan')
                ->where('status_konfirmasi', 'Dikonfirmasi')
                ->whereMonth('tanggal', now()->month)
                ->whereYear('tanggal', now()->year)
                ->sum('nominal'),
        ];

        $monthlyRaw = TransaksiAdopsi::where('status_kontrak', 'Aktif')
            ->whereYear('tanggal_adopsi', now()->year)
            ->get()
            ->groupBy(fn ($item) => (int) $item->tanggal_adopsi->format('n'));

        $monthlyAdoptions = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyAdoptions[] = isset($monthlyRaw[$m]) ? $monthlyRaw[$m]->count() : 0;
        }

        $pendingVerifications = Pengadopsi::where('status_verifikasi', 'Menunggu')->latest('id_pengadopsi')->take(5)->get();
        $pendingDonations = Donasi::where('status_konfirmasi', 'Menunggu')->latest('id_donasi')->take(5)->get();

        return view('dashboard.superadmin', compact('metrics', 'monthlyAdoptions', 'pendingVerifications', 'pendingDonations'));
    }

    public function koordinator(): View
    {
        $metrics = [
            'riwayat_bulan_ini' => RiwayatKesehatan::whereMonth('tanggal', now()->month)->count(),
            'kunjungan_hari_ini' => JadwalKunjungan::whereDate('tanggal_jadwal', now()->toDateString())->count(),
            'adopsi_aktif' => TransaksiAdopsi::whereIn('status_kontrak', ['Draft', 'Ditandatangani'])->count(),
            'kandang_tersedia' => Kandang::where('status', 'Tersedia')->count(),
        ];

        $waitingVisits = JadwalKunjungan::with(['hewan', 'pengadopsi'])
            ->where('status_jadwal', 'Menunggu')
            ->latest('id_jadwal')
            ->take(5)
            ->get();

        $waitingQuarantine = Hewan::where('status_adopsi', 'Karantina')
            ->where('rekomendasi_adopsi', true)
            ->get();

        return view('dashboard.koordinator', compact('metrics', 'waitingVisits', 'waitingQuarantine'));
    }

    public function perawat(): View
    {
        $metrics = [
            'karantina' => Hewan::where('status_adopsi', 'Karantina')->count(),
            'menunggu_rilis' => Hewan::where('status_adopsi', 'Karantina')->where('rekomendasi_adopsi', true)->count(),
            'tersedia' => Hewan::where('status_adopsi', 'Tersedia')->count(),
            'rekam_hari_ini' => RiwayatKesehatan::whereDate('tanggal', now()->toDateString())->count(),
        ];

        $almostFullCages = Kandang::withCount('penempatanAktif')
            ->get()
            ->filter(fn ($k) => $k->kapasitas > 0 && ($k->penempatan_aktif_count / $k->kapasitas) >= 0.8);

        $unexaminedAnimals = Hewan::whereDoesntHave('riwayatKesehatan')
            ->where('status_adopsi', '!=', 'Diadopsi')
            ->get();

        $recentRecords = RiwayatKesehatan::with(['hewan', 'pengguna'])
            ->latest('tanggal')
            ->take(5)
            ->get();

        return view('dashboard.perawat', compact('metrics', 'almostFullCages', 'unexaminedAnimals', 'recentRecords'));
    }

    public function pengadopsi(): View
    {
        $adopter = $this->auth->adopter();
        $adoptions = $adopter
            ? TransaksiAdopsi::with('hewan')->where('id_pengadopsi', $adopter->id_pengadopsi)->latest('id_adopsi')->get()
            : collect();
        $visits = $adopter
            ? JadwalKunjungan::with('hewan')->where('id_pengadopsi', $adopter->id_pengadopsi)->latest('id_jadwal')->get()
            : collect();

        $availablePets = Hewan::with(['jenis', 'ras'])
            ->where('status_adopsi', 'Tersedia')
            ->latest('id_hewan')
            ->take(6)
            ->get();

        return view('adopter.dashboard', compact('adopter', 'adoptions', 'visits', 'availablePets'));
    }
}
