@extends('layouts.dashboard')

@section('title', 'Tambah Jenis Hewan — PawCare')
@section('page_title', 'Tambah Jenis Hewan')

@section('content')
<div class="card" style="max-width:520px;">
    <form method="POST" action="{{ route('admin.jenis.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Jenis Hewan</label>
            <input type="text" name="nama_jenis" value="{{ old('nama_jenis') }}" class="form-control" required>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.jenis.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
