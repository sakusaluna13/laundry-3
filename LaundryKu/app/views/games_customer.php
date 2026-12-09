<?php
$result = $_SESSION['game_result'] ?? null;
unset($_SESSION['game_result']);
$phoneValue = trim((string)($_POST['phone'] ?? ''));
?>
<div class="mb-4 text-center">
    <span class="eyebrow">LAUNDRY KITA REWARDS</span>
    <h2 class="fw-bold">Permainan & hadiah</h2>
    <p class="muted">Mainkan permainan, dapatkan voucher diskon untuk laundry berikutnya.</p>
</div>
<?php if ($result): ?>
<div class="glass-panel p-4 p-md-5 text-center mb-4">
    <div style="font-size:3rem">🎉</div>
    <span class="eyebrow">SELAMAT, KAMU MENANG!</span>
    <h3 class="fw-bold mt-2"><?=e($result['prize'])?></h3>
    <p class="muted mb-2">Simpan kode voucher berikut dan tunjukkan kepada admin saat memesan.</p>
    <div class="voucher-code mx-auto my-3" id="wonVoucher"><?=e($result['code'])?></div>
    <button class="btn btn-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('wonVoucher').textContent).then(()=>alert('Kode voucher disalin.'))">Salin kode voucher</button>
    <p class="small muted mt-3 mb-0">Voucher tercatat atas nomor HP <?=e($result['phone'])?>. Penukaran diverifikasi oleh admin.</p>
</div>
<?php endif; ?>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="glass-panel p-4 text-center h-100">
            <div class="game-wheel" id="customerWheel" aria-label="Roda hadiah">🎡</div>
            <h4 class="fw-bold">Spin Wheel</h4>
            <p class="muted">Putar roda untuk mendapatkan voucher diskon.</p>
            <form method="post" class="game-play-form" data-game="spin" data-animation="spin">
                <input type="hidden" name="_token" value="<?=e(csrf())?>">
                <input type="hidden" name="action" value="customer_game_play">
                <input type="hidden" name="game_type" value="spin">
                <label class="form-label d-block text-start">Nomor HP</label>
                <input class="form-control mb-3" name="phone" type="tel" inputmode="tel" placeholder="Contoh: 081234567890" pattern="[+0-9 ]{8,18}" required>
                <button class="btn btn-primary w-100 game-submit" type="submit">🎡 Putar sekarang</button>
                <small class="muted d-block mt-2">1 kesempatan per nomor HP setiap hari.</small>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass-panel p-4 text-center h-100">
            <div class="scratch-stage mx-auto my-3" id="scratchStage">
                <div class="scratch-prize">🎁<br><span>Gosok untuk membuka</span></div>
                <canvas id="scratchCanvas" width="520" height="260" aria-label="Gosok kartu untuk membuka hadiah"></canvas>
            </div>
            <h4 class="fw-bold">Scratch Card</h4>
            <p class="muted">Gosok kartu virtual untuk membuka hadiah.</p>
            <form method="post" class="game-play-form" data-game="scratch" data-animation="scratch">
                <input type="hidden" name="_token" value="<?=e(csrf())?>">
                <input type="hidden" name="action" value="customer_game_play">
                <input type="hidden" name="game_type" value="scratch">
                <label class="form-label d-block text-start">Nomor HP</label>
                <input class="form-control mb-3" name="phone" type="tel" inputmode="tel" placeholder="Contoh: 081234567890" pattern="[+0-9 ]{8,18}" required>
                <button class="btn btn-glass w-100 game-submit" type="submit">✨ Buka kartu hadiah</button>
                <small class="muted d-block mt-2">1 kesempatan per nomor HP setiap hari.</small>
            </form>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="glass-panel p-4 text-center h-100">
            <div class="game-wheel" aria-hidden="true">🧩</div>
            <h4 class="fw-bold">Puzzle Geser</h4>
            <p class="muted">Susun gambar laundry dengan menggeser kotak. Selesaikan untuk mendapatkan voucher acak.</p>
            <a class="btn btn-primary w-100" href="index.php?page=puzzle">🧩 Main Puzzle Diskon</a>
            <small class="muted d-block mt-2">1 kesempatan per nomor HP setiap hari.</small>
        </div>
    </div>
</div>
<div class="glass-panel p-3 mt-4 text-center">
    <strong>Informasi voucher</strong>
    <p class="muted mb-0 small">Setiap permainan memiliki kesempatan harian masing-masing. Hadiah dipilih dan disimpan oleh server. Voucher hanya dapat digunakan setelah diverifikasi admin.</p>
</div>
