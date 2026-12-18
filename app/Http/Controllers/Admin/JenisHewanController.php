<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisHewan;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JenisHewanController extends Controller
{
    public function index(): View
    {
        $items = JenisHewan::withCount(['ras', 'hewan'])->orderBy('kode_jenis_hewan')->get();

        return view('admin.jenis.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.jenis.create');
    }

    public function store(Request $request, CodeGeneratorService $codeGenerator): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenis' => ['required', 'string', 'max:50', 'unique:jenis_hewan,nama_jenis'],
        ]);

        JenisHewan::create([
            'kode_jenis_hewan' => $codeGenerator->generate('jenis_hewan', 'kode_jenis_hewan', 'JH'),
            'nama_jenis' => $validated['nama_jenis'],
        ]);

        return redirect()->route('admin.jenis.index')->with('success', 'Jenis hewan berhasil ditambahkan.');
    }

    public function edit(JenisHewan $jeni): View
    {
        return view('admin.jenis.edit', ['item' => $jeni]);
    }

    public function update(Request $request, JenisHewan $jeni): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jenis' => ['required', 'string', 'max:50', 'unique:jenis_hewan,nama_jenis,' . $jeni->id_jenis . ',id_jenis'],
        ]);

        $jeni->update($validated);

        return redirect()->route('admin.jenis.index')->with('success', 'Jenis hewan berhasil diperbarui.');
    }

    public function destroy(JenisHewan $jeni): RedirectResponse
    {
        $jeni->delete();

        return redirect()->route('admin.jenis.index')->with('success', 'Jenis hewan berhasil dihapus.');
    }
}
