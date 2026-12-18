<button type="button" class="pawbot-fab" id="pawbotToggle">Tanya PawBot</button>

<div class="pawbot-panel" id="pawbotPanel">
    <div class="pawbot-header">
        <div>
            <strong style="font-size:14px;">PawBot Asisten Adopsi</strong>
            <div style="font-size:11px; opacity:0.9;">Rekomendasi hewan tersedia</div>
        </div>
        <button type="button" id="pawbotClose" style="background:none; border:none; color:#fff; font-size:18px; cursor:pointer;">&times;</button>
    </div>
    <div class="pawbot-messages" id="pawbotMessages">
        <div class="pawbot-msg bot">Halo! Saya PawBot. Tanyakan jenis, ras, atau karakter hewan yang Anda cari, misalnya "kucing betina tenang" atau "anjing aktif".</div>
    </div>
    <form id="pawbotForm" style="display:flex; gap:8px; padding:10px; background:#fff; border-top:1px solid var(--border);">
        <input type="text" id="pawbotInput" class="form-control" placeholder="Tulis pertanyaan..." required>
        <button type="submit" class="btn btn-primary btn-sm">Kirim</button>
    </form>
</div>

@push('scripts')
<script>
(function () {
    const toggle = document.getElementById('pawbotToggle');
    const closeBtn = document.getElementById('pawbotClose');
    const panel = document.getElementById('pawbotPanel');
    const form = document.getElementById('pawbotForm');
    const input = document.getElementById('pawbotInput');
    const box = document.getElementById('pawbotMessages');

    if (!toggle || !panel || !form) return;

    toggle.addEventListener('click', () => panel.classList.toggle('open'));
    closeBtn.addEventListener('click', () => panel.classList.remove('open'));

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const message = input.value.trim();
        if (!message) return;

        const userMsg = document.createElement('div');
        userMsg.className = 'pawbot-msg user';
        userMsg.textContent = message;
        box.appendChild(userMsg);
        input.value = '';
        box.scrollTop = box.scrollHeight;

        try {
            const res = await fetch('{{ route('pawbot.chat') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ message })
            });
            const data = await res.json();
            const botMsg = document.createElement('div');
            botMsg.className = 'pawbot-msg bot';
            botMsg.textContent = data.reply || 'Maaf, terjadi kendala saat memproses permintaan.';
            box.appendChild(botMsg);
        } catch (err) {
            const botMsg = document.createElement('div');
            botMsg.className = 'pawbot-msg bot';
            botMsg.textContent = 'Tidak dapat terhubung ke PawBot saat ini.';
            box.appendChild(botMsg);
        }
        box.scrollTop = box.scrollHeight;
    });
})();
</script>
@endpush
