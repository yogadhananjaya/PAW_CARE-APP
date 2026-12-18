@extends('layouts.dashboard')

@section('title', 'Data Hewan — PawCare')
@section('page_title', 'Master Data Hewan')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
        <form method="GET" action="{{ route('admin.hewan.index') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:200px;" placeholder="Cari nama / kode...">
            <select name="status" class="form-control" style="width:160px;">
                <option value="">Semua Status</option>
                @foreach(['Karantina','Tersedia','Dalam Proses','Diadopsi','Meninggal'] as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
        </form>
        <a href="{{ route('admin.hewan.create') }}" class="btn btn-primary btn-sm">+ Tambah Hewan</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Kode</th><th>Nama</th><th>Jenis / Ras</th><th>Umur</th><th>Kandang</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_hewan }}</td>
                        <td>
                            <strong>{{ $item->nama_hewan }}</strong>
                            @if($item->rekomendasi_adopsi)
                                <span class="badge badge-success" style="margin-left:4px;">Layak Adopsi</span>
                            @endif
                        </td>
                        <td>{{ $item->jenis->nama_jenis ?? '-' }} / {{ $item->ras->nama_ras ?? '-' }}</td>
                        <td>{{ $item->estimasi_umur }} bln</td>
                        <td>{{ $item->kandangAktif->kandang->nama_kandang ?? '-' }}</td>
                        <td><span class="badge badge-info">{{ $item->status_adopsi }}</span></td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="{{ route('admin.hewan.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                            @if(in_array(session('pawcare_role'), ['Perawat Hewan', 'SuperAdmin']) && !$item->rekomendasi_adopsi)
                                <form method="POST" action="{{ route('admin.hewan.recommend', $item) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Rekomendasi</button>
                                </form>
                            @endif
                            @if(in_array(session('pawcare_role'), ['Koordinator', 'SuperAdmin']) && $item->status_adopsi === 'Karantina')
                                <form method="POST" action="{{ route('admin.hewan.release', $item) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-secondary btn-sm">Rilis</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.hewan.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">Belum ada data hewan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
