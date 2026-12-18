<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use App\Models\JenisHewan;
use App\Models\Ras;
use App\Services\CodeGeneratorService;
use App\Services\HealthRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class HewanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Hewan::with(['jenis', 'ras', 'kandangAktif.kandang']);

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_hewan', 'like', "%{$q}%")
                    ->orWhere('kode_hewan', 'like', "%{$q}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status_adopsi', $request->string('status')->toString());
        }

        $items = $query->latest('id_hewan')->get();

        return view('admin.hewan.index', compact('items'));
    }

    public function create(): View
    {
        $jenisList = JenisHewan::orderBy('nama_jenis')->get();
        $rasList = Ras::orderBy('nama_ras')->get();

        return view('admin.hewan.create', compact('jenisList', 'rasList'));
    }

    public function store(Request $request, CodeGeneratorService $codeGenerator): RedirectResponse
    {
        $validated = $request->validate([
            'id_jenis' => ['required', 'exists:jenis_hewan,id_jenis'],
            'id_ras' => ['required', 'exists:ras,id_ras'],
            'nama_hewan' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Jantan,Betina'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'estimasi_umur' => ['nullable', 'integer', 'min:0'],
            'status_adopsi' => ['required', 'in:Karantina,Tersedia,Dalam Proses,Diadopsi,Meninggal'],
            'sumber_intake' => ['required', 'in:Breeding,Donasi,Legacy'],
            'nama_donatur' => ['nullable', 'string', 'max:100'],
            'kontak_donatur' => ['nullable', 'string', 'max:30'],
            'tanggal_intake' => ['required', 'date'],
            'keterangan_intake' => ['nullable', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'hobi' => ['nullable', 'string', 'max:255'],
            'funfact' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = 'storage/' . $request->file('foto')->store('hewan', 'public');
        }

        Hewan::create([
            'kode_hewan' => $codeGenerator->generate('hewan', 'kode_hewan', 'HW'),
            'id_jenis' => $validated['id_jenis'],
            'id_ras' => $validated['id_ras'],
            'nama_hewan' => $validated['nama_hewan'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'estimasi_umur' => $validated['estimasi_umur'] ?? 0,
            'status_adopsi' => $validated['status_adopsi'],
            'sumber_intake' => $validated['sumber_intake'],
            'nama_donatur' => $validated['nama_donatur'] ?? null,
            'kontak_donatur' => $validated['kontak_donatur'] ?? null,
            'tanggal_intake' => $validated['tanggal_intake'],
            'keterangan_intake' => $validated['keterangan_intake'] ?? null,
            'url_foto_hewan' => $fotoPath,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'hobi' => $validated['hobi'] ?? null,
            'funfact' => $validated['funfact'] ?? null,
        ]);

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan berhasil ditambahkan.');
    }

    public function edit(Hewan $hewan): View
    {
        $jenisList = JenisHewan::orderBy('nama_jenis')->get();
        $rasList = Ras::orderBy('nama_ras')->get();

        return view('admin.hewan.edit', compact('hewan', 'jenisList', 'rasList'));
    }

    public function update(Request $request, Hewan $hewan): RedirectResponse
    {
        $validated = $request->validate([
            'id_jenis' => ['required', 'exists:jenis_hewan,id_jenis'],
            'id_ras' => ['required', 'exists:ras,id_ras'],
            'nama_hewan' => ['required', 'string', 'max:100'],
            'jenis_kelamin' => ['required', 'in:Jantan,Betina'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'estimasi_umur' => ['nullable', 'integer', 'min:0'],
            'status_adopsi' => ['required', 'in:Karantina,Tersedia,Dalam Proses,Diadopsi,Meninggal'],
            'sumber_intake' => ['required', 'in:Breeding,Donasi,Legacy'],
            'nama_donatur' => ['nullable', 'string', 'max:100'],
            'kontak_donatur' => ['nullable', 'string', 'max:30'],
            'tanggal_intake' => ['required', 'date'],
            'keterangan_intake' => ['nullable', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'hobi' => ['nullable', 'string', 'max:255'],
            'funfact' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fotoPath = $hewan->url_foto_hewan;
        if ($request->hasFile('foto')) {
            $fotoPath = 'storage/' . $request->file('foto')->store('hewan', 'public');
        }

        $hewan->update([
            'id_jenis' => $validated['id_jenis'],
            'id_ras' => $validated['id_ras'],
            'nama_hewan' => $validated['nama_hewan'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'estimasi_umur' => $validated['estimasi_umur'] ?? $hewan->estimasi_umur,
            'status_adopsi' => $validated['status_adopsi'],
            'sumber_intake' => $validated['sumber_intake'],
            'nama_donatur' => $validated['nama_donatur'] ?? null,
            'kontak_donatur' => $validated['kontak_donatur'] ?? null,
            'tanggal_intake' => $validated['tanggal_intake'],
            'keterangan_intake' => $validated['keterangan_intake'] ?? null,
            'url_foto_hewan' => $fotoPath,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'hobi' => $validated['hobi'] ?? null,
            'funfact' => $validated['funfact'] ?? null,
        ]);

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan berhasil diperbarui.');
    }

    public function destroy(Hewan $hewan): RedirectResponse
    {
        $hewan->delete();

        return redirect()->route('admin.hewan.index')->with('success', 'Data hewan berhasil dihapus.');
    }

    public function recommend(Hewan $hewan, HealthRecordService $healthService): RedirectResponse
    {
        try {
            $healthService->recommendForAdoption($hewan);

            return back()->with('success', $hewan->nama_hewan . ' direkomendasikan siap adopsi.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function release(Hewan $hewan, HealthRecordService $healthService): RedirectResponse
    {
        try {
            $healthService->approveQuarantineRelease($hewan);

            return back()->with('success', $hewan->nama_hewan . ' dirilis dari karantina ke status Tersedia.');
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
