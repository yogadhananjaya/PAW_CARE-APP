<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisHewan;
use App\Models\Ras;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RasController extends Controller
{
    public function index(): View
    {
        $items = Ras::with('jenis')->orderBy('kode_ras')->get();

        return view('admin.ras.index', compact('items'));
    }

    public function create(): View
    {
        $jenisList = JenisHewan::orderBy('nama_jenis')->get();

        return view('admin.ras.create', compact('jenisList'));
    }

    public function store(Request $request, CodeGeneratorService $codeGenerator): RedirectResponse
    {
        $validated = $request->validate([
            'id_jenis' => ['required', 'exists:jenis_hewan,id_jenis'],
            'nama_ras' => ['required', 'string', 'max:100'],
        ]);

        Ras::create([
            'kode_ras' => $codeGenerator->generate('ras', 'kode_ras', 'RS'),
            'id_jenis' => $validated['id_jenis'],
            'nama_ras' => $validated['nama_ras'],
        ]);

        return redirect()->route('admin.ras.index')->with('success', 'Ras hewan berhasil ditambahkan.');
    }

    public function edit(Ras $ra): View
    {
        $jenisList = JenisHewan::orderBy('nama_jenis')->get();

        return view('admin.ras.edit', ['item' => $ra, 'jenisList' => $jenisList]);
    }

    public function update(Request $request, Ras $ra): RedirectResponse
    {
        $validated = $request->validate([
            'id_jenis' => ['required', 'exists:jenis_hewan,id_jenis'],
            'nama_ras' => ['required', 'string', 'max:100'],
        ]);

        $ra->update($validated);

        return redirect()->route('admin.ras.index')->with('success', 'Ras hewan berhasil diperbarui.');
    }

    public function destroy(Ras $ra): RedirectResponse
    {
        $ra->delete();

        return redirect()->route('admin.ras.index')->with('success', 'Ras hewan berhasil dihapus.');
    }
}
