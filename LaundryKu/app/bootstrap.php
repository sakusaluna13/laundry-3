<?php
declare(strict_types=1);
session_start();
date_default_timezone_set('Asia/Jakarta');
define('BASE_URL', rtrim((getenv('APP_URL') ?: 'http://localhost/LaundryKu'), '/'));
$cfg = require __DIR__ . '/config/config.php';
try {
    $pdo = new PDO(
        "mysql:host={$cfg['db_host']};dbname={$cfg['db_name']};charset=utf8mb4",
        $cfg['db_user'], $cfg['db_pass'],
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database belum tersambung. Periksa app/config/config.php dan impor database.sql. Detail: ' . htmlspecialchars($e->getMessage()));
}
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header('Location: '.(str_starts_with($url,'http')?$url:BASE_URL.'/'.$url)); exit; }
function csrf(): string { if(empty($_SESSION['_token'])) $_SESSION['_token']=bin2hex(random_bytes(32)); return $_SESSION['_token']; }
function verify_csrf(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['_token']??'', $_POST['_token']??'')){ http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman.'); } }
function flash(string $key, ?string $value=null): ?string { if($value!==null){$_SESSION['_flash'][$key]=$value;return null;} $v=$_SESSION['_flash'][$key]??null; unset($_SESSION['_flash'][$key]); return $v; }
function is_logged_in(): bool { return !empty($_SESSION['admin']); }
function require_admin(): void { if(!is_logged_in()) redirect('index.php?page=login'); }
function money($n): string { return 'Rp '.number_format((float)$n,0,',','.'); }
function setting(string $key, string $default=''): string { global $pdo; $s=$pdo->prepare('SELECT setting_value FROM settings WHERE setting_key=?');$s->execute([$key]);return (string)($s->fetchColumn() ?: $default); }
function log_activity(string $action): void { global $pdo; $s=$pdo->prepare('INSERT INTO activity_logs(admin_id,action,created_at) VALUES(?,?,NOW())');$s->execute([$_SESSION['admin']['id']??null,$action]); }
function status_label(string $s): string { return ['menunggu'=>'Menunggu','diproses'=>'Diproses','dicuci'=>'Dicuci','dikeringkan'=>'Dikeringkan','disetrika'=>'Disetrika','siap_diambil'=>'Siap diambil','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'][$s]??ucfirst($s); }
verify_csrf();
