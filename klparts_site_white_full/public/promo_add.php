<?php
require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/db.php'; require_once __DIR__.'/../lib/cart.php'; require_login(url('index.php'));
$pid=(int)($_GET['pid']??0); $back=$_GET['return']??url('index.php');
if($pid>0){
  $pdo=db();
  $p=$pdo->prepare("SELECT id,name,discount_percent FROM promotions WHERE id=? AND is_active=1"); $p->execute([$pid]); $promo=$p->fetch();
  if($promo){
    $items=$pdo->prepare("SELECT product_id, qty, p.price FROM promotion_items pi JOIN products p ON p.id=pi.product_id WHERE pi.promotion_id=?");
    $items->execute([$pid]); $rows=$items->fetchAll();
    $sum=0; foreach($rows as $r){ cart_add((int)$r['product_id'], (int)$r['qty']); $sum += $r['price']*$r['qty']; }
    $discount=max(0, round($sum * ((float)$promo['discount_percent']/100), 2));
    ensure_session();
    if($discount>0){
      if(empty($_SESSION['promo_discounts'])) $_SESSION['promo_discounts']=[];
      $exists=false; foreach($_SESSION['promo_discounts'] as $d){ if($d['pid']==$pid){ $exists=true; break; } }
      if(!$exists){ $_SESSION['promo_discounts'][]=['pid'=>$pid,'title'=>$promo['name'],'amount'=>$discount]; }
    }
  }
}
header('Location: '.$back);
?>