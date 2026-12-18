@extends('layouts.dashboard')

@section('title', 'Dashboard Perawat Hewan — PawCare')
@section('page_title', 'Dashboard Perawat Hewan')

@section('content')
<div class="grid-4" style="margin-bottom: 24px;">
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Hewan Sakit / Karantina</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px; color:var(--accent-secondary);">{{ $metrics['karantina'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Menunggu Persetujuan Rilis</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px;">{{ $metrics['menunggu_rilis'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Hewan Sehat &amp; Tersedia</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px; color:var(--accent-primary);">{{ $metrics['tersedia'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Rekam Medis Hari Ini</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px;">{{ $metrics['rekam_hari_ini'] }}</div>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 24px;">
    <div class="card">
        <h2 class="section-title" style="margin-bottom:10px;">Peringatan Kandang (&ge;80% Kapasitas)</h2>
        @forelse($almostFullCages as $cage)
            <div class="card-subtle" style="margin-bottom:8px;">
                <strong>{{ $cage->nama_kandang }}</strong> &mdash; {{ $cage->penempatan_aktif_count }}/{{ $cage->kapasitas }} terisi
            </div>
        @empty
            <p class="text-muted">Semua kandang masih dalam kapasitas aman.</p>
        @endforelse
    </div>

    <div class="card">
        <h2 class="section-title" style="margin-bottom:10px;">Hewan Baru Belum Diperiksa</h2>
        @forelse($unexaminedAnimals as $animal)
            <div class="card-subtle" style="margin-bottom:8px; display:flex; justify-content:space-between; align-items:center;">
                <span>{{ $animal->nama_hewan }} ({{ $animal->kode_hewan }})</span>
                <a href="{{ route('admin.riwayat-kesehatan.create') }}" class="btn btn-primary btn-sm">Catat Pemeriksaan</a>
            </div>
        @empty
            <p class="text-muted">Semua hewan sudah memiliki catatan pemeriksaan.</p>
        @endforelse
    </div>
</div>

<div class="card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <h2 class="section-title">5 Tindakan Medis Terakhir</h2>
        <a href="{{ route('admin.riwayat-kesehatan.index') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Hewan</th><th>Tipe</th><th>Tanggal</th><th>Perawat</th><th>Keterangan</th></tr></thead>
            <tbody>
                @forelse($recentRecords as $r)
                    <tr>
                        <td>{{ $r->hewan->nama_hewan ?? '-' }}</td>
                        <td><span class="badge badge-info">{{ $r->tipe }}</span></td>
                        <td>{{ $r->tanggal->format('d M Y') }}</td>
                        <td>{{ $r->pengguna->nama_lengkap ?? '-' }}</td>
                        <td>{{ $r->deskripsi }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Belum ada tindakan medis tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
