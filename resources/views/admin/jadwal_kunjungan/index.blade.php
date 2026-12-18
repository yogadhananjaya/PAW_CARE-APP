@extends('layouts.dashboard')

@section('title', 'Jadwal Kunjungan — PawCare')
@section('page_title', 'Kelola Jadwal Kunjungan')

@section('content')
<div class="card">
    <h2 class="section-title" style="margin-bottom:14px;">Daftar Jadwal Kunjungan</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Pengadopsi</th><th>Hewan</th><th>Metode</th><th>Jadwal</th><th>Status</th><th>Ubah Status</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_jadwal_kunjungan }}</td>
                        <td>{{ $item->pengadopsi->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->hewan->nama_hewan ?? '-' }}</td>
                        <td>{{ $item->metode }}</td>
                        <td>{{ $item->tanggal_jadwal->format('d M Y H:i') }}</td>
                        <td><span class="badge badge-info">{{ $item->status_jadwal }}</span></td>
                        <td>
                            <form method="POST" action="{{ route('admin.jadwal-kunjungan.status', $item) }}" style="display:flex; gap:6px;">
                                @csrf @method('PATCH')
                                <select name="status_jadwal" class="form-control" style="padding:4px 8px; font-size:13px; width:auto;">
                                    @foreach(['Menunggu','Dikonfirmasi','Selesai','Batal'] as $st)
                                        <option value="{{ $st }}" {{ $item->status_jadwal === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">Belum ada jadwal kunjungan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
