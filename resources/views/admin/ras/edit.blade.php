@extends('layouts.dashboard')

@section('title', 'Edit Ras — PawCare')
@section('page_title', 'Edit Ras Hewan')

@section('content')
<div class="card" style="max-width:520px;">
    <form method="POST" action="{{ route('admin.ras.update', $item) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Jenis Hewan</label>
            <select name="id_jenis" class="form-control" required>
                @foreach($jenisList as $j)
                    <option value="{{ $j->id_jenis }}" {{ $item->id_jenis == $j->id_jenis ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Nama Ras</label>
            <input type="text" name="nama_ras" value="{{ old('nama_ras', $item->nama_ras) }}" class="form-control" required>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.ras.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
