<?php
$title=ucfirst($page).' · '.setting('site_name','Laundry Kita');
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=e($title)?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-glass sticky-top"><div class="container"><a class="navbar-brand fw-bold" href="index.php"><span class="brand-mark">L</span> <?=e(setting('site_name','Laundry Kita'))?></a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="nav"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
<?php if(is_logged_in()): ?>
<a class="nav-link" href="index.php?page=dashboard">Dashboard</a><a class="nav-link" href="index.php?page=orders">Pesanan</a><a class="nav-link" href="index.php?page=payments">Pembayaran</a><a class="nav-link" href="index.php?page=services">Layanan</a><a class="nav-link" href="index.php?page=reports">Laporan</a><a class="nav-link" href="index.php?page=games">Permainan</a><a class="nav-link" href="index.php?page=settings">Pengaturan</a><form method="post" class="ms-lg-2"><input type="hidden" name="_token" value="<?=e(csrf())?>"><button class="btn btn-sm btn-outline-light" name="logout">Keluar</button></form>
<?php else: ?><a class="nav-link" href="index.php">Beranda</a><a class="nav-link" href="index.php?page=order">Pesan Laundry</a><a class="nav-link" href="index.php?page=track">Lacak Pesanan</a><a class="nav-link" href="index.php?page=games_customer">Permainan & Hadiah</a><a class="nav-link" href="index.php?page=puzzle">Puzzle Diskon</a><a class="btn btn-primary btn-sm px-3" href="index.php?page=login">Admin</a><?php endif;?>
</div></div></div></nav>
<main class="container py-4 py-lg-5">
<?php if($m=flash('success')): ?><div class="alert alert-success glass-alert"><?=e($m)?></div><?php endif;?>
<?php if($m=flash('error')): ?><div class="alert alert-danger glass-alert"><?=e($m)?></div><?php endif;?>
<?php if(isset($error)): ?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?>
<?php require $view; ?>
</main><footer class="container pb-4 text-center text-white-50 small">© <?=date('Y')?> <?=e(setting('site_name','Laundry Kita'))?> · Bersih, praktis, terpercaya.</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="assets/js/app.js"></script></body></html>
