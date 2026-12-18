@extends('layouts.dashboard')

@section('title', 'Jenis Hewan — PawCare')
@section('page_title', 'Master Jenis Hewan')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 class="section-title">Daftar Jenis Hewan</h2>
        @if(session('pawcare_role') === 'SuperAdmin')
            <a href="{{ route('admin.jenis.create') }}" class="btn btn-primary btn-sm">+ Tambah Jenis</a>
        @endif
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Kode</th><th>Nama Jenis</th><th>Jumlah Ras</th><th>Jumlah Hewan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_jenis_hewan }}</td>
                        <td>{{ $item->nama_jenis }}</td>
                        <td>{{ $item->ras_count }}</td>
                        <td>{{ $item->hewan_count }}</td>
                        <td style="display:flex; gap:6px;">
                            @if(session('pawcare_role') === 'SuperAdmin')
                                <a href="{{ route('admin.jenis.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.jenis.destroy', $item) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            @else
                                <span class="text-muted">Read-only</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Belum ada data jenis hewan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
