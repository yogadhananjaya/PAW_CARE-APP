@extends('layouts.public')

@section('title', 'Tanda Tangan Kontrak Adopsi — PawCare')

@section('content')
<section class="section" style="padding-top: 28px;">
    <div class="container" style="max-width: 720px;">
        <div class="card">
            <h1 class="page-title" style="font-size:22px; margin-bottom:6px;">Tanda Tangan Kontrak Adopsi Digital</h1>
            <p class="text-muted" style="margin-bottom: 18px;">Kode Transaksi: <strong>{{ $transaksi->kode_transaksi_adopsi }}</strong> &middot; Hewan: <strong>{{ $transaksi->hewan->nama_hewan ?? '-' }}</strong></p>

            <div class="card-subtle" style="margin-bottom: 18px; font-size:13px;">
                Dengan menandatangani dokumen ini, pengadopsi (<strong>{{ $transaksi->pengadopsi->nama_lengkap ?? '-' }}</strong>) menyatakan siap bertanggung jawab penuh atas kesejahteraan hewan yang diadopsi sesuai ketentuan PawCare Shelter.
            </div>

            <form method="POST" action="{{ route('adopter.tanda-tangan.submit', $transaksi) }}" id="sigForm">
                @csrf
                <input type="hidden" name="ttd_adopter" id="sigInput">

                <div class="form-group">
                    <label class="form-label">Area Tanda Tangan Pengadopsi</label>
                    <canvas id="sigCanvas" width="640" height="200" style="width:100%; height:200px; border:1px solid var(--border); border-radius:var(--radius-sm); background:#fff; cursor:crosshair;"></canvas>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="button" id="clearSig" class="btn btn-outline">Hapus Coretan</button>
                    <button type="submit" class="btn btn-primary">Simpan Tanda Tangan</button>
                </div>
            </form>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function () {
    const canvas = document.getElementById('sigCanvas');
    const ctx = canvas.getContext('2d');
    const input = document.getElementById('sigInput');
    const form = document.getElementById('sigForm');
    let drawing = false;
    let hasDrawn = false;

    ctx.lineWidth = 2.5;
    ctx.lineCap = 'round';
    ctx.strokeStyle = '#1F2421';

    function pos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return {
            x: (clientX - rect.left) * (canvas.width / rect.width),
            y: (clientY - rect.top) * (canvas.height / rect.height)
        };
    }

    canvas.addEventListener('mousedown', e => { drawing = true; hasDrawn = true; const p = pos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); });
    canvas.addEventListener('mousemove', e => { if (!drawing) return; const p = pos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); });
    window.addEventListener('mouseup', () => drawing = false);

    canvas.addEventListener('touchstart', e => { e.preventDefault(); drawing = true; hasDrawn = true; const p = pos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); });
    canvas.addEventListener('touchmove', e => { e.preventDefault(); if (!drawing) return; const p = pos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); });
    window.addEventListener('touchend', () => drawing = false);

    document.getElementById('clearSig').addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasDrawn = false;
    });

    form.addEventListener('submit', e => {
        if (!hasDrawn) {
            e.preventDefault();
            alert('Silakan bubuhkan tanda tangan terlebih dahulu.');
            return;
        }
        input.value = canvas.toDataURL('image/png');
    });
})();
</script>
@endpush
@endsection
