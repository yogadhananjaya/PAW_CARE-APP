@extends('layouts.public')

@section('title', $hewan->nama_hewan . ' — Detail Hewan PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container">
        <a href="{{ route('katalog') }}" class="btn btn-outline btn-sm" style="margin-bottom: 18px;">&larr; Kembali ke Katalog</a>

        <div class="grid-2" style="align-items:start;">
            <div class="card" style="padding: 12px;">
                <img src="{{ $hewan->url_foto_hewan ? asset($hewan->url_foto_hewan) : asset('images/hero-cat-alt.png') }}"
                     alt="{{ $hewan->nama_hewan }}"
                     style="width:100%; height:380px; object-fit:cover; border-radius:var(--radius-sm);">
            </div>

            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                    <h1 class="page-title">{{ $hewan->nama_hewan }}</h1>
                    <span class="badge {{ $hewan->status_adopsi === 'Tersedia' ? 'badge-success' : 'badge-warning' }}">{{ $hewan->status_adopsi }}</span>
                </div>

                <div class="grid-2" style="gap:12px; margin-bottom:18px;">
                    <div class="card-subtle">
                        <div class="text-muted" style="font-size:12px;">Jenis &amp; Ras</div>
                        <strong>{{ $hewan->jenis->nama_jenis ?? '-' }} / {{ $hewan->ras->nama_ras ?? '-' }}</strong>
                    </div>
                    <div class="card-subtle">
                        <div class="text-muted" style="font-size:12px;">Gender &amp; Umur</div>
                        <strong>{{ $hewan->jenis_kelamin }}, {{ $hewan->estimasi_umur }} bulan</strong>
                    </div>
                </div>

                <p style="margin-bottom: 14px;">{{ $hewan->deskripsi ?: 'Belum ada deskripsi tambahan.' }}</p>

                @if($hewan->hobi || $hewan->funfact)
                    <div class="card-subtle" style="margin-bottom: 18px;">
                        @if($hewan->hobi)<div style="margin-bottom:4px;"><strong>Kebiasaan:</strong> {{ $hewan->hobi }}</div>@endif
                        @if($hewan->funfact)<div><strong>Fakta Unik:</strong> {{ $hewan->funfact }}</div>@endif
                    </div>
                @endif

                @if($hewan->status_adopsi === 'Tersedia')
                    @if(session('pawcare_auth') && session('pawcare_role') === 'Pengadopsi')
                        <a href="{{ route('adopter.proses', $hewan) }}" class="btn btn-primary" style="width:100%;">Ajukan Adopsi {{ $hewan->nama_hewan }}</a>
                    @elseif(! session('pawcare_auth'))
                        <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;">Masuk sebagai Pengadopsi untuk Mengadopsi</a>
                    @endif
                @else
                    <div class="alert alert-danger" style="margin-bottom:0;">
                        Hewan ini berstatus <strong>{{ $hewan->status_adopsi }}</strong> sehingga belum dapat diajukan untuk adopsi.
                    </div>
                @endif
            </div>
        </div>

        <div class="card" style="margin-top: 24px;">
            <h2 class="section-title" style="margin-bottom: 14px;">Riwayat Kesehatan &amp; Vaksinasi</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Tindakan</th>
                            <th>Catatan Medis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hewan->riwayatKesehatan as $rk)
                            <tr>
                                <td>{{ $rk->tanggal->format('d M Y') }}</td>
                                <td><span class="badge {{ $rk->tipe === 'Vaksinasi' ? 'badge-info' : 'badge-neutral' }}">{{ $rk->tipe }}</span></td>
                                <td>{{ $rk->deskripsi }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-muted">Belum ada catatan riwayat kesehatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
