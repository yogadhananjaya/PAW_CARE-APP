@extends('layouts.dashboard')

@section('title', 'Tambah Vaksin — PawCare')
@section('page_title', 'Tambah Vaksin')

@section('content')
<div class="card" style="max-width:540px;">
    <form method="POST" action="{{ route('admin.vaksin.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Vaksin</label>
            <input type="text" name="nama_vaksin" value="{{ old('nama_vaksin') }}" class="form-control" required>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Jenis Hewan</label>
                <select name="id_jenis" class="form-control" required>
                    @foreach($jenisList as $j)
                        <option value="{{ $j->id_jenis }}">{{ $j->nama_jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', 10) }}" min="0" class="form-control" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="Tersedia">Tersedia</option>
                <option value="Habis">Habis</option>
                <option value="Discontinue">Discontinue</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="2" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.vaksin.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
