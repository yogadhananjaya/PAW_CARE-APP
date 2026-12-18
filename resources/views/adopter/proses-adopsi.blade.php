@extends('layouts.public')

@section('title', 'Pengajuan Adopsi — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container" style="max-width: 720px;">
        <div class="card">
            <h1 class="page-title" style="font-size:22px; margin-bottom:6px;">Pengajuan Adopsi: {{ $hewan->nama_hewan }}</h1>
            <p class="text-muted" style="margin-bottom: 20px;">{{ $hewan->jenis->nama_jenis ?? '-' }} &middot; {{ $hewan->ras->nama_ras ?? '-' }} &middot; {{ $hewan->estimasi_umur }} bulan</p>

            @if(! $cooldown['allowed'])
                <div class="alert alert-danger">{{ $cooldown['reason'] }}</div>
                <a href="{{ route('dashboard.pengadopsi') }}" class="btn btn-outline">Kembali ke Dashboard</a>
            @else
                <form method="POST" action="{{ route('adopter.proses.submit', $hewan) }}">
                    @csrf
                    <div class="grid-2" style="gap:12px;">
                        <div class="form-group">
                            <label class="form-label">Metode Pertemuan</label>
                            <select name="metode" class="form-control" required>
                                <option value="Kunjungan ke Shelter">Kunjungan ke Shelter</option>
                                <option value="Jemput ke Rumah">Jemput ke Rumah</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tanggal &amp; Jam Kunjungan</label>
                            <input type="datetime-local" name="tanggal_jadwal" value="{{ old('tanggal_jadwal', now()->addDays(2)->format('Y-m-d\T10:00')) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Alamat Tujuan (jika jemput ke rumah)</label>
                        <textarea name="alamat_tujuan" rows="2" class="form-control">{{ old('alamat_tujuan', $adopter->alamat) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Metode Pembayaran Biaya Administrasi (Rp 150.000)</label>
                        <select name="metode_pembayaran" class="form-control" required>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>
                    <div class="card-subtle" style="margin-bottom: 16px;">
                        <label style="display:flex; gap:10px; align-items:flex-start; cursor:pointer;">
                            <input type="checkbox" name="setuju_komitmen" value="1" required style="margin-top:4px;">
                            <span style="font-size:13px;">Saya berkomitmen merawat hewan dengan layak, tidak menelantarkan atau memperjualbelikan, dan bersedia menandatangani kontrak adopsi digital bermaterai.</span>
                        </label>
                    </div>
                    <div style="display:flex; gap:10px;">
                        <button type="submit" class="btn btn-primary">Ajukan &amp; Lanjut Tanda Tangan</button>
                        <a href="{{ route('hewan.detail', $hewan) }}" class="btn btn-outline">Batal</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</section>
@endsection
