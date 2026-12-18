@extends('layouts.public')

@section('title', 'PawCare — Sistem Digital Adopsi & Manajemen Shelter')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="badge badge-success" style="margin-bottom: 14px;">Shelter &amp; Adopsi Terverifikasi</span>
            <h1 class="hero-title">Temukan Sahabat Baru dengan Proses Adopsi yang Aman &amp; Transparan</h1>
            <p class="text-muted" style="font-size: 16px; margin-bottom: 24px;">
                PawCare mengintegrasikan rekam medis hewan, verifikasi identitas pengadopsi, kontrak digital bermaterai, serta pengelolaan donasi secara terbuka.
            </p>
            <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom: 28px;">
                <a href="{{ route('katalog') }}" class="btn btn-primary">Lihat Katalog Hewan</a>
                <a href="{{ route('donasi') }}" class="btn btn-outline">Dukung Shelter</a>
            </div>
            <div class="grid-3" style="gap:12px;">
                <div class="card-subtle">
                    <div style="font-size:22px; font-weight:700;">{{ $stats['tersedia'] }}</div>
                    <div class="text-muted" style="font-size:12px;">Siap Diadopsi</div>
                </div>
                <div class="card-subtle">
                    <div style="font-size:22px; font-weight:700;">{{ $stats['diadopsi'] }}</div>
                    <div class="text-muted" style="font-size:12px;">Adopsi Selesai</div>
                </div>
                <div class="card-subtle">
                    <div style="font-size:22px; font-weight:700;">{{ $stats['donatur'] }}</div>
                    <div class="text-muted" style="font-size:12px;">Donasi Terkonfirmasi</div>
                </div>
            </div>
        </div>
        <div class="hero-img-wrap">
            <img src="{{ asset('images/hero-cat.png') }}" alt="Kucing di PawCare Shelter">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; gap:16px; margin-bottom: 24px; flex-wrap:wrap;">
            <div>
                <h2 class="section-title">Hewan Siap Diadopsi</h2>
                <p class="text-muted">Setiap hewan telah melalui pemeriksaan kesehatan dan pendataan shelter.</p>
            </div>
            <a href="{{ route('katalog') }}" class="btn btn-outline btn-sm">Lihat Semua</a>
        </div>

        <div class="grid-3">
            @forelse($featuredPets as $pet)
                <article class="pet-card">
                    <img class="pet-card-img" src="{{ $pet->url_foto_hewan ? asset($pet->url_foto_hewan) : asset('images/hero-cat-alt.png') }}" alt="{{ $pet->nama_hewan }}">
                    <div class="pet-card-body">
                        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
                            <strong style="font-size:17px;">{{ $pet->nama_hewan }}</strong>
                            <span class="badge badge-success">{{ $pet->status_adopsi }}</span>
                        </div>
                        <div class="text-muted">{{ $pet->jenis->nama_jenis ?? '-' }} &middot; {{ $pet->ras->nama_ras ?? '-' }}</div>
                        <div class="text-muted">{{ $pet->jenis_kelamin }} &middot; {{ $pet->estimasi_umur }} bulan</div>
                        <p class="text-muted" style="margin-top:4px; flex:1;">{{ \Illuminate\Support\Str::limit($pet->deskripsi, 90) }}</p>
                        <a href="{{ route('hewan.detail', $pet) }}" class="btn btn-outline btn-sm" style="margin-top:8px;">Lihat Detail</a>
                    </div>
                </article>
            @empty
                <div class="card">Belum ada hewan tersedia saat ini.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
