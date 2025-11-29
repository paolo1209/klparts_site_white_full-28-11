<?php
require_once __DIR__.'/../lib/helpers.php';
require_once __DIR__.'/../lib/db.php';
require_login();
ensure_session();
if($_SERVER['REQUEST_METHOD']!=='POST'){
  header('Location: '.url('my_orders.php'));
  exit;
}
if(!csrf_check($_POST['csrf']??'')){
  http_response_code(400);
  exit('CSRF');
}
$orderCode=trim($_POST['order']??'');
if($orderCode===''){
  header('Location: '.url('my_orders.php'));
  exit;
}
$pdo=db();
ensure_returns_schema();
$u=current_user();
$st=$pdo->prepare("SELECT id,user_id,customer_email,created_at FROM orders WHERE order_code=?");
$st->execute([$orderCode]);
$order=$st->fetch();
if(!$order){
  header('Location: '.url('my_orders.php?error=1'));
  exit;
}
if(($order['user_id']??null) && (int)$order['user_id']!==($u['id']??0)){
  header('Location: '.url('my_orders.php?error=1'));
  exit;
}
if((int)($order['user_id']??0)===0 && strtolower($order['customer_email'])!==strtolower($u['email'])){
  header('Location: '.url('my_orders.php?error=1'));
  exit;
}
$created=strtotime($order['created_at']??'');
if(!$created || (time()-$created)>5*24*60*60){
  header('Location: '.url('my_orders.php?expired=1'));
  exit;
}
$exists=$pdo->prepare('SELECT id FROM order_returns WHERE order_id=?');
$exists->execute([$order['id']]);
if($exists->fetch()){
  header('Location: '.url('my_orders.php?requested=1'));
  exit;
}
$pdo->prepare('INSERT INTO order_returns(order_id,user_id,reason,status,requested_at) VALUES(?,?,?,?,NOW())')
  ->execute([$order['id'],($u['id']??null),'Solicitud de devolución','pending']);
header('Location: '.url('my_orders.php?requested=1'));
exit;
?>