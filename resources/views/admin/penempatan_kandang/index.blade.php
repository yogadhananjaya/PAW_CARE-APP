@extends('layouts.dashboard')

@section('title', 'Penempatan Kandang — PawCare')
@section('page_title', 'Penempatan Kandang')

@section('content')
@if(in_array(session('pawcare_role'), ['SuperAdmin', 'Koordinator']))
<div class="card" style="margin-bottom: 20px;">
    <h2 class="section-title" style="margin-bottom:14px;">Tempatkan Hewan ke Kandang</h2>
    <form method="POST" action="{{ route('admin.penempatan-kandang.store') }}" class="grid-4" style="align-items:flex-end;">
        @csrf
        <div>
            <label class="form-label">Hewan</label>
            <select name="id_hewan" class="form-control" required>
                @foreach($hewanList as $h)
                    <option value="{{ $h->id_hewan }}">{{ $h->nama_hewan }} ({{ $h->kode_hewan }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Kandang</label>
            <select name="id_kandang" class="form-control" required>
                @foreach($kandangList as $k)
                    <option value="{{ $k->id_kandang }}">{{ $k->nama_kandang }} ({{ $k->penempatan_aktif_count }}/{{ $k->kapasitas }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" value="{{ date('Y-m-d') }}" class="form-control" required>
        </div>
        <div>
            <button type="submit" class="btn btn-primary" style="width:100%;">Tempatkan Hewan</button>
        </div>
    </form>
</div>
@endif

<div class="card">
    <h2 class="section-title" style="margin-bottom:14px;">Log Penempatan Kandang</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Hewan</th><th>Kandang</th><th>Masuk</th><th>Keluar</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        <td>{{ $item->kode_penempatan_kandang }}</td>
                        <td>{{ $item->hewan->nama_hewan ?? '-' }}</td>
                        <td>{{ $item->kandang->nama_kandang ?? '-' }}</td>
                        <td>{{ $item->tanggal_masuk->format('d M Y') }}</td>
                        <td>{{ $item->tanggal_keluar ? $item->tanggal_keluar->format('d M Y') : '-' }}</td>
                        <td><span class="badge {{ $item->status === 'Aktif' ? 'badge-success' : 'badge-neutral' }}">{{ $item->status }}</span></td>
                        <td>
                            @if($item->status === 'Aktif' && in_array(session('pawcare_role'), ['SuperAdmin', 'Koordinator']))
                                <form method="POST" action="{{ route('admin.penempatan-kandang.release', $item) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm">Keluarkan</button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-muted">Belum ada data penempatan kandang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
