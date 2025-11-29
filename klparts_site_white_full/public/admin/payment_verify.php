<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); }
$code=trim($_POST['order_code']??'');
if($code!==''){ $pdo=db(); $pdo->prepare("UPDATE orders SET status='paid' WHERE order_code=?")->execute([$code]); }
header('Location: '.url('admin/payments.php')); ?>