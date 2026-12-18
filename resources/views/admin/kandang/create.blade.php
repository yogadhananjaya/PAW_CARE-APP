@extends('layouts.dashboard')

@section('title', 'Tambah Kandang — PawCare')
@section('page_title', 'Tambah Kandang')

@section('content')
<div class="card" style="max-width:540px;">
    <form method="POST" action="{{ route('admin.kandang.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Kandang</label>
            <input type="text" name="nama_kandang" value="{{ old('nama_kandang') }}" class="form-control" required>
        </div>
        <div class="form-group">
            <label class="form-label">Peruntukan Jenis Hewan</label>
            <select name="id_jenis" class="form-control" required>
                @foreach($jenisList as $j)
                    <option value="{{ $j->id_jenis }}">{{ $j->nama_jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Kapasitas</label>
                <input type="number" name="kapasitas" value="{{ old('kapasitas', 3) }}" min="1" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Status</label>
                <select name="status" class="form-control" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Penuh">Penuh</option>
                    <option value="Perbaikan">Perbaikan</option>
                </select>
            </div>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.kandang.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
