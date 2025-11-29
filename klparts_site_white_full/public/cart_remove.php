<?php
require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/cart.php'; require_login(url('cart.php'));
if(!csrf_check($_POST['csrf']??$_GET['csrf']??'')){ http_response_code(400); exit('CSRF'); }
$cid=cart_id(); $item_id=(int)($_POST['item_id']??$_GET['item_id']??0); $product_id=(int)($_POST['product_id']??0);
$pdo=db();
if($item_id>0 || $product_id>0){
  $stmt=$pdo->prepare("DELETE FROM cart_items WHERE cart_id=? AND (id=? OR product_id=?)"); $stmt->execute([$cid,$item_id,$product_id]);
  $pdo->prepare("UPDATE carts SET updated_at=NOW() WHERE id=?")->execute([$cid]);
}
header('Location: '.url('cart.php'));
?>