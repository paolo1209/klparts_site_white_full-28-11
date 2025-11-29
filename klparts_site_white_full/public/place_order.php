<?php
require_once __DIR__.'/../lib/helpers.php';
require_once __DIR__.'/../lib/db.php';
require_once __DIR__.'/../lib/cart.php';
require_login();
ensure_session();
if(!csrf_check($_POST['csrf']??'')){
  http_response_code(400);
  exit('CSRF');
}
$pdo=db();
ensure_returns_schema();
$items=cart_items();
if(!$items){
  header('Location: '.url('cart.php'));
  exit;
}
$u=current_user();
$ship=shipping_get();
$info=$_SESSION['checkout']??[
  'address'=>'',
  'doc'=>'',
  'phone'=>'',
  'method'=>$ship['method']
];
$sum=0;
foreach($items as $i){
  $sum += $i['price']*$i['qty'];
}
$discount=promo_discounts_total();
$subtotal=max(0,$sum-$discount);
$fee=($ship['method']==='delivery')?shipping_fee($subtotal):0;
$grand=$subtotal+$fee;
$payment=$_POST['payment']??'Contraentrega';
$pdo->beginTransaction();
try{
  $order_code='KLP'.date('ymd').'-'.str_pad((string)rand(1,9999),4,'0',STR_PAD_LEFT);
$pdo->prepare("INSERT INTO orders(user_id,order_code,customer_name,customer_email,customer_phone,customer_doc,shipping_address,payment_method,status,total,created_at,discount_total)
    VALUES(?,?,?,?,?,?,?,?,?,?,NOW(),?)")
    ->execute([
      $u['id']??null,
      $order_code,
      $u['name'],
      $u['email'],
      $info['phone']??'',
      $info['doc']??'',
      ($ship['method']==='delivery')?($info['address']??''):'RETIRO EN TIENDA',
      $payment,
      'pending',
      $grand,
      $discount
    ]);
  $oid=(int)$pdo->lastInsertId();
  $ins=$pdo->prepare("INSERT INTO order_items(order_id,product_id,sku,name,price,quantity) VALUES(?,?,?,?,?,?)");
  foreach($items as $it){
    $ins->execute([$oid,$it['id'],$it['sku'],$it['name'],$it['price'],$it['qty']]);
    $pdo->prepare("UPDATE products SET stock=GREATEST(stock-?,0), sales_count=sales_count+? WHERE id=?")
      ->execute([$it['qty'],$it['qty'],$it['id']]);
  }
  $pdo->commit();
  cart_clear();
  unset($_SESSION['checkout']);
  if(strtolower($payment)==='yape/plin'){
    header('Location: '.url('pay_yape.php?code='.$order_code));
  }else{
    header('Location: '.url('order_success.php?code='.$order_code.'&paid=1'));
  }
}catch(Exception $e){
  $pdo->rollBack();
  echo 'Error: '.$e->getMessage();
}
?>