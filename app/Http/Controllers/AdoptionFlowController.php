<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\TransaksiAdopsi;
use App\Services\AdoptionService;
use App\Services\AuthService;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class AdoptionFlowController extends Controller
{
    public function __construct(
        private AuthService $auth,
        private AdoptionService $adoptionService,
        private PaymentService $paymentService
    ) {
    }

    public function showVerifikasi(): View
    {
        $adopter = $this->auth->adopter();

        return view('adopter.verifikasi', compact('adopter'));
    }

    public function submitVerifikasi(Request $request): RedirectResponse
    {
        $adopter = $this->auth->adopter();
        abort_if(! $adopter, 404);

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'regex:/^[a-zA-Z\s]{3,100}$/'],
            'nik' => ['required', 'regex:/^[0-9]{16}$/'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'email' => ['required', 'email', 'max:100'],
            'alamat' => ['required', 'string', 'min:5'],
            'ktp_file' => [$adopter->url_ktp ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $ktpPath = $adopter->url_ktp;
        if ($request->hasFile('ktp_file')) {
            $ktpPath = 'storage/' . $request->file('ktp_file')->store('ktp', 'public');
        }

        $adopter->update([
            'nama_lengkap' => $validated['nama_lengkap'],
            'nik' => $validated['nik'],
            'no_hp' => $validated['no_hp'],
            'email' => $validated['email'],
            'alamat' => $validated['alamat'],
            'url_ktp' => $ktpPath,
            'status_verifikasi' => 'Menunggu',
        ]);

        return redirect()->route('dashboard.pengadopsi')
            ->with('success', 'Dokumen KTP berhasil dikirim dan sedang menunggu verifikasi admin.');
    }

    public function showProsesAdopsi(Hewan $hewan): View|RedirectResponse
    {
        $adopter = $this->auth->adopter();
        abort_if(! $adopter, 403);

        if ($adopter->status_verifikasi !== 'Terverifikasi') {
            return redirect()->route('adopter.verifikasi')
                ->with('error', 'Lengkapi dan tunggu verifikasi KTP sebelum mengajukan adopsi.');
        }

        $cooldown = $this->adoptionService->canAdoptAgain($adopter);

        return view('adopter.proses-adopsi', compact('hewan', 'adopter', 'cooldown'));
    }

    public function submitProsesAdopsi(Request $request, Hewan $hewan): RedirectResponse
    {
        $adopter = $this->auth->adopter();
        abort_if(! $adopter, 403);

        $validated = $request->validate([
            'metode' => ['required', 'in:Kunjungan ke Shelter,Jemput ke Rumah'],
            'tanggal_jadwal' => ['required', 'date', 'after_or_equal:today'],
            'alamat_tujuan' => ['nullable', 'string', 'max:500'],
            'setuju_komitmen' => ['accepted'],
            'metode_pembayaran' => ['required', 'in:QRIS,Transfer Bank,E-Wallet'],
        ]);

        try {
            $transaksi = $this->adoptionService->submitAdoption($adopter, $hewan, $validated);
            $payment = $this->paymentService->createPayment([
                'id_pengadopsi' => $adopter->id_pengadopsi,
                'metode' => $validated['metode_pembayaran'],
                'amount' => 150000,
                'metadata' => [
                    'type' => 'adopsi',
                    'transaksi_id' => $transaksi->id_adopsi,
                    'hewan' => $hewan->nama_hewan,
                ],
            ]);

            session(['last_payment_id_' . $transaksi->id_adopsi => $payment->id_pembayaran]);

            return redirect()->route('adopter.tanda-tangan', $transaksi)
                ->with('success', 'Pengajuan adopsi tersimpan. Silakan bubuhkan tanda tangan digital pada kontrak.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function showTandaTangan(TransaksiAdopsi $transaksi): View
    {
        $adopter = $this->auth->adopter();
        abort_if(! $adopter || $transaksi->id_pengadopsi !== $adopter->id_pengadopsi, 403);

        $transaksi->load(['hewan.jenis', 'hewan.ras', 'pengadopsi']);

        return view('adopter.tanda-tangan', compact('transaksi'));
    }

    public function submitTandaTangan(Request $request, TransaksiAdopsi $transaksi): RedirectResponse
    {
        $adopter = $this->auth->adopter();
        abort_if(! $adopter || $transaksi->id_pengadopsi !== $adopter->id_pengadopsi, 403);

        $validated = $request->validate([
            'ttd_adopter' => ['required', 'string', 'starts_with:data:image/'],
        ]);

        $this->adoptionService->signByAdopter($transaksi, $validated['ttd_adopter']);

        $paymentId = session('last_payment_id_' . $transaksi->id_adopsi);
        if ($paymentId) {
            return redirect()->route('pembayaran.show', $paymentId)
                ->with('success', 'Tanda tangan kontrak tersimpan. Silakan selesaikan pembayaran administrasi.');
        }

        return redirect()->route('adopter.kontrak', $transaksi)
            ->with('success', 'Kontrak adopsi berhasil ditandatangani.');
    }

    public function showKontrak(TransaksiAdopsi $transaksi): View
    {
        $role = $this->auth->role();
        $adopter = $this->auth->adopter();

        if ($role === 'Pengadopsi' && (! $adopter || $transaksi->id_pengadopsi !== $adopter->id_pengadopsi)) {
            abort(403);
        }

        $transaksi->load(['hewan.jenis', 'hewan.ras', 'pengadopsi', 'pengguna']);

        return view('adopter.kontrak', compact('transaksi'));
    }

    public function cancelAdopsi(TransaksiAdopsi $transaksi): RedirectResponse
    {
        $adopter = $this->auth->adopter();
        abort_if(! $adopter || $transaksi->id_pengadopsi !== $adopter->id_pengadopsi, 403);

        if ($transaksi->status_kontrak === 'Aktif') {
            return back()->with('error', 'Kontrak yang sudah aktif tidak dapat dibatalkan.');
        }

        $this->adoptionService->cancelAdoption($transaksi);

        return redirect()->route('dashboard.pengadopsi')->with('success', 'Pengajuan adopsi dibatalkan.');
    }

    public function petunjuk(): View
    {
        return view('adopter.petunjuk');
    }
}
