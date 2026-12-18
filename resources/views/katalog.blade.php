@extends('layouts.public')

@section('title', 'Katalog Hewan — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container">
        <div style="margin-bottom: 24px;">
            <h1 class="page-title">Katalog Hewan Shelter</h1>
            <p class="text-muted">Cari hewan berdasarkan nama, jenis, atau status adopsi.</p>
        </div>

        <form method="GET" action="{{ route('katalog') }}" class="card" style="margin-bottom: 24px; display:flex; gap:12px; flex-wrap:wrap; align-items:flex-end;">
            <div style="flex:2; min-width:200px;">
                <label class="form-label">Pencarian</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama atau deskripsi hewan...">
            </div>
            <div style="flex:1; min-width:160px;">
                <label class="form-label">Jenis Hewan</label>
                <select name="jenis" class="form-control">
                    <option value="">Semua Jenis</option>
                    @foreach($jenisList as $j)
                        <option value="{{ $j->id_jenis }}" {{ request('jenis') == $j->id_jenis ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1; min-width:160px;">
                <label class="form-label">Status</label>
                <select name="status" class="form-control">
                    <option value="">Semua Status</option>
                    @foreach(['Tersedia', 'Dalam Proses', 'Karantina'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('katalog') }}" class="btn btn-outline">Reset</a>
            </div>
        </form>

        <div class="grid-3">
            @forelse($pets as $pet)
                <article class="pet-card">
                    <img class="pet-card-img" src="{{ $pet->url_foto_hewan ? asset($pet->url_foto_hewan) : asset('images/hero-cat-alt.png') }}" alt="{{ $pet->nama_hewan }}">
                    <div class="pet-card-body">
                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            <strong style="font-size:17px;">{{ $pet->nama_hewan }}</strong>
                            @php
                                $badgeClass = match($pet->status_adopsi) {
                                    'Tersedia' => 'badge-success',
                                    'Karantina' => 'badge-warning',
                                    default => 'badge-info',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $pet->status_adopsi }}</span>
                        </div>
                        <div class="text-muted">{{ $pet->jenis->nama_jenis ?? '-' }} &middot; {{ $pet->ras->nama_ras ?? '-' }}</div>
                        <div class="text-muted">{{ $pet->jenis_kelamin }} &middot; {{ $pet->estimasi_umur }} bulan</div>
                        <p class="text-muted" style="flex:1;">{{ \Illuminate\Support\Str::limit($pet->deskripsi, 95) }}</p>
                        <a href="{{ route('hewan.detail', $pet) }}" class="btn btn-primary btn-sm" style="margin-top:8px;">Detail &amp; Adopsi</a>
                    </div>
                </article>
            @empty
                <div class="card" style="grid-column: 1 / -1;">Tidak ada hewan yang sesuai dengan filter pencarian.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
