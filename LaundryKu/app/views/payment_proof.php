<?php
$id=(int)($_GET['id']??0);
$q=$pdo->prepare('SELECT proof_file FROM payments WHERE id=?');$q->execute([$id]);$file=$q->fetchColumn();
if(!$file){http_response_code(404);exit('Bukti pembayaran tidak ditemukan.');}
$path=dirname(__DIR__,2).'/uploads/payments/'.basename($file);
if(!is_file($path)){http_response_code(404);exit('File bukti pembayaran tidak ditemukan.');}
$finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($path);
$allowed=['image/jpeg','image/png','image/webp','application/pdf'];
if(!in_array($mime,$allowed,true)){http_response_code(415);exit('Format file tidak didukung.');}
header('Content-Type: '.$mime);header('Content-Length: '.filesize($path));header('X-Content-Type-Options: nosniff');header('Content-Disposition: inline; filename="bukti-pembayaran-'.(int)$id.'"');
readfile($path);exit;
