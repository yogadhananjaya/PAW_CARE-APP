@extends('layouts.public')

@section('title', 'Donasi Shelter — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container">
        <div style="margin-bottom: 24px;">
            <h1 class="page-title">Dukung Perawatan Hewan Shelter</h1>
            <p class="text-muted">Total donasi terkonfirmasi: <strong>Rp {{ number_format((float) $totalPemasukan, 0, ',', '.') }}</strong></p>
        </div>

        <div class="grid-2" style="align-items:start;">
            <div class="card">
                <h2 class="section-title" style="margin-bottom: 16px;">Formulir Donasi</h2>
                <form method="POST" action="{{ route('donasi.submit') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Nama Donatur</label>
                        <input type="text" name="nama_donatur" value="{{ old('nama_donatur', session('pawcare_name')) }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nominal Donasi (Rp)</label>
                        <input type="number" name="nominal" value="{{ old('nominal', 50000) }}" min="10000" step="1000" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-control" required>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Catatan / Pesan</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Pesan untuk shelter...">{{ old('keterangan') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Lanjutkan ke Pembayaran</button>
                </form>
            </div>

            <div class="card">
                <h2 class="section-title" style="margin-bottom: 16px;">Donatur Terkini</h2>
                @forelse($recentDonors as $donor)
                    <div style="padding:12px 0; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; gap:12px;">
                        <div>
                            <strong>{{ $donor->nama_donatur }}</strong>
                            <div class="text-muted" style="font-size:12px;">{{ $donor->tanggal->format('d M Y') }} &middot; {{ $donor->metode_pembayaran }}</div>
                            @if($donor->keterangan)
                                <div class="text-muted" style="font-size:13px; margin-top:2px;">{{ $donor->keterangan }}</div>
                            @endif
                        </div>
                        <strong style="color: var(--accent-primary); white-space:nowrap;">Rp {{ number_format((float) $donor->nominal, 0, ',', '.') }}</strong>
                    </div>
                @empty
                    <p class="text-muted">Belum ada donatur terkonfirmasi.</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
