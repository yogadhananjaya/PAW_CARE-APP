@extends('layouts.dashboard')

@section('title', 'Tambah Pengguna — PawCare')
@section('page_title', 'Tambah Pengguna')

@section('content')
<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('admin.pengguna.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control" required>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Jabatan</label>
                <select name="jabatan" class="form-control" required>
                    <option value="SuperAdmin">SuperAdmin</option>
                    <option value="Koordinator">Koordinator</option>
                    <option value="Perawat Hewan">Perawat Hewan</option>
                    <option value="Pengadopsi">Pengadopsi</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Kontak</label>
                <input type="text" name="kontak" value="{{ old('kontak') }}" class="form-control" required>
            </div>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kata Sandi</label>
                <input type="password" name="kata_sandi" class="form-control" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="Aktif">Aktif</option>
                <option value="Suspended">Suspended</option>
                <option value="Resign">Resign</option>
            </select>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
