@extends('layouts.public')

@section('title', 'Petunjuk Adopsi — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container" style="max-width: 820px;">
        <h1 class="page-title" style="margin-bottom: 8px;">Prosedur &amp; Petunjuk Adopsi</h1>
        <p class="text-muted" style="margin-bottom: 24px;">Langkah resmi pengajuan adopsi hewan di PawCare Shelter.</p>

        <div class="grid-2">
            <div class="card">
                <strong>1. Registrasi &amp; Verifikasi KTP</strong>
                <p class="text-muted" style="margin-top:6px;">Buat akun pengadopsi lalu unggah KTP beserta NIK 16 digit untuk diverifikasi oleh Super Admin.</p>
            </div>
            <div class="card">
                <strong>2. Pilih Hewan Tersedia</strong>
                <p class="text-muted" style="margin-top:6px;">Hewan berstatus Karantina belum dapat diadopsi. Pilih hewan berstatus Tersedia di Katalog.</p>
            </div>
            <div class="card">
                <strong>3. Jadwal Kunjungan &amp; Kontrak Digital</strong>
                <p class="text-muted" style="margin-top:6px;">Tentukan jadwal kunjungan shelter atau antar-jemput, lalu tandatangani kontrak adopsi secara digital.</p>
            </div>
            <div class="card">
                <strong>4. Pembayaran Administrasi &amp; Cooldown</strong>
                <p class="text-muted" style="margin-top:6px;">Selesaikan pembayaran administrasi melalui QRIS. Kebijakan shelter membatasi 1 adopsi per bulan per pengadopsi.</p>
            </div>
        </div>
    </div>
</section>
@endsection
