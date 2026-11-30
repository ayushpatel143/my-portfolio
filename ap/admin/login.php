<?php
require_once '../functions.php';
if(is_admin()){header('Location:index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $u=trim($_POST['username']??''); $p=$_POST['password']??'';
 $s=$pdo->prepare('SELECT * FROM admins WHERE username=? LIMIT 1');$s->execute([$u]);$a=$s->fetch();
 if($a && password_verify($p,$a['password'])){$_SESSION['admin_id']=$a['id'];$_SESSION['admin_user']=$a['username'];header('Location:index.php');exit;}
 $error='Invalid username or password.';
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>AP Admin Login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="admin.css"></head><body><div class="admin-card"><div class="eyebrow">AP PORTFOLIO / CONTROL</div><h1>ADMIN LOGIN</h1><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><form method="post"><input name="username" placeholder="Username" required autofocus><input type="password" name="password" placeholder="Password" required><button>ENTER SYSTEM ↗</button></form><p class="hint">Default login: <b>admin</b> / <b>password</b></p><a href="../index.php">← Back to portfolio</a></div></body></html>
