<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengadopsi;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengadopsiController extends Controller
{
    public function index(): View
    {
        $items = Pengadopsi::latest('id_pengadopsi')->get();

        return view('admin.pengadopsi.index', compact('items'));
    }

    public function verify(Request $request, Pengadopsi $pengadopsi, AuthService $authService): RedirectResponse
    {
        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:Terverifikasi,Ditolak'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:500'],
        ]);

        $pengadopsi->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'tanggal_verifikasi' => now()->toDateString(),
            'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? null,
        ]);

        if ($validated['status_verifikasi'] === 'Terverifikasi') {
            $authService->ensureLinkedPengguna($pengadopsi);
        }

        return back()->with('success', 'Status verifikasi ' . $pengadopsi->nama_lengkap . ' diperbarui.');
    }

    public function destroy(Pengadopsi $pengadopsi): RedirectResponse
    {
        $pengadopsi->delete();

        return redirect()->route('admin.pengadopsi.index')->with('success', 'Data pengadopsi dihapus.');
    }
}
