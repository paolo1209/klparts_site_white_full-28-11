<?php
$page_title='Datos de entrega';
require_once __DIR__.'/../lib/helpers.php';
require_once __DIR__.'/../lib/cart.php';
require_login(url('checkout_info.php'));

if(!cart_items()){
  header('Location: '.url('cart.php'));
  exit;
}
$ship=shipping_get();
if($ship['method']==='pickup'){
  ensure_session();
  $_SESSION['checkout']=[
    'address'=>'',
    'doc'=>'',
    'phone'=>'',
    'method'=>'pickup'
  ];
  header('Location: '.url('checkout_payment.php'));
  exit;
}

ensure_session();
$checkout=$_SESSION['checkout']??[];
$user=current_user();
$address=$checkout['address']??($user['shipping_address']??'');
$doc=$checkout['doc']??($user['document']??'');
$phone=$checkout['phone']??($user['phone']??'');

include __DIR__.'/partials/header.php';
?>
<h2>Datos de entrega</h2>
<div class="checkout-steps">
  <span class="step">1 Carrito</span>
  <span class="step active">2 Datos</span>
  <span class="step">3 Pago</span>
</div>
<form method="post" action="checkout_info_post.php" class="card" style="max-width:760px">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <div class="row">
    <div style="flex:1">
      <label>Dirección
        <textarea class="input" name="address" rows="2" required><?= h($address) ?></textarea>
      </label>
    </div>
  </div>
  <div class="row" style="margin-top:8px">
    <div style="width:220px">
      <label>DNI/RUC
        <input class="input" name="doc" value="<?= h($doc) ?>" required>
      </label>
    </div>
    <div style="width:220px">
      <label>Teléfono
        <input class="input" name="phone" value="<?= h($phone) ?>" required>
      </label>
    </div>
  </div>
  <div class="row" style="gap:8px;margin-top:10px">
    <a class="btn" href="<?= url('cart.php') ?>">← Volver</a>
    <button class="btn primary">Continuar a pago</button>
  </div>
</form>
<?php include __DIR__.'/partials/footer.php'; ?>