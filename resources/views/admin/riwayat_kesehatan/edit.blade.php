@extends('layouts.dashboard')

@section('title', 'Edit Riwayat Kesehatan — PawCare')
@section('page_title', 'Edit Riwayat Kesehatan')

@section('content')
<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('admin.riwayat-kesehatan.update', $riwayatKesehatan) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Hewan</label>
            <input type="text" value="{{ $riwayatKesehatan->hewan->nama_hewan ?? '-' }}" class="form-control" disabled>
        </div>
        <div class="form-group">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $riwayatKesehatan->tanggal->format('Y-m-d')) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Catatan Pemeriksaan</label>
            <textarea name="deskripsi" rows="3" class="form-control" required>{{ old('deskripsi', $riwayatKesehatan->deskripsi) }}</textarea>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.riwayat-kesehatan.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
