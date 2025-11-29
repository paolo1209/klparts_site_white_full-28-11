<?php
require_once __DIR__.'/../lib/helpers.php';
require_once __DIR__.'/../lib/db.php';
require_login(url('checkout_info.php'));

if(!csrf_check($_POST['csrf']??'')){
  http_response_code(400);
  exit('CSRF');
}

$address=trim($_POST['address']??'');
$doc=trim($_POST['doc']??'');
$phone=trim($_POST['phone']??'');
if(!$address||!$doc||!$phone){
  header('Location: '.url('checkout_info.php'));
  exit;
}

ensure_session();
$_SESSION['checkout']=[
  'address'=>$address,
  'doc'=>$doc,
  'phone'=>$phone,
  'method'=>'delivery'
];

$u=current_user();
if($u){
  $pdo=db();
  $pdo->prepare('UPDATE users SET phone=?, document=?, shipping_address=? WHERE id=?')
    ->execute([$phone,$doc,$address,$u['id']]);
  $st=$pdo->prepare('SELECT * FROM users WHERE id=?');
  $st->execute([$u['id']]);
  $_SESSION['user']=$st->fetch();
}

header('Location: '.url('checkout_payment.php'));
?>