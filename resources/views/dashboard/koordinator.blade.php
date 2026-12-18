@extends('layouts.dashboard')

@section('title', 'Dashboard Koordinator — PawCare')
@section('page_title', 'Dashboard Koordinator')

@section('content')
<div class="grid-4" style="margin-bottom: 24px;">
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Riwayat Kesehatan (Bulan Ini)</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px;">{{ $metrics['riwayat_bulan_ini'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Kunjungan Hari Ini</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px;">{{ $metrics['kunjungan_hari_ini'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Adopsi Aktif / Proses</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px;">{{ $metrics['adopsi_aktif'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Kandang Tersedia</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px; color:var(--accent-primary);">{{ $metrics['kandang_tersedia'] }}</div>
    </div>
</div>

<div class="grid-2" style="align-items:start;">
    <div class="card">
        <h2 class="section-title" style="margin-bottom:12px;">Tugas Menunggu</h2>
        <div class="table-wrap" style="margin-bottom:14px;">
            <table>
                <thead><tr><th>Kunjungan</th><th>Pengadopsi</th><th>Jadwal</th></tr></thead>
                <tbody>
                    @forelse($waitingVisits as $w)
                        <tr>
                            <td>{{ $w->hewan->nama_hewan ?? '-' }}</td>
                            <td>{{ $w->pengadopsi->nama_lengkap ?? '-' }}</td>
                            <td>{{ $w->tanggal_jadwal->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">Tidak ada jadwal kunjungan menunggu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($waitingQuarantine->isNotEmpty())
            <h3 style="font-size:15px; margin-bottom:8px;">Menunggu Persetujuan Rilis Karantina</h3>
            @foreach($waitingQuarantine as $q)
                <div class="card-subtle" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <span>{{ $q->nama_hewan }} ({{ $q->kode_hewan }})</span>
                    <form method="POST" action="{{ route('admin.hewan.release', $q) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">Setujui Rilis</button>
                    </form>
                </div>
            @endforeach
        @endif
    </div>

    <div class="card">
        <h2 class="section-title" style="margin-bottom:12px;">Aksi Cepat</h2>
        <div style="display:flex; flex-direction:column; gap:10px;">
            <a href="{{ route('admin.jadwal-kunjungan.index') }}" class="btn btn-primary">Kelola Jadwal Kunjungan</a>
            <a href="{{ route('admin.penempatan-kandang.index') }}" class="btn btn-outline">Penempatan Kandang</a>
            <a href="{{ route('admin.transaksi-adopsi.index') }}" class="btn btn-outline">Kelola Transaksi Adopsi</a>
        </div>
    </div>
</div>
@endsection
