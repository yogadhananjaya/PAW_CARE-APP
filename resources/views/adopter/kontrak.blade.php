@extends('layouts.public')

@section('title', 'Kontrak Adopsi — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container" style="max-width: 820px;">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; border-bottom:1px solid var(--border); padding-bottom:16px; margin-bottom:18px;">
                <div>
                    <h1 class="page-title" style="font-size:22px;">Kontrak Adopsi Digital PawCare</h1>
                    <div class="text-muted">Kode Kontrak: {{ $transaksi->kode_transaksi_adopsi }} &middot; Tanggal: {{ $transaksi->tanggal_adopsi->format('d M Y') }}</div>
                </div>
                <span class="badge badge-info">{{ $transaksi->status_kontrak }}</span>
            </div>

            <div class="grid-2" style="gap:14px; margin-bottom:20px;">
                <div class="card-subtle">
                    <strong>Data Pengadopsi</strong>
                    <div class="text-muted" style="margin-top:6px;">
                        Nama: {{ $transaksi->pengadopsi->nama_lengkap ?? '-' }}<br>
                        NIK: {{ $transaksi->pengadopsi->nik ?? '-' }}<br>
                        Alamat: {{ $transaksi->pengadopsi->alamat ?? '-' }}
                    </div>
                </div>
                <div class="card-subtle">
                    <strong>Data Hewan</strong>
                    <div class="text-muted" style="margin-top:6px;">
                        Nama: {{ $transaksi->hewan->nama_hewan ?? '-' }}<br>
                        Jenis/Ras: {{ $transaksi->hewan->jenis->nama_jenis ?? '-' }} / {{ $transaksi->hewan->ras->nama_ras ?? '-' }}<br>
                        Gender: {{ $transaksi->hewan->jenis_kelamin ?? '-' }}
                    </div>
                </div>
            </div>

            <p style="margin-bottom:20px; font-size:14px;">
                Pihak Pertama (PawCare Shelter) menyerahkan hak pemeliharaan hewan tersebut kepada Pihak Kedua (Pengadopsi) dengan syarat menjaga kesehatan, memberi pakan dan tempat tinggal yang layak, serta tidak memperjualbelikan hewan tersebut.
            </p>

            <div class="grid-2" style="gap:20px; margin-bottom:20px;">
                <div class="card-subtle" style="text-align:center;">
                    <div class="text-muted" style="margin-bottom:8px;">Tanda Tangan Pengadopsi</div>
                    @if($transaksi->ttd_adopter)
                        <img src="{{ $transaksi->ttd_adopter }}" alt="TTD Adopter" style="max-height:90px; margin:0 auto;">
                    @else
                        <div class="text-muted">Belum ditandatangani</div>
                    @endif
                </div>
                <div class="card-subtle" style="text-align:center;">
                    <div class="text-muted" style="margin-bottom:8px;">Tanda Tangan Shelter &amp; Materai Digital</div>
                    @if($transaksi->ttd_admin)
                        <img src="{{ $transaksi->ttd_admin }}" alt="TTD Admin" style="max-height:90px; margin:0 auto;">
                    @else
                        <div class="text-muted">Menunggu pengesahan koordinator</div>
                    @endif
                </div>
            </div>

            <div style="display:flex; gap:10px;">
                <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Cetak Kontrak</button>
                <a href="{{ url()->previous() }}" class="btn btn-outline btn-sm">Kembali</a>
            </div>
        </div>
    </div>
</section>
@endsection
