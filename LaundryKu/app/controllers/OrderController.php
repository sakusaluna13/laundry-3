<?php
if (isset($_POST['create_order'])) {
    $name = trim($_POST['customer_name'] ?? '');
    $phone = preg_replace('/[^0-9+]/', '', $_POST['phone'] ?? '');
    $service = (int)($_POST['service_id'] ?? 0);
    $weight = (float)($_POST['estimated_weight'] ?? 0);
    $voucherCode = strtoupper(trim($_POST['voucher_code'] ?? ''));
    $q = $pdo->prepare('SELECT * FROM services WHERE id=? AND active=1');
    $q->execute([$service]);
    $sv = $q->fetch();

    if (!$name || !preg_match('/^\+?[0-9]{8,15}$/', $phone) || !$sv || $weight <= 0) {
        $error = 'Lengkapi data pemesanan dengan benar. Pastikan nomor HP terdiri dari 8–15 angka.';
    } else {
        $code = 'LK' . date('ymd') . strtoupper(bin2hex(random_bytes(2)));
        $subtotal = round($weight * (float)$sv['price_per_kg'], 2);
        $discount = 0;
        try {
            $pdo->beginTransaction();
            $voucher = null;
            if ($voucherCode !== '') {
                $vq = $pdo->prepare("SELECT * FROM game_vouchers WHERE code=? AND customer_phone=? AND status='aktif' FOR UPDATE");
                $vq->execute([$voucherCode, $phone]);
                $voucher = $vq->fetch();
                if (!$voucher) throw new RuntimeException('Voucher tidak valid, sudah digunakan, atau nomor HP tidak sesuai.');
                $discount = $voucher['discount_type'] === 'percent'
                    ? round($subtotal * min(100, (float)$voucher['discount_value']) / 100, 2)
                    : min($subtotal, (float)$voucher['discount_value']);
            }
            $total = max(0, $subtotal - $discount);
            $ins = $pdo->prepare("INSERT INTO orders(order_code,customer_name,phone,address,service_id,estimated_weight,actual_weight,price_per_kg,subtotal,total,status,payment_status,created_at) VALUES(?,?,?,?,?,?,NULL,?,?,?,'menunggu','belum_bayar',NOW())");
            $ins->execute([$code, $name, $phone, trim($_POST['address'] ?? ''), $service, $weight, $sv['price_per_kg'], $subtotal, $total]);
            $orderId = (int)$pdo->lastInsertId();
            if ($voucher) {
                $pdo->prepare('INSERT INTO game_voucher_redemptions(game_voucher_id,order_id,discount_amount,redeemed_at) VALUES(?,?,?,NOW())')->execute([$voucher['id'], $orderId, $discount]);
                $pdo->prepare("UPDATE game_vouchers SET status='ditukar',redeemed_at=NOW() WHERE id=? AND status='aktif'")->execute([$voucher['id']]);
            }
            $pdo->commit();
            $message = "Pesanan berhasil dibuat. Kode tracking: $code";
            if ($discount > 0) $message .= ' Voucher ' . $voucherCode . ' digunakan dengan potongan ' . money($discount) . '.';
            flash('success', $message);
            redirect('index.php?page=track&code=' . urlencode($code));
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = $e instanceof RuntimeException ? $e->getMessage() : 'Pesanan gagal disimpan. Silakan coba kembali.';
        }
    }
}
