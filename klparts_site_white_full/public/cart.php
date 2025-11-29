<?php
$page_title='Carrito'; require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/cart.php'; require_login(url('cart.php'));
include __DIR__.'/partials/header.php';
$items=cart_items(); $sub=0; foreach($items as $it){ $sub += $it['qty']*$it['price']; }
$promos = $_SESSION['promo_discounts'] ?? [];
$promo_total = 0; foreach($promos as $d){ $promo_total += $d['amount']; }
$subtotal = max(0, $sub - $promo_total);
$ship=shipping_get();
$delivery_fee_preview = shipping_fee($subtotal);
$delivery_fee = ($ship['method']==='delivery') ? $delivery_fee_preview : 0;
$grand_total = $subtotal + $delivery_fee;
?>
<h2>Carrito</h2>
<div class="checkout-steps"><span class="step active">1 Carrito</span><span class="step">2 Datos</span><span class="step">3 Pago</span></div>
<?php if(!$items): ?><div class="alert">Tu carrito está vacío.</div><?php else: ?>
<div class="cart-grid">
  <section class="card cart-items-card">
    <table class="table"><thead><tr><th>Producto</th><th>SKU</th><th>Cant.</th><th>Precio</th><th>Subtotal</th><th></th></tr></thead><tbody>
    <?php foreach($items as $it): $line=$it['qty']*$it['price']; ?>
    <tr>
      <td><?= h($it['name']) ?></td><td><?= h($it['sku']) ?></td><td><?= (int)$it['qty'] ?></td><td><?= money($it['price']) ?></td><td><?= money($line) ?></td>
      <td>
        <form method="post" action="cart_remove.php" onsubmit="return confirm('Quitar este producto?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="item_id" value="<?= (int)$it['item_id'] ?>">
          <input type="hidden" name="product_id" value="<?= (int)$it['id'] ?>">
          <button class="btn">Eliminar</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
    <?php if($promo_total>0): ?>
    <tr><td colspan="4" style="text-align:right"><strong>Descuentos</strong></td><td><strong>-<?= money($promo_total) ?></strong></td><td></td></tr>
    <?php endif; ?>
    <tr><td colspan="4" style="text-align:right"><strong>Subtotal</strong></td><td><strong><?= money($subtotal) ?></strong></td><td></td></tr>
    </tbody></table>
    <div class="cart-actions"><a class="btn" href="<?= url('index.php') ?>">← Seguir comprando</a></div>
  </section>
  <aside class="card order-summary-card">
    <h3>Resumen de pedido</h3>
    <div class="summary-row"><span>Productos</span><span><?= money($sub) ?></span></div>
    <?php if($promo_total>0): ?>
    <div class="summary-row"><span>Descuentos</span><span>-<?= money($promo_total) ?></span></div>
    <?php endif; ?>
    <div class="summary-row total"><span>Subtotal</span><span><?= money($subtotal) ?></span></div>
    <?php if($ship['method']==='delivery'): ?>
    <div class="summary-row"><span>Delivery</span><span><?= $delivery_fee>0 ? money($delivery_fee) : 'Gratis' ?></span></div>
    <?php endif; ?>
    <div class="summary-row grand"><span>Total</span><span><?= money($grand_total) ?></span></div>
    <div class="shipping-block">
      <p class="shipping-title">Tipo de envío</p>
      <form class="shipping-form" method="post" action="set_shipping.php">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <label class="shipping-option<?= $ship['method']==='pickup'?' active':'' ?>">
          <input type="radio" name="method" value="pickup" <?= $ship['method']==='pickup'?'checked':'' ?> onchange="this.form.submit()">
          <div>
            <strong>Retiro en tienda</strong>
            <span class="muted">Disponible el mismo día</span>
          </div>
        </label>
        <label class="shipping-option<?= $ship['method']==='delivery'?' active':'' ?>">
          <input type="radio" name="method" value="delivery" <?= $ship['method']==='delivery'?'checked':'' ?> onchange="this.form.submit()">
          <div>
            <strong>Delivery</strong>
            <span class="muted">
              <?= $delivery_fee_preview>0 ? 'Costo S/ 10 — gratis en compras desde S/ 150' : 'Gratis (superaste los S/ 150)' ?>
            </span>
          </div>
        </label>
      </form>
    </div>
    <a class="btn primary full" href="<?= url('checkout_info.php') ?>">Continuar</a>
  </aside>
</div>
<?php endif; ?>
<?php include __DIR__.'/partials/footer.php'; ?>