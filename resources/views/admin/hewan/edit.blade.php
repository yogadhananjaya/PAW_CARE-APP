@extends('layouts.dashboard')

@section('title', 'Edit Hewan — PawCare')
@section('page_title', 'Edit Data Hewan: ' . $hewan->nama_hewan)

@section('content')
<div class="card" style="max-width:760px;">
    <form method="POST" action="{{ route('admin.hewan.update', $hewan) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Nama Hewan</label>
                <input type="text" name="nama_hewan" value="{{ old('nama_hewan', $hewan->nama_hewan) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="Jantan" {{ $hewan->jenis_kelamin === 'Jantan' ? 'selected' : '' }}>Jantan</option>
                    <option value="Betina" {{ $hewan->jenis_kelamin === 'Betina' ? 'selected' : '' }}>Betina</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Hewan</label>
                <select name="id_jenis" class="form-control" required>
                    @foreach($jenisList as $j)
                        <option value="{{ $j->id_jenis }}" {{ $hewan->id_jenis == $j->id_jenis ? 'selected' : '' }}>{{ $j->nama_jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Ras Hewan</label>
                <select name="id_ras" class="form-control" required>
                    @foreach($rasList as $r)
                        <option value="{{ $r->id_ras }}" {{ $hewan->id_ras == $r->id_ras ? 'selected' : '' }}>{{ $r->nama_ras }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($hewan->tanggal_lahir)->format('Y-m-d')) }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Estimasi Umur (bulan)</label>
                <input type="number" name="estimasi_umur" value="{{ old('estimasi_umur', $hewan->estimasi_umur) }}" min="0" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Status Adopsi</label>
                <select name="status_adopsi" class="form-control" required>
                    @foreach(['Karantina','Tersedia','Dalam Proses','Diadopsi','Meninggal'] as $st)
                        <option value="{{ $st }}" {{ $hewan->status_adopsi === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sumber Intake</label>
                <select name="sumber_intake" class="form-control" required>
                    @foreach(['Donasi','Breeding','Legacy'] as $s)
                        <option value="{{ $s }}" {{ $hewan->sumber_intake === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Intake</label>
                <input type="date" name="tanggal_intake" value="{{ old('tanggal_intake', $hewan->tanggal_intake->format('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Ganti Foto Hewan</label>
                <input type="file" name="foto" accept="image/*" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $hewan->deskripsi) }}</textarea>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.hewan.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
