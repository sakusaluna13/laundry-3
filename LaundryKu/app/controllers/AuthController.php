<?php
if(isset($_POST['login'])){
    $username=trim($_POST['username']??''); $password=$_POST['password']??'';
    $q=$pdo->prepare("SELECT * FROM users WHERE username=? AND status='aktif' LIMIT 1");$q->execute([$username]);$u=$q->fetch();
    if($u && password_verify($password,$u['password'])){
        session_regenerate_id(true); $_SESSION['admin']=['id'=>$u['id'],'name'=>$u['name'],'username'=>$u['username']];
        $pdo->prepare('UPDATE users SET last_login=NOW() WHERE id=?')->execute([$u['id']]); log_activity('Login admin'); redirect('index.php?page=dashboard');
    } $error='Username atau password salah.';
}
if(isset($_POST['logout'])){ $_SESSION=[]; session_destroy(); redirect('index.php?page=home'); }
