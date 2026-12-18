@extends('layouts.public')

@section('title', 'Pembayaran ' . $pembayaran->kode_pembayaran . ' — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container" style="max-width: 560px;">
        <div class="card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
                <h1 class="page-title" style="font-size:20px;">Pembayaran {{ $pembayaran->metode }}</h1>
                <span class="badge {{ $pembayaran->status === 'Success' ? 'badge-success' : ($pembayaran->status === 'Failed' ? 'badge-danger' : 'badge-warning') }}">
                    {{ $pembayaran->status }}
                </span>
            </div>

            <div class="card-subtle" style="margin-bottom: 18px;">
                <div style="margin-bottom:6px;"><strong>Kode:</strong> {{ $pembayaran->kode_pembayaran }}</div>
                <div style="margin-bottom:6px;"><strong>Referensi:</strong> <code>{{ $pembayaran->reference }}</code></div>
                <div style="margin-bottom:6px;"><strong>Total Tagihan:</strong> Rp {{ number_format((float) $pembayaran->amount, 0, ',', '.') }}</div>
                <div><strong>Provider:</strong> {{ $pembayaran->provider }}</div>
            </div>

            @if($pembayaran->status === 'Pending')
                <div class="card-subtle" style="text-align:center; margin-bottom: 18px;">
                    <div style="font-weight:700; margin-bottom:6px;">Simulasi QRIS / Payment Gateway</div>
                    <p class="text-muted" style="margin-bottom:14px;">Klik salah satu tombol di bawah untuk mensimulasikan callback pembayaran.</p>
                    <div style="display:flex; gap:10px; justify-content:center;">
                        <form method="POST" action="{{ route('pembayaran.simulate', $pembayaran) }}">
                            @csrf
                            <input type="hidden" name="status" value="Success">
                            <button type="submit" class="btn btn-primary">Simulasikan Sukses</button>
                        </form>
                        <form method="POST" action="{{ route('pembayaran.simulate', $pembayaran) }}">
                            @csrf
                            <input type="hidden" name="status" value="Failed">
                            <button type="submit" class="btn btn-danger">Simulasikan Gagal</button>
                        </form>
                    </div>
                </div>
            @endif

            <a href="{{ session('pawcare_auth') ? route('pembayaran.index') : route('donasi') }}" class="btn btn-outline" style="width:100%;">Kembali</a>
        </div>
    </div>
</section>
@endsection
