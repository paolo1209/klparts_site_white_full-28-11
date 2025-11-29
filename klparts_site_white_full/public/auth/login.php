<?php
$page_title='Ingresar'; require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; ensure_session();
$return=$_GET['return']??url('index.php'); $err=''; if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); }
  $email=trim($_POST['email']??''); $pass=$_POST['password']??''; $pdo=db(); $st=$pdo->prepare('SELECT * FROM users WHERE email=?'); $st->execute([$email]); $u=$st->fetch();
  if($u && password_verify($pass,$u['password_hash'])){ $_SESSION['user']=$u; if($u['role']==='admin'){ header('Location: '.url('admin/dashboard.php')); exit; } header('Location: '.$return); exit; } else { $err='Credenciales inválidas.'; }
}
include __DIR__.'/../partials/header.php'; ?>
<h2>Ingresar</h2><?php if($err): ?><div class="alert"><?= h($err) ?></div><?php endif; ?>
<form class="card" method="post" style="max-width:520px"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="return" value="<?= h($return) ?>">
<label>Email<input class="input" type="email" name="email" required></label><label>Contraseña<input class="input" type="password" name="password" required></label><button class="btn primary" style="margin-top:8px">Entrar</button>
<p class="muted">¿No tienes cuenta? <a href="<?= url('auth/register.php') ?>">Crear cuenta</a></p></form><?php include __DIR__.'/../partials/footer.php'; ?>