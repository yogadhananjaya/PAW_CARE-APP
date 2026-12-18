@extends('layouts.dashboard')

@section('title', 'Edit Vaksin — PawCare')
@section('page_title', 'Edit Vaksin')

@section('content')
<div class="card" style="max-width:540px;">
    <form method="POST" action="{{ route('admin.vaksin.update', $vaksin) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Nama Vaksin</label>
            <input type="text" name="nama_vaksin" value="{{ old('nama_vaksin', $vaksin->nama_vaksin) }}" class="form-control" required>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Jenis Hewan</label>
                <select name="id_jenis" class="form-control" required>
                    @foreach($jenisList as $j)
                        <option value="{{ $j->id_jenis }}" {{ $vaksin->id_jenis == $j->id_jenis ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $vaksin->stok) }}" min="0" class="form-control" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                @foreach(['Tersedia', 'Habis', 'Discontinue'] as $st)
                    <option value="{{ $st }}" {{ $vaksin->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="2" class="form-control">{{ old('deskripsi', $vaksin->deskripsi) }}</textarea>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.vaksin.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
