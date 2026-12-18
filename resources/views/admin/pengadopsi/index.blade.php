@extends('layouts.dashboard')

@section('title', 'Pengadopsi — PawCare')
@section('page_title', 'Data & Verifikasi Pengadopsi')

@section('content')
<div class="card">
    <h2 class="section-title" style="margin-bottom:16px;">Daftar Pengadopsi</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Nama</th><th>NIK</th><th>No. HP</th><th>Status Verifikasi</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_pengadopsi }}</td>
                        <td>
                            <strong>{{ $item->nama_lengkap }}</strong>
                            <div class="text-muted" style="font-size:12px;">{{ $item->email }}</div>
                        </td>
                        <td>{{ $item->nik ?? '-' }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td><span class="badge {{ $item->status_verifikasi === 'Terverifikasi' ? 'badge-success' : 'badge-warning' }}">{{ $item->status_verifikasi }}</span></td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            @if(session('pawcare_role') === 'SuperAdmin')
                                @if($item->status_verifikasi !== 'Terverifikasi')
                                    <form method="POST" action="{{ route('admin.pengadopsi.verify', $item) }}">
                                        @csrf
                                        <input type="hidden" name="status_verifikasi" value="Terverifikasi">
                                        <button type="submit" class="btn btn-primary btn-sm">Setujui KTP</button>
                                    </form>
                                @endif
                                @if($item->status_verifikasi !== 'Ditolak')
                                    <form method="POST" action="{{ route('admin.pengadopsi.verify', $item) }}">
                                        @csrf
                                        <input type="hidden" name="status_verifikasi" value="Ditolak">
                                        <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted">Read-only</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">Belum ada data pengadopsi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
