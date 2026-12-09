<?php
require_admin();
$plays = $pdo->query("SELECT p.*,v.code AS voucher_code,v.status AS voucher_status,v.discount_type,v.discount_value FROM customer_game_plays p LEFT JOIN game_vouchers v ON v.game_play_id=p.id ORDER BY p.id DESC LIMIT 100")->fetchAll();
$prizes = $pdo->query('SELECT * FROM game_prizes ORDER BY game_type,id')->fetchAll();
$summary = $pdo->query("SELECT COUNT(*) total, SUM(game_type='spin') spins, SUM(game_type='scratch') scratches, SUM(game_type='puzzle') puzzles FROM customer_game_plays")->fetch();
?>
<div class="mb-4"><span class="eyebrow">ENGAGEMENT MANAGEMENT</span><h2 class="fw-bold">Permainan & hadiah</h2><p class="muted">Kelola hadiah voucher dan pantau aktivitas permainan pelanggan.</p></div>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="glass-panel p-3"><span class="muted">Total permainan</span><h3 class="fw-bold mb-0"><?=number_format((int)$summary['total'])?></h3></div></div>
    <div class="col-md-4"><div class="glass-panel p-3"><span class="muted">Spin Wheel</span><h3 class="fw-bold mb-0"><?=number_format((int)$summary['spins'])?></h3></div></div>
    <div class="col-md-4"><div class="glass-panel p-3"><span class="muted">Scratch Card</span><h3 class="fw-bold mb-0"><?=number_format((int)$summary['scratches'])?></h3></div></div><div class="col-md-4"><div class="glass-panel p-3"><span class="muted">Puzzle Geser</span><h3 class="fw-bold mb-0"><?=number_format((int)$summary['puzzles'])?></h3></div></div>
</div>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="glass-panel p-4 mb-4">
            <h5 class="fw-bold">Tambah hadiah voucher</h5>
            <form method="post">
                <input type="hidden" name="_token" value="<?=e(csrf())?>"><input type="hidden" name="action" value="game_prize_save">
                <label class="form-label">Permainan</label><select class="form-select mb-3" name="game_type"><option value="spin">Spin Wheel</option><option value="scratch">Scratch Card</option><option value="puzzle">Puzzle Geser</option></select>
                <label class="form-label">Nama hadiah</label><input class="form-control mb-3" name="title" placeholder="Voucher diskon 10%" required maxlength="100">
                <label class="form-label">Jenis diskon</label><select class="form-select mb-3" name="discount_type"><option value="percent">Persentase (%)</option><option value="fixed">Nominal (Rp)</option></select>
                <label class="form-label">Nilai diskon</label><input class="form-control mb-3" name="discount_value" type="number" min="1" step="1" required>
                <label class="form-label">Bobot peluang</label><input class="form-control mb-3" name="weight" type="number" min="1" max="10000" value="10" required>
                <button class="btn btn-primary w-100">Simpan hadiah</button>
            </form>
        </div>
        <div class="glass-panel p-4">
            <h5 class="fw-bold">Daftar hadiah aktif</h5>
            <?php foreach($prizes as $prize): ?>
            <div class="service-row align-items-start">
                <div><b><?=e($prize['title'])?></b><small class="d-block muted"><?=e($prize['game_type']==='spin'?'Spin Wheel':($prize['game_type']==='scratch'?'Scratch Card':'Puzzle Geser'))?> · <?=e($prize['discount_type']==='percent'?$prize['discount_value'].'%':money($prize['discount_value']))?> · Bobot <?= (int)$prize['weight']?></small></div>
                <form method="post"><input type="hidden" name="_token" value="<?=e(csrf())?>"><input type="hidden" name="action" value="game_prize_toggle"><input type="hidden" name="id" value="<?=(int)$prize['id']?>"><button class="btn btn-sm <?=$prize['active']?'btn-outline-light':'btn-secondary'?>"><?=$prize['active']?'Nonaktifkan':'Aktifkan'?></button></form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="glass-panel p-4">
            <h5 class="fw-bold mb-3">Riwayat permainan pelanggan</h5>
            <div class="table-responsive"><table class="table table-glass align-middle"><thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Permainan / hadiah</th><th>Voucher</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            <?php if($plays): foreach($plays as $play): ?>
            <tr>
                <td class="small"><?=e(date('d/m/Y H:i',strtotime($play['created_at'])))?></td>
                <td><?=e($play['customer_phone'])?></td>
                <td><b><?=e($play['game_type']==='spin'?'Spin Wheel':($play['game_type']==='scratch'?'Scratch Card':'Puzzle Geser'))?></b><small class="d-block muted"><?=e($play['prize_title'])?></small></td>
                <td><code><?=e($play['voucher_code']??'-')?></code></td>
                <td><span class="badge <?=$play['voucher_status']==='ditukar'?'bg-secondary':'bg-success'?>"><?=e(ucfirst($play['voucher_status']??'tidak ada'))?></span></td>
                <td><?php if(($play['voucher_status']??'')==='aktif'): ?><form method="post" onsubmit="return confirm('Tandai voucher ini sudah ditukar?')"><input type="hidden" name="_token" value="<?=e(csrf())?>"><input type="hidden" name="action" value="game_voucher_redeem"><input type="hidden" name="id" value="<?=(int)$play['id']?>"><button class="btn btn-sm btn-outline-light">Tukar</button></form><?php else: ?><span class="muted small">—</span><?php endif; ?></td>
            </tr>
            <?php endforeach; else: ?><tr><td colspan="6" class="text-center muted py-4">Belum ada pelanggan yang bermain.</td></tr><?php endif; ?>
            </tbody></table></div>
        </div>
    </div>
</div>
