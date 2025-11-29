<?php
require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/cart.php'; require_login(url('index.php'));
if(!csrf_check($_POST['csrf']??'')){ http_response_code(400); exit('CSRF'); }
$product_id=(int)($_POST['product_id']??0); $qty=(int)($_POST['qty']??1); $back=$_POST['return']??url('index.php');
if($product_id>0){ cart_add($product_id,$qty); }
header('Location: '.$back);
?>