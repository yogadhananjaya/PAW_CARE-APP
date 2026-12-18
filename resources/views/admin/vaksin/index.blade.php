@extends('layouts.dashboard')

@section('title', 'Vaksin — PawCare')
@section('page_title', 'Master Vaksin')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 class="section-title">Daftar Stok Vaksin</h2>
        @if(session('pawcare_role') === 'SuperAdmin')
            <a href="{{ route('admin.vaksin.create') }}" class="btn btn-primary btn-sm">+ Tambah Vaksin</a>
        @endif
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Nama Vaksin</th><th>Jenis Hewan</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_vaksin }}</td>
                        <td>{{ $item->nama_vaksin }}</td>
                        <td>{{ $item->jenis->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->stok }}</td>
                        <td><span class="badge {{ $item->status === 'Tersedia' ? 'badge-success' : 'badge-danger' }}">{{ $item->status }}</span></td>
                        <td style="display:flex; gap:6px;">
                            @if(session('pawcare_role') === 'SuperAdmin')
                                <a href="{{ route('admin.vaksin.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.vaksin.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @else
                                <span class="text-muted">Read-only</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">Belum ada data vaksin.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
