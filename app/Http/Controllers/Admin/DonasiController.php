<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Services\CodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonasiController extends Controller
{
    public function index(): View
    {
        $items = Donasi::latest('tanggal')->latest('id_donasi')->get();

        return view('admin.donasi.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.donasi.create');
    }

    public function store(Request $request, CodeGeneratorService $codeGenerator): RedirectResponse
    {
        $validated = $request->validate([
            'nama_donatur' => ['required', 'string', 'max:100'],
            'nominal' => ['required', 'numeric', 'min:1000'],
            'kategori' => ['required', 'in:Pemasukan,Pengeluaran'],
            'metode_pembayaran' => ['required', 'in:Transfer Bank,Tunai,E-Wallet,QRIS'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:200'],
            'status_konfirmasi' => ['required', 'in:Menunggu,Dikonfirmasi,Ditolak'],
        ]);

        Donasi::create([
            'kode_donasi' => $codeGenerator->generate('donasi', 'kode_donasi', 'DN'),
            'nama_donatur' => $validated['nama_donatur'],
            'nominal' => $validated['nominal'],
            'kategori' => $validated['kategori'],
            'metode_pembayaran' => $validated['metode_pembayaran'],
            'tanggal' => $validated['tanggal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'status_konfirmasi' => $validated['status_konfirmasi'],
        ]);

        return redirect()->route('admin.donasi.index')->with('success', 'Catatan donasi berhasil disimpan.');
    }

    public function confirm(Donasi $donasi): RedirectResponse
    {
        $donasi->update(['status_konfirmasi' => 'Dikonfirmasi']);

        return back()->with('success', 'Donasi ' . $donasi->kode_donasi . ' dikonfirmasi.');
    }

    public function reject(Donasi $donasi): RedirectResponse
    {
        $donasi->update(['status_konfirmasi' => 'Ditolak']);

        return back()->with('success', 'Donasi ' . $donasi->kode_donasi . ' ditolak.');
    }

    public function destroy(Donasi $donasi): RedirectResponse
    {
        $donasi->delete();

        return redirect()->route('admin.donasi.index')->with('success', 'Data donasi dihapus.');
    }
}
