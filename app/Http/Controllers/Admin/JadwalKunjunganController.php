<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKunjungan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalKunjunganController extends Controller
{
    public function index(): View
    {
        $items = JadwalKunjungan::with(['pengadopsi', 'hewan', 'pengguna'])->latest('id_jadwal')->get();

        return view('admin.jadwal_kunjungan.index', compact('items'));
    }

    public function updateStatus(Request $request, JadwalKunjungan $jadwalKunjungan): RedirectResponse
    {
        $validated = $request->validate([
            'status_jadwal' => ['required', 'in:Menunggu,Dikonfirmasi,Selesai,Batal'],
        ]);

        $jadwalKunjungan->update([
            'status_jadwal' => $validated['status_jadwal'],
            'id_pengguna' => session('pawcare_user_id'),
        ]);

        if ($validated['status_jadwal'] === 'Batal' && $jadwalKunjungan->hewan && $jadwalKunjungan->hewan->status_adopsi === 'Dalam Proses') {
            $jadwalKunjungan->hewan->update(['status_adopsi' => 'Tersedia']);
        }

        return back()->with('success', 'Status jadwal kunjungan diperbarui.');
    }
}
