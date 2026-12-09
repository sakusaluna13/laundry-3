<?php
require __DIR__ . '/app/bootstrap.php';
$page = $_GET['page'] ?? 'home';
if ($page === 'puzzle' && isset($_GET['new'])) unset($_SESSION['laundry_puzzle']);
if (isset($_POST['logout'])) { $_SESSION=[]; session_destroy(); header('Location: '.BASE_URL.'/index.php?page=home'); exit; }
$public = ['home','track','order','login','invoice','games_customer','puzzle'];
if (!in_array($page, $public, true) && !is_logged_in()) redirect('index.php?page=login');
if ($page === 'login' && is_logged_in()) redirect('index.php?page=dashboard');
if ($page === 'login') require __DIR__ . '/app/controllers/AuthController.php';
if ($page === 'order') require __DIR__ . '/app/controllers/OrderController.php';
if (in_array($page, ['games_customer','puzzle'], true)) require __DIR__ . '/app/controllers/GameController.php';
if (in_array($page, ['orders','payments','receipt','payment_proof','services','vouchers','settings','games'], true)) require __DIR__ . '/app/controllers/AdminController.php';
$view = __DIR__ . '/app/views/' . basename($page) . '.php';
if (!is_file($view)) $view = __DIR__ . '/app/views/404.php';
require __DIR__ . '/app/views/layout.php';
