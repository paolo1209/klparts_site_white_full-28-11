<?php
require_once __DIR__.'/helpers.php';
function cart_id(){
  ensure_session();
  $pdo=db();
  if(empty($_SESSION['cart_id'])){
    $pdo->prepare("INSERT INTO carts(status,created_at,updated_at) VALUES('open',NOW(),NOW())")->execute();
    $_SESSION['cart_id']=(int)$pdo->lastInsertId();
    if($u=current_user()){ $pdo->prepare("UPDATE carts SET user_id=? WHERE id=?")->execute([$u['id'],$_SESSION['cart_id']]); }
  }else{
    $st=$pdo->prepare("SELECT id FROM carts WHERE id=?"); $st->execute([$_SESSION['cart_id']]);
    if(!$st->fetch()){
      $pdo->prepare("INSERT INTO carts(status,created_at,updated_at) VALUES('open',NOW(),NOW())")->execute();
      $_SESSION['cart_id']=(int)$pdo->lastInsertId();
      if($u=current_user()){ $pdo->prepare("UPDATE carts SET user_id=? WHERE id=?")->execute([$u['id'],$_SESSION['cart_id']]); }
    }else if($u=current_user()){
      $pdo->prepare("UPDATE carts SET user_id=? WHERE id=? AND (user_id IS NULL OR user_id=0)")->execute([$u['id'],$_SESSION['cart_id']]);
    }
  }
  return (int)$_SESSION['cart_id'];
}
function cart_add($product_id,$qty=1){
  $pdo=db(); $cid=cart_id(); $qty=max(1,(int)$qty);
  $ex=$pdo->prepare("SELECT id,qty FROM cart_items WHERE cart_id=? AND product_id=?");
  $ex->execute([$cid,$product_id]);
  if($row=$ex->fetch()){
    $pdo->prepare("UPDATE cart_items SET qty=qty+? WHERE id=?")->execute([$qty,$row['id']]);
  }else{
    $chk=$pdo->prepare("SELECT id FROM products WHERE id=?"); $chk->execute([$product_id]);
    if(!$chk->fetch()) throw new RuntimeException('Producto no existe');
    $pdo->prepare("INSERT INTO cart_items(cart_id,product_id,qty) VALUES(?,?,?)")->execute([$cid,$product_id,$qty]);
  }
  $pdo->prepare("UPDATE carts SET updated_at=NOW() WHERE id=?")->execute([$cid]);
}
function cart_items(){
  $pdo=db(); $cid=cart_id();
  $st=$pdo->prepare("SELECT ci.id AS item_id, ci.qty, p.* FROM cart_items ci JOIN products p ON p.id=ci.product_id WHERE ci.cart_id=?");
  $st->execute([$cid]); return $st->fetchAll();
}
function promo_discounts_total(){
  ensure_session(); $arr=$_SESSION['promo_discounts']??[]; $t=0; foreach($arr as $d){ $t+=$d['amount']; } return $t;
}
function cart_subtotal(){
  $t=0; foreach(cart_items() as $i){ $t+=$i['qty']*$i['price']; }
  $t -= promo_discounts_total();
  if($t<0) $t=0; return $t;
}
function cart_clear(){ $pdo=db(); $cid=cart_id(); $pdo->prepare('DELETE FROM cart_items WHERE cart_id=?')->execute([$cid]); ensure_session(); unset($_SESSION['promo_discounts']); }
function cart_count(){
  ensure_session(); if(empty($_SESSION['cart_id'])) return 0; $pdo=db();
  $st=$pdo->prepare("SELECT COALESCE(SUM(qty),0) FROM cart_items WHERE cart_id=?");
  $st->execute([$_SESSION['cart_id']]); return (int)$st->fetchColumn();
}
function shipping_get(){
  ensure_session();
  $m=$_SESSION['shipping']['method']??'pickup';
  $addr=$_SESSION['shipping']['address']??''; $doc=$_SESSION['shipping']['doc']??''; $phone=$_SESSION['shipping']['phone']??'';
  return ['method'=>$m,'address'=>$addr,'doc'=>$doc,'phone'=>$phone];
}
function shipping_fee($subtotal){ return ($subtotal>=150)?0:10; }
?>