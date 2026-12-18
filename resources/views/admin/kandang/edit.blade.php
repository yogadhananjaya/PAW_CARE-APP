@extends('layouts.dashboard')

@section('title', 'Edit Kandang — PawCare')
@section('page_title', 'Edit Kandang')

@section('content')
<div class="card" style="max-width:540px;">
    <form method="POST" action="{{ route('admin.kandang.update', $kandang) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Nama Kandang</label>
            <input type="text" name="nama_kandang" value="{{ old('nama_kandang', $kandang->nama_kandang) }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Peruntukan Jenis Hewan</label>
            <select name="id_jenis" class="form-control" required>
                @foreach($jenisList as $j)
                    <option value="{{ $j->id_jenis }}" {{ $kandang->id_jenis == $j->id_jenis ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Kapasitas</label>
                <input type="number" name="kapasitas" value="{{ old('kapasitas', $kandang->kapasitas) }}" min="1" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    @foreach(['Tersedia', 'Penuh', 'Perbaikan'] as $st)
                        <option value="{{ $st }}" {{ $kandang->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.kandang.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
