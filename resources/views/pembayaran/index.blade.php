@extends(in_array(session('pawcare_role'), ['SuperAdmin', 'Koordinator']) ? 'layouts.dashboard' : 'layouts.public')

@section('title', 'Riwayat Pembayaran — PawCare')
@section('page_title', 'Riwayat Pembayaran')

@section('content')
<div class="{{ in_array(session('pawcare_role'), ['SuperAdmin', 'Koordinator']) ? '' : 'container section' }}">
    <div class="card">
        <h1 class="page-title" style="font-size:20px; margin-bottom:16px;">Daftar Transaksi Pembayaran</h1>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Referensi</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td>{{ $p->kode_pembayaran }}</td>
                            <td><code>{{ $p->reference }}</code></td>
                            <td>{{ $p->metode }}</td>
                            <td>Rp {{ number_format((float) $p->amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $p->status === 'Success' ? 'badge-success' : ($p->status === 'Failed' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td><a href="{{ route('pembayaran.show', $p) }}" class="btn btn-outline btn-sm">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Belum ada transaksi pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
