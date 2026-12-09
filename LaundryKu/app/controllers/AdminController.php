<?php
require_admin();
$action=$_POST['action']??'';

if($action==='game_prize_save'){
 $gameType=$_POST['game_type']??'';$title=trim($_POST['title']??'');$discountType=$_POST['discount_type']??'';$value=(float)($_POST['discount_value']??0);$weight=(int)($_POST['weight']??0);
 if(in_array($gameType,['spin','scratch','puzzle'],true)&&in_array($discountType,['fixed','percent'],true)&&$title!==''&&$value>0&&$weight>0&&$weight<=10000&&($discountType!=='percent'||$value<=100)){
  $pdo->prepare('INSERT INTO game_prizes(game_type,title,discount_type,discount_value,weight,active,created_at) VALUES(?,?,?,?,?,1,NOW())')->execute([$gameType,$title,$discountType,$value,$weight]);
  flash('success','Hadiah permainan berhasil ditambahkan.');
 }else{flash('error','Data hadiah tidak valid. Persentase diskon maksimal 100%.');}
 redirect('index.php?page=games');
}
if($action==='game_prize_toggle'){
 $pdo->prepare('UPDATE game_prizes SET active=IF(active=1,0,1) WHERE id=?')->execute([(int)($_POST['id']??0)]);
 flash('success','Status hadiah diperbarui.');redirect('index.php?page=games');
}
if($action==='game_voucher_redeem'){
 $playId=(int)($_POST['id']??0);
 $q=$pdo->prepare("UPDATE game_vouchers SET status='ditukar',redeemed_at=NOW(),redeemed_by=? WHERE game_play_id=? AND status='aktif'");
 $q->execute([$_SESSION['admin']['id']??null,$playId]);
 flash($q->rowCount()?'success':'error',$q->rowCount()?'Voucher berhasil ditandai sudah ditukar.':'Voucher tidak ditemukan atau sudah ditukar.');
 redirect('index.php?page=games');
}

if($action==='service_save'){
 $id=(int)($_POST['id']??0);$name=trim($_POST['name']??'');$price=(float)($_POST['price_per_kg']??0);$desc=trim($_POST['description']??'');
 if($name && $price>0){if($id)$pdo->prepare('UPDATE services SET name=?,price_per_kg=?,description=?,active=? WHERE id=?')->execute([$name,$price,$desc,isset($_POST['active'])?1:0,$id]);else $pdo->prepare('INSERT INTO services(name,price_per_kg,description,active) VALUES(?,?,?,1)')->execute([$name,$price,$desc]);flash('success','Layanan disimpan.');}
 redirect('index.php?page=services');
}
if($action==='service_delete'){ $pdo->prepare('DELETE FROM services WHERE id=?')->execute([(int)$_POST['id']]);flash('success','Layanan dihapus.');redirect('index.php?page=services');}
if($action==='order_update'){
 $id=(int)$_POST['id'];$status=$_POST['status'];$allowed=['menunggu','diproses','dicuci','dikeringkan','disetrika','siap_diambil','selesai','dibatalkan'];
 if(in_array($status,$allowed,true)){
  $actual=isset($_POST['actual_weight']) && $_POST['actual_weight']!==''?(float)$_POST['actual_weight']:null;
  $q=$pdo->prepare('SELECT price_per_kg FROM orders WHERE id=?');$q->execute([$id]);$price=(float)$q->fetchColumn();
  $subtotal=$actual!==null?round($actual*$price,2):null;
  $total=$subtotal;
  if($subtotal!==null){
   $vq=$pdo->prepare('SELECT v.id,v.discount_type,v.discount_value FROM game_voucher_redemptions r JOIN game_vouchers v ON v.id=r.game_voucher_id WHERE r.order_id=? LIMIT 1');
   $vq->execute([$id]);$usedVoucher=$vq->fetch();
   if($usedVoucher){
    $discount=$usedVoucher['discount_type']==='percent'?round($subtotal*min(100,(float)$usedVoucher['discount_value'])/100,2):min($subtotal,(float)$usedVoucher['discount_value']);
    $total=max(0,$subtotal-$discount);
    $pdo->prepare('UPDATE game_voucher_redemptions SET discount_amount=? WHERE order_id=?')->execute([$discount,$id]);
   }
  }
  $pdo->prepare('UPDATE orders SET status=?,actual_weight=COALESCE(?,actual_weight),subtotal=COALESCE(?,subtotal),total=COALESCE(?,total),updated_at=NOW() WHERE id=?')->execute([$status,$actual,$subtotal,$total,$id]);
  log_activity('Memperbarui status pesanan #'.$id);flash('success','Pesanan diperbarui.');
 } redirect('index.php?page=orders');
}
if($action==='payment_record'){
 $orderId=(int)($_POST['order_id']??0);
 $amount=round((float)($_POST['amount']??0),2);
 $method=$_POST['method']??'';
 $allowedMethods=['tunai','transfer','qris'];
 $reference=trim($_POST['reference']??'');
 $notes=trim($_POST['notes']??'');
 $proofName=null;
 $q=$pdo->prepare('SELECT id,total FROM orders WHERE id=? FOR UPDATE');
 try {
  $pdo->beginTransaction();
  $q->execute([$orderId]);$order=$q->fetch();
  if(!$order) throw new RuntimeException('Pesanan tidak ditemukan.');
  $sum=$pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM payments WHERE order_id=?');
  $sum->execute([$orderId]);$paid=(float)$sum->fetchColumn();
  $remaining=max(0,(float)$order['total']-$paid);
  if(!in_array($method,$allowedMethods,true)) throw new RuntimeException('Metode pembayaran tidak valid.');
  if($amount<=0 || $amount>$remaining+0.001) throw new RuntimeException('Nominal pembayaran harus lebih dari nol dan tidak boleh melebihi sisa tagihan.');

  if(in_array($method,['transfer','qris'],true)){
   if(!isset($_FILES['proof']) || $_FILES['proof']['error']!==UPLOAD_ERR_OK) throw new RuntimeException('Upload bukti transfer atau QRIS terlebih dahulu.');
   if($_FILES['proof']['size']>3*1024*1024) throw new RuntimeException('Ukuran bukti pembayaran maksimal 3 MB.');
   $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($_FILES['proof']['tmp_name']);
   $extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','application/pdf'=>'pdf'];
   if(!isset($extensions[$mime])) throw new RuntimeException('Format bukti harus JPG, PNG, WEBP, atau PDF.');
   $uploadDir=dirname(__DIR__,2).'/uploads/payments';
   if(!is_dir($uploadDir) && !mkdir($uploadDir,0755,true) && !is_dir($uploadDir)) throw new RuntimeException('Folder upload tidak dapat dibuat.');
   $proofName=bin2hex(random_bytes(16)).'.'.$extensions[$mime];
   if(!move_uploaded_file($_FILES['proof']['tmp_name'],$uploadDir.'/'.$proofName)) throw new RuntimeException('Bukti pembayaran gagal disimpan.');
  }

  $ins=$pdo->prepare('INSERT INTO payments(order_id,amount,method,reference,proof_file,notes,received_by,paid_at) VALUES(?,?,?,?,?,?,?,NOW())');
  $ins->execute([$orderId,$amount,$method,$reference?:null,$proofName,$notes?:null,$_SESSION['admin']['id']??null]);
  $newPaid=$paid+$amount;
  $newStatus=$newPaid+0.001 >= (float)$order['total'] ? 'lunas' : 'sebagian';
  $pdo->prepare('UPDATE orders SET payment_status=?,paid_at=? ,updated_at=NOW() WHERE id=?')->execute([$newStatus,$newStatus==='lunas'?date('Y-m-d H:i:s'):null,$orderId]);
  $pdo->commit();
  log_activity('Mencatat pembayaran pesanan #'.$orderId.' sebesar '.$amount);
  flash('success','Pembayaran berhasil dicatat.');
  redirect('index.php?page=payments');
 } catch(Throwable $e) {
  if($pdo->inTransaction()) $pdo->rollBack();
  if($proofName && isset($uploadDir) && is_file($uploadDir.'/'.$proofName)) @unlink($uploadDir.'/'.$proofName);
  flash('error',$e instanceof RuntimeException?$e->getMessage():'Pembayaran gagal disimpan. Periksa struktur database.');
  redirect('index.php?page=payments');
 }
}
if($action==='setting'){
 foreach($_POST['settings']??[] as $k=>$v){$q=$pdo->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');$q->execute([$k,trim($v)]);}
 flash('success','Pengaturan disimpan.');redirect('index.php?page=settings');
}
if($action==='voucher'){
 $code=strtoupper(trim($_POST['code']??''));$discount=(float)($_POST['discount']??0);$type=$_POST['type']==='percent'?'percent':'fixed';
 if($code && $discount>0)$pdo->prepare('INSERT INTO vouchers(code,discount_type,discount_value,active,created_at) VALUES(?,?,?,1,NOW()) ON DUPLICATE KEY UPDATE discount_type=VALUES(discount_type),discount_value=VALUES(discount_value),active=1')->execute([$code,$type,$discount]);
 flash('success','Voucher disimpan.');redirect('index.php?page=vouchers');
}
