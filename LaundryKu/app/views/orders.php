<?php
$orders = $pdo->query("SELECT o.*, s.name AS service_name FROM orders o JOIN services s ON s.id=o.service_id ORDER BY o.id DESC")->fetchAll();
$statuses = ['menunggu','diproses','dicuci','dikeringkan','disetrika','siap_diambil','selesai','dibatalkan'];
?>
<div class="mb-4"><span class="eyebrow">OPERATIONS</span><h2 class="fw-bold">Manajemen pesanan</h2><p class="muted">Atur berat aktual, status proses, dan pembayaran.</p></div>
<div class="glass-panel p-3"><div class="table-responsive"><table class="table table-glass align-middle"><thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Berat</th><th>Tagihan</th><th>Status / aksi</th><th>Pembayaran</th></tr></thead><tbody>
<?php if($orders): foreach($orders as $o): ?>
<tr>
<td><b><?=e($o['order_code'])?></b><small class="d-block muted"><?=e($o['service_name'])?></small><a class="small" target="_blank" href="index.php?page=invoice&id=<?=(int)$o['id']?>">Invoice</a></td>
<td><?=e($o['customer_name'])?><small class="d-block muted"><?=e($o['phone'])?></small></td>
<td><?=e($o['actual_weight']??'—')?> kg</td><td><?=money($o['total'])?></td>
<td><form method="post" class="d-flex flex-wrap gap-1"><input type="hidden" name="_token" value="<?=e(csrf())?>"><input type="hidden" name="action" value="order_update"><input type="hidden" name="id" value="<?=(int)$o['id']?>"><input class="form-control form-control-sm weight-input" type="number" step=".1" min=".1" name="actual_weight" value="<?=e($o['actual_weight']??'')?>" placeholder="kg"><select class="form-select form-select-sm status-select" name="status"><?php foreach($statuses as $st): ?><option value="<?=e($st)?>" <?=$o['status']===$st?'selected':''?>><?=e(status_label($st))?></option><?php endforeach; ?></select><button class="btn btn-sm btn-primary">Simpan</button></form></td>
<td><span class="badge <?=$o['payment_status']==='lunas'?'bg-success':($o['payment_status']==='sebagian'?'bg-info text-dark':'bg-warning text-dark')?>"><?=e(ucwords(str_replace('_',' ',$o['payment_status'])))?></span><a class="d-block small mt-1" href="index.php?page=payments">Kelola pembayaran</a></td>
</tr>
<?php endforeach; else: ?><tr><td colspan="6" class="text-center py-4 muted">Belum ada pesanan.</td></tr><?php endif; ?>
</tbody></table></div></div>
