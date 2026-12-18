@extends('layouts.public')

@section('title', 'Verifikasi KTP — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container" style="max-width: 680px;">
        <div class="card">
            <h1 class="page-title" style="font-size:22px; margin-bottom:6px;">Verifikasi Identitas Calon Pengadopsi</h1>
            <p class="text-muted" style="margin-bottom: 20px;">Unggah foto KTP dan lengkapi data sesuai identitas resmi untuk mengaktifkan fitur adopsi.</p>

            <form method="POST" action="{{ route('adopter.verifikasi.submit') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Lengkap (sesuai KTP)</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $adopter->nama_lengkap ?? '') }}" class="form-control" required>
                </div>
                <div class="grid-2" style="gap:12px;">
                    <div class="form-group">
                        <label class="form-label">NIK (16 digit angka)</label>
                        <input type="text" name="nik" value="{{ old('nik', $adopter->nik ?? '') }}" maxlength="16" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">No. HP / WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $adopter->no_hp ?? '') }}" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $adopter->email ?? '') }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Domisili</label>
                    <textarea name="alamat" rows="3" class="form-control" required>{{ old('alamat', $adopter->alamat ?? '') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Unggah Foto KTP (JPG/PNG, maks. 2MB)</label>
                    <input type="file" name="ktp_file" accept="image/*" class="form-control" {{ empty($adopter?->url_ktp) ? 'required' : '' }}>
                    @if(!empty($adopter?->url_ktp))
                        <div class="text-muted" style="margin-top:6px;">KTP sudah diunggah sebelumnya. Unggah ulang jika ingin mengganti.</div>
                    @endif
                </div>
                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn btn-primary">Kirim Verifikasi</button>
                    <a href="{{ route('dashboard.pengadopsi') }}" class="btn btn-outline">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
