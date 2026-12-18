@extends('layouts.dashboard')

@section('title', 'Overview System — PawCare')
@section('page_title', 'Overview System (Super Admin)')

@section('content')
<div class="grid-4" style="margin-bottom: 24px;">
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Total Hewan Tersedia</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px;">{{ $metrics['tersedia'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Hewan Karantina</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px; color:var(--accent-secondary);">{{ $metrics['karantina'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Adopter Belum Verifikasi</div>
        <div style="font-size:28px; font-weight:700; margin-top:4px;">{{ $metrics['belum_verifikasi'] }}</div>
    </div>
    <div class="card">
        <div class="text-muted" style="font-size:12px;">Total Donasi Bulan Ini</div>
        <div style="font-size:24px; font-weight:700; margin-top:4px; color:var(--accent-primary);">Rp {{ number_format((float) $metrics['donasi_bulan_ini'], 0, ',', '.') }}</div>
    </div>
</div>

<div class="grid-2" style="margin-bottom: 24px; align-items:start;">
    <div class="card">
        <h2 class="section-title" style="margin-bottom:14px;">Grafik Hewan Diadopsi ({{ date('Y') }})</h2>
        <canvas id="adoptionChart" height="160"></canvas>
    </div>

    <div class="card">
        <h2 class="section-title" style="margin-bottom:14px;">Aksi Cepat</h2>
        <div style="display:flex; flex-direction:column; gap:10px;">
            <a href="{{ route('admin.hewan.create') }}" class="btn btn-primary">+ Tambah Data Hewan</a>
            <a href="{{ route('admin.pengadopsi.index') }}" class="btn btn-outline">Verifikasi Adopter Baru</a>
            <a href="{{ route('admin.laporan.pemasukan.pdf') }}" target="_blank" class="btn btn-outline">Laporan Donasi Pemasukan (PDF)</a>
            <a href="{{ route('admin.laporan.donasi.pdf') }}" target="_blank" class="btn btn-outline">Laporan Donasi Lengkap (PDF)</a>
            <a href="{{ route('admin.laporan.donasi.excel') }}" class="btn btn-outline">Export Laporan Donasi (CSV)</a>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h2 class="section-title" style="margin-bottom:12px;">Adopter Menunggu Verifikasi</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>NIK</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($pendingVerifications as $p)
                        <tr>
                            <td>{{ $p->nama_lengkap }}</td>
                            <td>{{ $p->nik ?? '-' }}</td>
                            <td><span class="badge badge-warning">{{ $p->status_verifikasi }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">Tidak ada pengadopsi menunggu verifikasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="section-title" style="margin-bottom:12px;">Donasi Menunggu Konfirmasi</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Donatur</th><th>Nominal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($pendingDonations as $d)
                        <tr>
                            <td>{{ $d->nama_donatur }}</td>
                            <td>Rp {{ number_format((float) $d->nominal, 0, ',', '.') }}</td>
                            <td><span class="badge badge-warning">{{ $d->status_konfirmasi }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-muted">Semua donasi sudah diproses.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('adoptionChart');
if (ctx) {
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
            datasets: [{
                label: 'Jumlah Adopsi',
                data: @json($monthlyAdoptions),
                backgroundColor: '#3D5A4C',
                borderRadius: 4
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
        }
    });
}
</script>
@endpush
