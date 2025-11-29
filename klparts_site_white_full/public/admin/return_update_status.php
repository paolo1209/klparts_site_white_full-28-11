<?php
require_once __DIR__.'/../../lib/helpers.php';
require_once __DIR__.'/../../lib/db.php';
require_admin();
ensure_session();
if($_SERVER['REQUEST_METHOD']!=='POST'){
  header('Location: '.url('admin/returns.php'));
  exit;
}
if(!csrf_check($_POST['csrf']??'')){
  http_response_code(400);
  exit('CSRF');
}
$id=(int)($_POST['id']??0);
$status=$_POST['status']??'';
if(!$id || !in_array($status,['approved','rejected','pending'],true)){
  header('Location: '.url('admin/returns.php'));
  exit;
}
$pdo=db();
ensure_returns_schema();
$st=$pdo->prepare('SELECT id FROM order_returns WHERE id=?');
$st->execute([$id]);
if(!$st->fetch()){
  header('Location: '.url('admin/returns.php'));
  exit;
}
if($status==='pending'){
  $pdo->prepare('UPDATE order_returns SET status=?, resolved_at=NULL WHERE id=?')->execute([$status,$id]);
}else{
  $pdo->prepare('UPDATE order_returns SET status=?, resolved_at=NOW() WHERE id=?')->execute([$status,$id]);
}
header('Location: '.url('admin/returns.php'));
exit;
?>