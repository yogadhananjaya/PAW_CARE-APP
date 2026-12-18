@extends('layouts.dashboard')

@section('title', 'Catat Donasi — PawCare')
@section('page_title', 'Catat Transaksi Donasi')

@section('content')
<div class="card" style="max-width:560px;">
    <form method="POST" action="{{ route('admin.donasi.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Nama Donatur / Keperluan</label>
            <input type="text" name="nama_donatur" value="{{ old('nama_donatur') }}" class="form-control" required>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-control" required>
                    <option value="Pemasukan">Pemasukan</option>
                    <option value="Pengeluaran">Pengeluaran</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Nominal (Rp)</label>
                <input type="number" name="nominal" value="{{ old('nominal') }}" min="1000" class="form-control" required>
            </div>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="form-control" required>
                    <option value="QRIS">QRIS</option>
                    <option value="Transfer Bank">Transfer Bank</option>
                    <option value="Tunai">Tunai</option>
                    <option value="E-Wallet">E-Wallet</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="form-control" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Status Konfirmasi</label>
            <select name="status_konfirmasi" class="form-control" required>
                <option value="Dikonfirmasi">Dikonfirmasi</option>
                <option value="Menunggu">Menunggu</option>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" rows="2" class="form-control">{{ old('keterangan') }}</textarea>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('admin.donasi.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
