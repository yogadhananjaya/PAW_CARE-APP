<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        $items = Pengguna::orderBy('kode_pengguna')->get();

        return view('admin.pengguna.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request, CodeGeneratorService $codeGenerator): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'in:SuperAdmin,Koordinator,Perawat Hewan,Pengadopsi'],
            'kontak' => ['required', 'string', 'max:30'],
            'nama_pengguna' => ['required', 'string', 'max:50', 'unique:pengguna,nama_pengguna'],
            'kata_sandi' => ['required', 'string', 'min:6'],
            'status' => ['required', 'in:Aktif,Suspended,Resign'],
        ]);

        Pengguna::create([
            'kode_pengguna' => $codeGenerator->generate('pengguna', 'kode_pengguna', 'PG'),
            'nama_lengkap' => $validated['nama_lengkap'],
            'jabatan' => $validated['jabatan'],
            'kontak' => $validated['kontak'],
            'nama_pengguna' => $validated['nama_pengguna'],
            'kata_sandi' => Hash::make($validated['kata_sandi']),
            'role' => $validated['jabatan'] === 'SuperAdmin' ? 'SuperAdmin' : 'User',
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Pengguna $pengguna): View
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, Pengguna $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'jabatan' => ['required', 'in:SuperAdmin,Koordinator,Perawat Hewan,Pengadopsi'],
            'kontak' => ['required', 'string', 'max:30'],
            'nama_pengguna' => ['required', 'string', 'max:50', 'unique:pengguna,nama_pengguna,' . $pengguna->id_pengguna . ',id_pengguna'],
            'kata_sandi' => ['nullable', 'string', 'min:6'],
            'status' => ['required', 'in:Aktif,Suspended,Resign'],
        ]);

        $payload = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'jabatan' => $validated['jabatan'],
            'kontak' => $validated['kontak'],
            'nama_pengguna' => $validated['nama_pengguna'],
            'role' => $validated['jabatan'] === 'SuperAdmin' ? 'SuperAdmin' : 'User',
            'status' => $validated['status'],
        ];

        if (! empty($validated['kata_sandi'])) {
            $payload['kata_sandi'] = Hash::make($validated['kata_sandi']);
        }

        $pengguna->update($payload);

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(Pengguna $pengguna): RedirectResponse
    {
        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
