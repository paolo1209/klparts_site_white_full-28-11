<?php
$page_title='Pago'; require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/cart.php'; require_login(url('checkout_payment.php')); ensure_session();
$items=cart_items(); if(!$items){ header('Location: '.url('cart.php')); exit; }
$ship=shipping_get(); $info=$_SESSION['checkout']??['method'=>$ship['method']];
$sum=0; foreach($items as $i){ $sum+=$i['price']*$i['qty']; }
$discount=promo_discounts_total(); $subtotal=max(0,$sum-$discount);
$fee=($ship['method']==='delivery')?shipping_fee($subtotal):0; $grand=$subtotal+$fee;
include __DIR__.'/partials/header.php'; ?>
<h2>Pago</h2>
<div class="checkout-steps"><span class="step">1 Carrito</span><span class="step">2 Datos</span><span class="step active">3 Pago</span></div>
<div class="row">
<form method="post" action="place_order.php" class="card" style="flex:1;min-width:320px">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <label>Método de pago
    <select class="input" name="payment" required>
      <option value="Contraentrega">Contraentrega en tienda</option>
      <option value="Tarjeta">Tarjeta de débito / crédito</option>
      <option value="Yape/Plin">Yape / Plin</option>
    </select>
  </label>
  <button class="btn primary" style="margin-top:10px">Confirmar pedido (<?= money($grand) ?>)</button>
</form>
<div class="card" style="flex:1">
  <h3>Resumen</h3>
  <p><strong>Modo:</strong> <?= $ship['method']==='delivery'?'Delivery':'Retiro en tienda' ?></p>
  <?php if($ship['method']==='delivery'): ?><p><?= h($info['address']??'') ?><br>DNI/RUC: <?= h($info['doc']??'') ?> · Tel: <?= h($info['phone']??'') ?></p><?php endif; ?>
  <p>Productos: <?= money($sum) ?><br>Descuentos: -<?= money($discount) ?><br>Subtotal: <?= money($subtotal) ?><br>Envío: <?= money($fee) ?><br><strong>Total: <?= money($grand) ?></strong></p>
</div>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>