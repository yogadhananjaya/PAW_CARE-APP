@extends('layouts.dashboard')

@section('title', 'Kandang — PawCare')
@section('page_title', 'Master Kandang')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 class="section-title">Daftar Kandang</h2>
        @if(in_array(session('pawcare_role'), ['SuperAdmin', 'Koordinator']))
            <a href="{{ route('admin.kandang.create') }}" class="btn btn-primary btn-sm">+ Tambah Kandang</a>
        @endif
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Nama Kandang</th><th>Jenis</th><th>Terisi / Kapasitas</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_kandang }}</td>
                        <td>{{ $item->nama_kandang }}</td>
                        <td>{{ $item->jenis->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->penempatan_aktif_count }} / {{ $item->kapasitas }}</td>
                        <td><span class="badge {{ $item->status === 'Tersedia' ? 'badge-success' : 'badge-warning' }}">{{ $item->status }}</span></td>
                        <td style="display:flex; gap:6px;">
                            @if(in_array(session('pawcare_role'), ['SuperAdmin', 'Koordinator']))
                                <a href="{{ route('admin.kandang.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.kandang.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @else
                                <span class="text-muted">Read-only</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">Belum ada data kandang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
