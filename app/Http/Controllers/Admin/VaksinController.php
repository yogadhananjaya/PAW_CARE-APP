<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisHewan;
use App\Models\Vaksin;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VaksinController extends Controller
{
    public function index(): View
    {
        $items = Vaksin::with('jenis')->orderBy('kode_vaksin')->get();

        return view('admin.vaksin.index', compact('items'));
    }

    public function create(): View
    {
        $jenisList = JenisHewan::orderBy('nama_jenis')->get();

        return view('admin.vaksin.create', compact('jenisList'));
    }

    public function store(Request $request, CodeGeneratorService $codeGenerator): RedirectResponse
    {
        $validated = $request->validate([
            'nama_vaksin' => ['required', 'string', 'max:100'],
            'id_jenis' => ['required', 'exists:jenis_hewan,id_jenis'],
            'stok' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:Tersedia,Habis,Discontinue'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Vaksin::create([
            'kode_vaksin' => $codeGenerator->generate('vaksin', 'kode_vaksin', 'VK'),
            'nama_vaksin' => $validated['nama_vaksin'],
            'id_jenis' => $validated['id_jenis'],
            'stok' => $validated['stok'],
            'status' => $validated['stok'] == 0 ? 'Habis' : $validated['status'],
            'deskripsi' => $validated['deskripsi'] ?? null,
        ]);

        return redirect()->route('admin.vaksin.index')->with('success', 'Data vaksin berhasil ditambahkan.');
    }

    public function edit(Vaksin $vaksin): View
    {
        $jenisList = JenisHewan::orderBy('nama_jenis')->get();

        return view('admin.vaksin.edit', compact('vaksin', 'jenisList'));
    }

    public function update(Request $request, Vaksin $vaksin): RedirectResponse
    {
        $validated = $request->validate([
            'nama_vaksin' => ['required', 'string', 'max:100'],
            'id_jenis' => ['required', 'exists:jenis_hewan,id_jenis'],
            'stok' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:Tersedia,Habis,Discontinue'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $vaksin->update($validated);

        return redirect()->route('admin.vaksin.index')->with('success', 'Data vaksin berhasil diperbarui.');
    }

    public function destroy(Vaksin $vaksin): RedirectResponse
    {
        $vaksin->delete();

        return redirect()->route('admin.vaksin.index')->with('success', 'Data vaksin berhasil dihapus.');
    }
}
