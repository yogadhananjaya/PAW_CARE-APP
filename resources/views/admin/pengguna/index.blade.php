@extends('layouts.dashboard')

@section('title', 'Pengguna — PawCare')
@section('page_title', 'Master Pengguna')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <h2 class="section-title">Daftar Akun Pengguna</h2>
        <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary btn-sm">+ Tambah Pengguna</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Nama Lengkap</th><th>Username</th><th>Jabatan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_pengguna }}</td>
                        <td>{{ $item->nama_lengkap }}</td>
                        <td>{{ $item->nama_pengguna }}</td>
                        <td>{{ $item->jabatan }}</td>
                        <td><span class="badge {{ $item->status === 'Aktif' ? 'badge-success' : 'badge-warning' }}">{{ $item->status }}</span></td>
                        <td style="display:flex; gap:6px;">
                            <a href="{{ route('admin.pengguna.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">Belum ada pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
