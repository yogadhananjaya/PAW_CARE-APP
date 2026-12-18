@extends('layouts.dashboard')

@section('title', 'Transaksi Adopsi — PawCare')
@section('page_title', 'Kelola Transaksi & Kontrak Adopsi')

@section('content')
<div class="card">
    <h2 class="section-title" style="margin-bottom:14px;">Daftar Transaksi Adopsi</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Hewan</th><th>Pengadopsi</th><th>Tanggal</th><th>Status Kontrak</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_transaksi_adopsi }}</td>
                        <td>{{ $item->hewan->nama_hewan ?? '-' }}</td>
                        <td>{{ $item->pengadopsi->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->tanggal_adopsi->format('d M Y') }}</td>
                        <td><span class="badge badge-info">{{ $item->status_kontrak }}</span></td>
                        <td style="display:flex; gap:6px; flex-wrap:wrap;">
                            <a href="{{ route('adopter.kontrak', $item) }}" class="btn btn-outline btn-sm">Lihat Kontrak</a>
                            @if($item->status_kontrak === 'Ditandatangani')
                                <form method="POST" action="{{ route('admin.transaksi-adopsi.activate', $item) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm">Aktifkan Kontrak</button>
                                </form>
                            @endif
                            @if($item->status_kontrak !== 'Aktif' && $item->status_kontrak !== 'Batal')
                                <form method="POST" action="{{ route('admin.transaksi-adopsi.reject', $item) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">Belum ada transaksi adopsi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
