@extends('layouts.dashboard')

@section('title', 'Edit Pengguna — PawCare')
@section('page_title', 'Edit Pengguna')

@section('content')
<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('admin.pengguna.update', $pengguna) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" class="form-control" required>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Jabatan</label>
                <select name="jabatan" class="form-control" required>
                    @foreach(['SuperAdmin','Koordinator','Perawat Hewan','Pengadopsi'] as $j)
                        <option value="{{ $j }}" {{ $pengguna->jabatan === $j ? 'selected' : '' }}>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Kontak</label>
                <input type="text" name="kontak" value="{{ old('kontak', $pengguna->kontak) }}" class="form-control" required>
            </div>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna', $pengguna->nama_pengguna) }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kata Sandi Baru (opsional)</label>
                <input type="password" name="kata_sandi" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                @foreach(['Aktif','Suspended','Resign'] as $s)
                    <option value="{{ $s }}" {{ $pengguna->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
