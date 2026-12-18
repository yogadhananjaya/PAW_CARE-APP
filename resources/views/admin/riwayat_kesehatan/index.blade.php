@extends('layouts.dashboard')

@section('title', 'Riwayat Kesehatan — PawCare')
@section('page_title', 'Master Riwayat Kesehatan')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:16px;">
        <form method="GET" action="{{ route('admin.riwayat-kesehatan.index') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:220px;" placeholder="Cari satwa / perawat...">
            <select name="tipe" class="form-control" style="width:160px;">
                <option value="">Semua Tindakan</option>
                <option value="Perawatan" {{ request('tipe') === 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
                <option value="Vaksinasi" {{ request('tipe') === 'Vaksinasi' ? 'selected' : '' }}>Vaksinasi</option>
            </select>
            <input type="hidden" name="sort" value="{{ $sort }}">
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
            <a href="{{ route('admin.riwayat-kesehatan.index', array_merge(request()->query(), ['sort' => $sort === 'asc' ? 'desc' : 'asc'])) }}" class="btn btn-outline btn-sm">
                Urut Tanggal ({{ $sort === 'asc' ? 'Terlama' : 'Terbaru' }})
            </a>
        </form>
        @if(in_array(session('pawcare_role'), ['SuperAdmin', 'Perawat Hewan']))
            <a href="{{ route('admin.riwayat-kesehatan.create') }}" class="btn btn-primary btn-sm">+ Catat Rekam Medis</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Hewan</th>
                    <th>Tindakan</th>
                    <th>Vaksin</th>
                    <th>Perawat</th>
                    <th>Catatan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->tanggal->format('d M Y') }}</td>
                        <td><strong>{{ $item->hewan->nama_hewan ?? '-' }}</strong></td>
                        <td><span class="badge {{ $item->tipe === 'Vaksinasi' ? 'badge-info' : 'badge-neutral' }}">{{ $item->tipe }}</span></td>
                        <td>{{ $item->vaksin->nama_vaksin ?? '-' }}</td>
                        <td>{{ $item->pengguna->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td style="display:flex; gap:6px;">
                            @if(in_array(session('pawcare_role'), ['SuperAdmin', 'Perawat Hewan']))
                                <a href="{{ route('admin.riwayat-kesehatan.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.riwayat-kesehatan.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @else
                                <span class="text-muted">Read-only</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">Tidak ada riwayat medis ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
