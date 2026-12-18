<?php

namespace App\Http\Controllers;

use App\Models\Donasi;
use App\Models\Hewan;
use App\Models\JenisHewan;
use App\Services\CodeGeneratorService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredPets = Hewan::with(['jenis', 'ras'])
            ->where('status_adopsi', 'Tersedia')
            ->latest('id_hewan')
            ->take(6)
            ->get();

        $stats = [
            'tersedia' => Hewan::where('status_adopsi', 'Tersedia')->count(),
            'diadopsi' => Hewan::where('status_adopsi', 'Diadopsi')->count(),
            'donatur' => Donasi::where('kategori', 'Pemasukan')->where('status_konfirmasi', 'Dikonfirmasi')->count(),
        ];

        return view('home', compact('featuredPets', 'stats'));
    }

    public function katalog(Request $request): View
    {
        $query = Hewan::with(['jenis', 'ras'])
            ->whereIn('status_adopsi', ['Tersedia', 'Dalam Proses', 'Karantina']);

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama_hewan', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis')) {
            $query->where('id_jenis', $request->integer('jenis'));
        }

        if ($request->filled('status')) {
            $query->where('status_adopsi', $request->string('status')->toString());
        }

        $pets = $query->orderByRaw("CASE WHEN status_adopsi = 'Tersedia' THEN 0 ELSE 1 END")
            ->latest('id_hewan')
            ->get();

        $jenisList = JenisHewan::orderBy('nama_jenis')->get();

        return view('katalog', compact('pets', 'jenisList'));
    }

    public function detailHewan(Hewan $hewan): View
    {
        $hewan->load(['jenis', 'ras', 'riwayatKesehatan' => fn ($q) => $q->latest('tanggal')]);

        return view('hewan-detail', compact('hewan'));
    }

    public function donasi(): View
    {
        $recentDonors = Donasi::where('kategori', 'Pemasukan')
            ->where('status_konfirmasi', 'Dikonfirmasi')
            ->latest('tanggal')
            ->take(8)
            ->get();

        $totalPemasukan = Donasi::where('kategori', 'Pemasukan')
            ->where('status_konfirmasi', 'Dikonfirmasi')
            ->sum('nominal');

        return view('donasi', compact('recentDonors', 'totalPemasukan'));
    }

    public function submitDonasi(
        Request $request,
        CodeGeneratorService $codeGenerator,
        PaymentService $paymentService
    ): RedirectResponse {
        $validated = $request->validate([
            'nama_donatur' => ['required', 'string', 'min:3', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:10000'],
            'metode_pembayaran' => ['required', 'in:QRIS,Transfer Bank,E-Wallet'],
            'keterangan' => ['nullable', 'string', 'max:200'],
        ]);

        $donasi = Donasi::create([
            'kode_donasi' => $codeGenerator->generate('donasi', 'kode_donasi', 'DN'),
            'id_pengadopsi' => session('pawcare_adopter_id'),
            'nama_donatur' => $validated['nama_donatur'],
            'nominal' => $validated['nominal'],
            'kategori' => 'Pemasukan',
            'keterangan' => $validated['keterangan'] ?? 'Donasi masyarakat untuk shelter PawCare',
            'tanggal' => now()->toDateString(),
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'status_konfirmasi' => 'Menunggu',
        ]);

        $payment = $paymentService->createPayment([
            'id_pengadopsi' => session('pawcare_adopter_id'),
            'metode' => $validated['metode_pembayaran'],
            'amount' => $validated['nominal'],
            'metadata' => [
                'type' => 'donasi',
                'donasi_id' => $donasi->id_donasi,
                'nama_donatur' => $validated['nama_donatur'],
            ],
        ]);

        return redirect()->route('pembayaran.show', $payment);
    }
}
