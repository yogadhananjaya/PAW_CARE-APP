<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use App\Models\Kandang;
use App\Models\PenempatanKandang;
use App\Services\CagePlacementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class PenempatanKandangController extends Controller
{
    public function index(): View
    {
        $items = PenempatanKandang::with(['hewan', 'kandang'])->latest('id_penempatan')->get();
        $hewanList = Hewan::whereNotIn('status_adopsi', ['Diadopsi', 'Meninggal'])->orderBy('nama_hewan')->get();
        $kandangList = Kandang::withCount('penempatanAktif')->where('status', '!=', 'Perbaikan')->orderBy('nama_kandang')->get();

        return view('admin.penempatan_kandang.index', compact('items', 'hewanList', 'kandangList'));
    }

    public function store(Request $request, CagePlacementService $cageService): RedirectResponse
    {
        $validated = $request->validate([
            'id_hewan' => ['required', 'exists:hewan,id_hewan'],
            'id_kandang' => ['required', 'exists:kandang,id_kandang'],
            'tanggal_masuk' => ['required', 'date'],
        ]);

        try {
            $cageService->placeAnimal(
                (int) $validated['id_hewan'],
                (int) $validated['id_kandang'],
                $validated['tanggal_masuk']
            );

            return redirect()->route('admin.penempatan-kandang.index')
                ->with('success', 'Hewan berhasil ditempatkan di kandang.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function release(PenempatanKandang $penempatanKandang, CagePlacementService $cageService): RedirectResponse
    {
        $cageService->releaseAnimal($penempatanKandang);

        return redirect()->route('admin.penempatan-kandang.index')
            ->with('success', 'Hewan berhasil dikeluarkan dari kandang.');
    }
}
