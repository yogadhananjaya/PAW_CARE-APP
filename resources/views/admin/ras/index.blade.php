@extends('layouts.dashboard')

@section('title', 'Ras Hewan — PawCare')
@section('page_title', 'Master Ras Hewan')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 class="section-title">Daftar Ras Hewan</h2>
        @if(session('pawcare_role') === 'SuperAdmin')
            <a href="{{ route('admin.ras.create') }}" class="btn btn-primary btn-sm">+ Tambah Ras</a>
        @endif
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Jenis</th><th>Nama Ras</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_ras }}</td>
                        <td>{{ $item->jenis->nama_jenis ?? '-' }}</td>
                        <td>{{ $item->nama_ras }}</td>
                        <td style="display:flex; gap:6px;">
                            @if(session('pawcare_role') === 'SuperAdmin')
                                <a href="{{ route('admin.ras.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.ras.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @else
                                <span class="text-muted">Read-only</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada data ras.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
