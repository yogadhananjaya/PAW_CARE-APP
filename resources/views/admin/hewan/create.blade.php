@extends('layouts.dashboard')

@section('title', 'Tambah Hewan — PawCare')
@section('page_title', 'Tambah Data Hewan')

@section('content')
<div class="card" style="max-width:760px;">
    <form method="POST" action="{{ route('admin.hewan.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Nama Hewan</label>
                <input type="text" name="nama_hewan" value="{{ old('nama_hewan') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="Jantan">Jantan</option>
                    <option value="Betina">Betina</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Jenis Hewan</label>
                <select name="id_jenis" class="form-control" required>
                    @foreach($jenisList as $j)
                        <option value="{{ $j->id_jenis }}">{{ $j->nama_jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Ras Hewan</label>
                <select name="id_ras" class="form-control" required>
                    @foreach($rasList as $r)
                        <option value="{{ $r->id_ras }}">{{ $r->nama_ras }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Lahir (opsional, hitung umur otomatis)</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Estimasi Umur (bulan)</label>
                <input type="number" name="estimasi_umur" value="{{ old('estimasi_umur', 6) }}" min="0" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Status Adopsi</label>
                <select name="status_adopsi" class="form-control" required>
                    <option value="Tersedia">Tersedia</option>
                    <option value="Karantina">Karantina</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sumber Intake</label>
                <select name="sumber_intake" class="form-control" required>
                    <option value="Donasi">Donasi</option>
                    <option value="Breeding">Breeding</option>
                    <option value="Legacy">Legacy</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal Intake</label>
                <input type="date" name="tanggal_intake" value="{{ old('tanggal_intake', date('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Foto Hewan</label>
                <input type="file" name="foto" accept="image/*" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.hewan.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
