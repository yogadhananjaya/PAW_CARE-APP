@extends('layouts.public')

@section('title', 'Dashboard Pengadopsi — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px; margin-bottom:24px;">
            <div>
                <h1 class="page-title">Dashboard Pengadopsi</h1>
                <p class="text-muted">Selamat datang, {{ $adopter->nama_lengkap ?? session('pawcare_name') }}</p>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('adopter.verifikasi') }}" class="btn btn-outline btn-sm">Verifikasi KTP</a>
                <a href="{{ route('katalog') }}" class="btn btn-primary btn-sm">Jelajahi Katalog</a>
                <a href="{{ route('pembayaran.index') }}" class="btn btn-outline btn-sm">Riwayat Pembayaran</a>
            </div>
        </div>

        @if($adopter)
            @php
                $verifBadge = match($adopter->status_verifikasi) {
                    'Terverifikasi' => 'badge-success',
                    'Menunggu' => 'badge-warning',
                    'Ditolak' => 'badge-danger',
                    default => 'badge-neutral',
                };
            @endphp
            <div class="card" style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
                <div>
                    <strong>Status Verifikasi Identitas (KTP)</strong>
                    <div class="text-muted">NIK: {{ $adopter->nik ?? 'Belum diisi' }} &middot; {{ $adopter->catatan_verifikasi ?? 'Pastikan data KTP sesuai identitas.' }}</div>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="badge {{ $verifBadge }}">{{ $adopter->status_verifikasi }}</span>
                    @if($adopter->status_verifikasi !== 'Terverifikasi')
                        <a href="{{ route('adopter.verifikasi') }}" class="btn btn-primary btn-sm">Lengkapi KTP</a>
                    @endif
                </div>
            </div>
        @endif

        <div class="grid-2" style="margin-bottom: 24px; align-items:start;">
            <div class="card">
                <h2 class="section-title" style="margin-bottom:12px;">Pengajuan Adopsi Saya</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Hewan</th>
                                <th>Status Kontrak</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($adoptions as $tx)
                                <tr>
                                    <td>{{ $tx->kode_transaksi_adopsi }}</td>
                                    <td>{{ $tx->hewan->nama_hewan ?? '-' }}</td>
                                    <td><span class="badge badge-info">{{ $tx->status_kontrak }}</span></td>
                                    <td style="display:flex; gap:6px; flex-wrap:wrap;">
                                        @if($tx->status_kontrak === 'Draft')
                                            <a href="{{ route('adopter.tanda-tangan', $tx) }}" class="btn btn-primary btn-sm">Tanda Tangan</a>
                                        @endif
                                        <a href="{{ route('adopter.kontrak', $tx) }}" class="btn btn-outline btn-sm">Kontrak</a>
                                        @if($tx->status_kontrak !== 'Aktif' && $tx->status_kontrak !== 'Batal')
                                            <form method="POST" action="{{ route('adopter.batal', $tx) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm">Batal</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-muted">Belum ada pengajuan adopsi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <h2 class="section-title" style="margin-bottom:12px;">Jadwal Kunjungan Saya</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Hewan</th>
                                <th>Metode</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($visits as $v)
                                <tr>
                                    <td>{{ $v->kode_jadwal_kunjungan }}</td>
                                    <td>{{ $v->hewan->nama_hewan ?? '-' }}</td>
                                    <td>{{ $v->metode }}</td>
                                    <td>{{ $v->tanggal_jadwal->format('d M Y H:i') }}</td>
                                    <td><span class="badge badge-neutral">{{ $v->status_jadwal }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted">Belum ada jadwal kunjungan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <h2 class="section-title" style="margin-bottom: 14px;">Rekomendasi Hewan Tersedia</h2>
        <div class="grid-3">
            @foreach($availablePets as $pet)
                <article class="pet-card">
                    <img class="pet-card-img" src="{{ $pet->url_foto_hewan ? asset($pet->url_foto_hewan) : asset('images/hero-cat-alt.png') }}" alt="{{ $pet->nama_hewan }}">
                    <div class="pet-card-body">
                        <strong>{{ $pet->nama_hewan }}</strong>
                        <div class="text-muted">{{ $pet->jenis->nama_jenis ?? '-' }} &middot; {{ $pet->ras->nama_ras ?? '-' }}</div>
                        <a href="{{ route('hewan.detail', $pet) }}" class="btn btn-outline btn-sm" style="margin-top:auto;">Lihat Detail</a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
