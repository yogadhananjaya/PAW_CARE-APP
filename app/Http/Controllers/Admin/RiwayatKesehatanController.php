<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use App\Models\RiwayatKesehatan;
use App\Models\Vaksin;
use App\Services\HealthRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class RiwayatKesehatanController extends Controller
{
    public function index(Request $request): View
    {
        $query = RiwayatKesehatan::with(['hewan', 'pengguna', 'vaksin']);

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->string('tipe')->toString());
        }

        if ($request->filled('q')) {
            $search = $request->string('q')->toString();
            $query->where(function ($sub) use ($search) {
                $sub->whereHas('hewan', fn ($h) => $h->where('nama_hewan', 'like', "%{$search}%"))
                    ->orWhereHas('pengguna', fn ($p) => $p->where('nama_lengkap', 'like', "%{$search}%"))
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $sort = $request->string('sort')->toString() === 'asc' ? 'asc' : 'desc';
        $items = $query->orderBy('tanggal', $sort)->orderBy('id_riwayat', $sort)->get();

        return view('admin.riwayat_kesehatan.index', compact('items', 'sort'));
    }

    public function create(): View
    {
        $hewanList = Hewan::where('status_adopsi', '!=', 'Diadopsi')->orderBy('nama_hewan')->get();
        $vaksinList = Vaksin::where('status', 'Tersedia')->where('stok', '>', 0)->orderBy('nama_vaksin')->get();

        return view('admin.riwayat_kesehatan.create', compact('hewanList', 'vaksinList'));
    }

    public function store(Request $request, HealthRecordService $healthService): RedirectResponse
    {
        $validated = $request->validate([
            'id_hewan' => ['required', 'exists:hewan,id_hewan'],
            'tipe' => ['required', 'in:Perawatan,Vaksinasi'],
            'id_vaksin' => ['nullable', 'exists:vaksin,id_vaksin'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['required', 'string', 'min:3'],
        ]);

        try {
            $healthService->createRecord($validated, (int) session('pawcare_user_id'));

            return redirect()->route('admin.riwayat-kesehatan.index')
                ->with('success', 'Riwayat kesehatan berhasil dicatat.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function edit(RiwayatKesehatan $riwayatKesehatan): View
    {
        $hewanList = Hewan::orderBy('nama_hewan')->get();
        $vaksinList = Vaksin::orderBy('nama_vaksin')->get();

        return view('admin.riwayat_kesehatan.edit', compact('riwayatKesehatan', 'hewanList', 'vaksinList'));
    }

    public function update(Request $request, RiwayatKesehatan $riwayatKesehatan): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['required', 'string', 'min:3'],
        ]);

        $riwayatKesehatan->update($validated);

        return redirect()->route('admin.riwayat-kesehatan.index')
            ->with('success', 'Riwayat kesehatan berhasil diperbarui.');
    }

    public function destroy(RiwayatKesehatan $riwayatKesehatan): RedirectResponse
    {
        $riwayatKesehatan->delete();

        return redirect()->route('admin.riwayat-kesehatan.index')
            ->with('success', 'Riwayat kesehatan berhasil dihapus.');
    }
}
