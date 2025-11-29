<?php
require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/db.php'; require_login(url('auth/login.php'));
if(!csrf_check($_POST['csrf']??'')){ http_response_code(400); exit('CSRF'); }
$code=trim($_POST['code']??''); $d1=trim($_POST['d1']??''); $d2=trim($_POST['d2']??''); $d3=trim($_POST['d3']??''); $code3=$d1.$d2.$d3;
if(!$code || strlen($code3)!==3){ header('Location: '.url('index.php')); exit; }
$pdo=db(); $st=$pdo->prepare("SELECT id FROM orders WHERE order_code=?"); $st->execute([$code]); $order=$st->fetch(); if(!$order){ header('Location: '.url('index.php')); exit; }
try { $pdo->exec("ALTER TABLE orders ADD COLUMN payment_code3 CHAR(3) NULL"); } catch(Exception $e){}
$pdo->prepare("UPDATE orders SET status='awaiting_verification', payment_method='Yape/Plin', payment_code3=? WHERE order_code=?")->execute([$code3,$code]);
header('Location: '.url('order_success.php?code='.$code.'&paid=1'));
?>