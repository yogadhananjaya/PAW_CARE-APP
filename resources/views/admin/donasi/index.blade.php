@extends('layouts.dashboard')

@section('title', 'Donasi — PawCare')
@section('page_title', 'Manajemen Donasi & Kas Shelter')

@section('content')
<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px;">
        <h2 class="section-title">Daftar Transaksi Donasi</h2>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('admin.laporan.donasi.pdf') }}" target="_blank" class="btn btn-outline btn-sm">PDF</a>
            <a href="{{ route('admin.laporan.donasi.excel') }}" class="btn btn-outline btn-sm">CSV</a>
            <a href="{{ route('admin.donasi.create') }}" class="btn btn-primary btn-sm">+ Catat Donasi</a>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Donatur</th><th>Kategori</th><th>Nominal</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_donasi }}</td>
                        <td>{{ $item->nama_donatur }}</td>
                        <td><span class="badge {{ $item->kategori === 'Pemasukan' ? 'badge-success' : 'badge-warning' }}">{{ $item->kategori }}</span></td>
                        <td>Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}</td>
                        <td>{{ $item->tanggal->format('d M Y') }}</td>
                        <td><span class="badge badge-neutral">{{ $item->status_konfirmasi }}</span></td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            @if($item->status_konfirmasi === 'Menunggu')
                                <form method="POST" action="{{ route('admin.donasi.confirm', $item) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Konfirmasi</button>
                                </form>
                                <form method="POST" action="{{ route('admin.donasi.reject', $item) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.donasi.destroy', $item) }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">Belum ada data donasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
