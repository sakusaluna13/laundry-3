<?php
$result = $_SESSION['game_result'] ?? null;
if (($result['game_type'] ?? '') === 'puzzle') unset($_SESSION['game_result']); else $result = null;
$size = (int)($_GET['size'] ?? ($_SESSION['laundry_puzzle']['size'] ?? 3));
if (!in_array($size, [3,4], true)) $size=3;
if (empty($_SESSION['laundry_puzzle']['initial']) || empty($_SESSION['laundry_puzzle']['token']) || (int)($_SESSION['laundry_puzzle']['size'] ?? 0) !== $size) {
    do {
        $initial = range(0, $size*$size-1);
        for ($i = count($initial)-1; $i > 0; $i--) { $j = random_int(0, $i); [$initial[$i], $initial[$j]] = [$initial[$j], $initial[$i]]; }
        $inv = 0;
        for ($i=0;$i<count($initial);$i++) for($j=$i+1;$j<count($initial);$j++) if($initial[$i] && $initial[$j] && $initial[$i]>$initial[$j]) $inv++;
        $blankRowFromBottom=$size-(int)floor(array_search(0,$initial,true)/$size);
        $solvable=$size%2===1 ? ($inv%2===0) : (($inv+$blankRowFromBottom)%2===1);
    } while (!$solvable || $initial === array_merge(range(1,$size*$size-1),[0]));
    $_SESSION['laundry_puzzle'] = ['initial'=>$initial, 'size'=>$size, 'token'=>bin2hex(random_bytes(24))];
}
$puzzle = $_SESSION['laundry_puzzle'];
$played = false;
if (!empty($_GET['phone'])) {
    $check=$pdo->prepare("SELECT id FROM customer_game_plays WHERE customer_phone=? AND game_type='puzzle' AND played_on=CURDATE() LIMIT 1");
    $check->execute([preg_replace('/[^0-9+]/','',(string)$_GET['phone'])]);
    $played=(bool)$check->fetchColumn();
}
?>
<div class="mb-4 text-center"><span class="eyebrow">LAUNDRY KITA REWARDS</span><h2 class="fw-bold">🧩 Puzzle Diskon</h2><p class="muted">Geser kotak satu per satu sampai gambar tersusun sempurna. Menangkan voucher diskon acak!</p></div>
<?php if($result): ?>
<div class="glass-panel p-4 p-md-5 text-center mb-4"><div style="font-size:3rem">🎉</div><span class="eyebrow">PUZZLE BERHASIL!</span><h3 class="fw-bold mt-2"><?=e($result['prize'])?></h3><p class="muted">Voucher diskon kamu sudah tersimpan. Tunjukkan kode ini kepada admin saat memesan.</p><div class="voucher-code mx-auto my-3" id="puzzleVoucher"><?=e($result['code'])?></div><button class="btn btn-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('puzzleVoucher').textContent).then(()=>alert('Kode voucher disalin.'))">Salin kode voucher</button><p class="small muted mt-3 mb-0">Terdaftar atas nomor HP <?=e($result['phone'])?>.</p></div>
<?php endif; ?>
<div class="row justify-content-center"><div class="col-lg-8"><section class="glass-panel p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><span class="eyebrow">PUZZLE GESER</span><h4 class="fw-bold mb-0">Susun gambar laundry</h4><div class="btn-group btn-group-sm mt-2"><a class="btn <?= $size===3?'btn-primary':'btn-glass' ?>" href="index.php?page=puzzle&size=3&new=1">3 × 3</a><a class="btn <?= $size===4?'btn-primary':'btn-glass' ?>" href="index.php?page=puzzle&size=4&new=1">4 × 4</a></div></div><div class="puzzle-stat"><span class="muted small">Langkah</span><strong id="puzzleMoves">0</strong></div><div class="puzzle-stat"><span class="muted small">Waktu</span><strong id="puzzleTimer">00:00</strong></div></div>
    <div class="puzzle-board" id="puzzleBoard" aria-label="Papan puzzle geser">
    <?php foreach($puzzle['initial'] as $position=>$tile): ?><button type="button" class="puzzle-tile <?=((int)$tile===0?'empty':'')?>" data-tile="<?=$tile?>" data-position="<?=$position?>" aria-label="<?=((int)$tile===0?'Kotak kosong':'Potongan '.$tile)?>"><?php if($tile!==0): ?><span class="tile-emoji"><?=['🧺','🫧','👕','🧴','🧦','🧼','👖','✨'][($tile-1)%8]?></span><small><?=($tile)?></small><?php endif; ?></button><?php endforeach; ?>
    </div>
    <p class="muted small text-center mt-3 mb-3">Ketuk kotak yang bersebelahan dengan ruang kosong untuk menggesernya.</p>
    <form method="post" id="puzzleClaimForm" class="mt-3">
        <input type="hidden" name="_token" value="<?=e(csrf())?>"><input type="hidden" name="action" value="customer_puzzle_claim"><input type="hidden" name="puzzle_token" value="<?=e($puzzle['token'])?>"><input type="hidden" name="size" value="<?=$size?>"><input type="hidden" name="board" id="puzzleBoardValue"><input type="hidden" name="move_history" id="puzzleMoveHistory">
        <label class="form-label">Nomor HP untuk voucher</label><input class="form-control mb-3" name="phone" id="puzzlePhone" type="tel" inputmode="tel" placeholder="Contoh: 081234567890" pattern="[+0-9 ]{8,18}" required>
        <button type="button" class="btn btn-primary w-100" id="puzzleClaim" disabled>🎁 Selesaikan puzzle untuk klaim voucher</button>
        <button type="button" class="btn btn-glass w-100 mt-2" id="puzzleReset">Acak ulang puzzle</button>
    </form>
    <div class="small muted text-center mt-3">1 kesempatan per nomor HP setiap hari. Hadiah dipilih secara acak oleh sistem setelah puzzle selesai.</div>
</section></div></div>
<script>
window.LK_PUZZLE_INITIAL = <?=json_encode(array_values($puzzle['initial']))?>;
window.LK_PUZZLE_SIZE = <?=$size?>;
window.LK_PUZZLE_URL = 'index.php?page=puzzle&size=<?=$size?>';
</script>
<script src="assets/js/puzzle.js"></script>
