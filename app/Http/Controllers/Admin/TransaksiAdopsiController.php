<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TransaksiAdopsi;
use App\Services\AdoptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiAdopsiController extends Controller
{
    public function index(): View
    {
        $items = TransaksiAdopsi::with(['hewan', 'pengadopsi', 'pengguna'])->latest('id_adopsi')->get();

        return view('admin.transaksi_adopsi.index', compact('items'));
    }

    public function signAdmin(Request $request, TransaksiAdopsi $transaksiAdopsi, AdoptionService $adoptionService): RedirectResponse
    {
        $validated = $request->validate([
            'ttd_admin' => ['required', 'string', 'starts_with:data:image/'],
        ]);

        $adoptionService->signByAdmin($transaksiAdopsi, $validated['ttd_admin'], (int) session('pawcare_user_id'));

        return back()->with('success', 'Tanda tangan koordinator/admin berhasil disimpan.');
    }

    public function activate(TransaksiAdopsi $transaksiAdopsi, AdoptionService $adoptionService): RedirectResponse
    {
        $adoptionService->activateContract($transaksiAdopsi, (int) session('pawcare_user_id'));

        return back()->with('success', 'Kontrak adopsi diaktifkan dan status hewan berubah menjadi Diadopsi.');
    }

    public function reject(TransaksiAdopsi $transaksiAdopsi, AdoptionService $adoptionService): RedirectResponse
    {
        $adoptionService->cancelAdoption($transaksiAdopsi);

        return back()->with('success', 'Transaksi adopsi dibatalkan.');
    }
}
