@extends('layouts.dashboard')

@section('title', 'Catat Riwayat Kesehatan — PawCare')
@section('page_title', 'Catat Pemeriksaan / Vaksinasi')

@section('content')
<div class="card" style="max-width:600px;">
    <form method="POST" action="{{ route('admin.riwayat-kesehatan.store') }}">
        @csrf
        <div class="form-group">
            <label class="form-label">Pilih Hewan</label>
            <select name="id_hewan" class="form-control" required>
                @foreach($hewanList as $h)
                    <option value="{{ $h->id_hewan }}">{{ $h->nama_hewan }} ({{ $h->kode_hewan }} - {{ $h->status_adopsi }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid-2" style="gap:12px;">
            <div class="form-group">
                <label class="form-label">Jenis Tindakan</label>
                <select name="tipe" id="tipeSelect" class="form-control" required>
                    <option value="Perawatan">Perawatan</option>
                    <option value="Vaksinasi">Vaksinasi</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" class="form-control" required>
            </div>
        </div>
        <div class="form-group" id="vaksinGroup" style="display:none;">
            <label class="form-label">Pilih Vaksin (Stok Tersedia)</label>
            <select name="id_vaksin" class="form-control">
                <option value="">-- Pilih Vaksin --</option>
                @foreach($vaksinList as $v)
                    <option value="{{ $v->id_vaksin }}">{{ $v->nama_vaksin }} (Stok: {{ $v->stok }})</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Catatan Pemeriksaan</label>
            <textarea name="deskripsi" rows="3" class="form-control" required>{{ old('deskripsi') }}</textarea>
        </div>
        <div style="display:flex; gap:10px;">
            <button type="submit" class="btn btn-primary">Simpan Rekam Medis</button>
            <a href="{{ route('admin.riwayat-kesehatan.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
const tipeSelect = document.getElementById('tipeSelect');
const vaksinGroup = document.getElementById('vaksinGroup');
function toggleVaksin() {
    vaksinGroup.style.display = tipeSelect.value === 'Vaksinasi' ? 'block' : 'none';
}
tipeSelect.addEventListener('change', toggleVaksin);
toggleVaksin();
</script>
@endpush
@endsection
