<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); }
$code=trim($_POST['order_code']??''); $status=trim($_POST['status']??'pending');
$allowed=['pending','awaiting_verification','paid','preparing','ready_for_pickup','ready_for_shipment','shipped','delivered','cancelled'];
if(!in_array($status,$allowed)) $status='pending';
if($code!==''){ $pdo=db(); $st=$pdo->prepare("UPDATE orders SET status=? WHERE order_code=?"); $st->execute([$status,$code]); }
header('Location: '.url('admin/orders.php'));
?>