@extends('layouts.public')

@section('title', 'Daftar Pengadopsi — PawCare')

@section('content')
<section class="section" style="padding-top: 36px;">
    <div class="container" style="max-width: 540px;">
        <div class="card">
            <h1 class="page-title" style="font-size:22px; margin-bottom:6px;">Daftar Akun Pengadopsi</h1>
            <p class="text-muted" style="margin-bottom: 20px;">Lengkapi data diri Anda untuk memulai proses adopsi.</p>

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control" required>
                </div>
                <div class="grid-2" style="gap:12px;">
                    <div class="form-group">
                        <label class="form-label">Username (4-20 karakter)</label>
                        <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat') }}</textarea>
                </div>
                <div class="grid-2" style="gap:12px;">
                    <div class="form-group">
                        <label class="form-label">Kata Sandi (min. 8 karakter)</label>
                        <input type="password" name="kata_sandi" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Kata Sandi</label>
                        <input type="password" name="kata_sandi_confirmation" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Buat Akun</button>
            </form>
        </div>
    </div>
</section>
@endsection
