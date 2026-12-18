<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisHewan;
use App\Models\Kandang;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KandangController extends Controller
{
    public function index(): View
    {
        $items = Kandang::with('jenis')->withCount('penempatanAktif')->orderBy('kode_kandang')->get();

        return view('admin.kandang.index', compact('items'));
    }

    public function create(): View
    {
        $jenisList = JenisHewan::orderBy('nama_jenis')->get();

        return view('admin.kandang.create', compact('jenisList'));
    }

    public function store(Request $request, CodeGeneratorService $codeGenerator): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kandang' => ['required', 'string', 'max:80'],
            'id_jenis' => ['required', 'exists:jenis_hewan,id_jenis'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:Tersedia,Penuh,Perbaikan'],
        ]);

        Kandang::create([
            'kode_kandang' => $codeGenerator->generate('kandang', 'kode_kandang', 'KD'),
            'nama_kandang' => $validated['nama_kandang'],
            'id_jenis' => $validated['id_jenis'],
            'kapasitas' => $validated['kapasitas'],
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.kandang.index')->with('success', 'Kandang berhasil ditambahkan.');
    }

    public function edit(Kandang $kandang): View
    {
        $jenisList = JenisHewan::orderBy('nama_jenis')->get();

        return view('admin.kandang.edit', compact('kandang', 'jenisList'));
    }

    public function update(Request $request, Kandang $kandang): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kandang' => ['required', 'string', 'max:80'],
            'id_jenis' => ['required', 'exists:jenis_hewan,id_jenis'],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:Tersedia,Penuh,Perbaikan'],
        ]);

        $kandang->update($validated);

        return redirect()->route('admin.kandang.index')->with('success', 'Kandang berhasil diperbarui.');
    }

    public function destroy(Kandang $kandang): RedirectResponse
    {
        $kandang->delete();

        return redirect()->route('admin.kandang.index')->with('success', 'Kandang berhasil dihapus.');
    }
}
