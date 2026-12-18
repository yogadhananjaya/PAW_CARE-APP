@extends('layouts.public')

@section('title', 'Masuk — PawCare')

@section('content')
<section class="section" style="padding-top: 36px;">
    <div class="container" style="max-width: 460px;">
        <div class="card">
            <h1 class="page-title" style="font-size:22px; margin-bottom:6px;">Masuk ke PawCare</h1>
            <p class="text-muted" style="margin-bottom: 20px;">Gunakan akun pengadopsi atau staf shelter Anda.</p>

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" name="nama_pengguna" value="{{ old('nama_pengguna') }}" class="form-control" required autofocus>
                </div>
                <div class="form-group">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" name="kata_sandi" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>
            </form>

            <div class="card-subtle" style="margin-top: 18px; font-size:12px;">
                <strong>Akun Demo:</strong><br>
                SuperAdmin: <code>pawcare</code> / <code>kelompok5</code><br>
                Koordinator: <code>koordinator</code> / <code>password123</code><br>
                Perawat: <code>perawat</code> / <code>password123</code><br>
                Pengadopsi: <code>adopter</code> / <code>password123</code>
            </div>

            <p class="text-muted" style="margin-top:16px; text-align:center;">
                Belum punya akun pengadopsi? <a href="{{ route('register') }}" style="color:var(--accent-primary); font-weight:600;">Daftar di sini</a>
            </p>
        </div>
    </div>
</section>
@endsection
