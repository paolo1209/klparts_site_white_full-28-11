<?php
require_once __DIR__.'/../lib/helpers.php';
require_once __DIR__.'/../lib/db.php';
require_once __DIR__.'/../lib/cart.php';
require_login();
ensure_session();
$pdo=db();
ensure_returns_schema();
$u=current_user();
$orders=[];
$itemsByOrder=[];
$st=$pdo->prepare("SELECT o.*, r.id AS return_id, r.status AS return_status, r.requested_at AS return_requested_at, r.resolved_at AS return_resolved_at
  FROM orders o
  LEFT JOIN order_returns r ON r.order_id=o.id
  WHERE (o.user_id=? OR (o.user_id IS NULL AND o.customer_email=?))
  ORDER BY o.created_at DESC");
$st->execute([$u['id']??0,$u['email']]);
$orders=$st->fetchAll();
$orderIds=array_column($orders,'id');
if($orderIds){
  $in=str_repeat('?,',count($orderIds)-1).'?';
  $itSt=$pdo->prepare("SELECT order_id,sku,name,price,quantity FROM order_items WHERE order_id IN ($in)");
  $itSt->execute($orderIds);
  while($row=$itSt->fetch()){
    $itemsByOrder[$row['order_id']][]=$row;
  }
}
$page_title='Mis pedidos';
include __DIR__.'/partials/header.php';
?>
<h2>Mis pedidos</h2>
<?php if(isset($_GET['requested'])): ?>
  <div class="alert" style="margin-top:12px">Tu solicitud de devolución fue registrada. Nos pondremos en contacto pronto.</div>
<?php endif; ?>
<?php if(isset($_GET['expired'])): ?>
  <div class="alert" style="margin-top:12px">El plazo de 5 días para solicitar devoluciones ha finalizado.</div>
<?php endif; ?>
<?php if(isset($_GET['error'])): ?>
  <div class="alert" style="margin-top:12px">No se pudo procesar la solicitud de devolución.</div>
<?php endif; ?>
<?php if(!$orders): ?>
  <div class="card" style="margin-top:16px">Aún no has realizado pedidos.</div>
<?php else: ?>
  <?php foreach($orders as $order): ?>
    <?php
      $items=$itemsByOrder[$order['id']]??[];
      $created=strtotime($order['created_at']);
      $canRequest=!$order['return_id'] && $created && (time()-$created)<=5*24*60*60;
      $returnStatus=$order['return_status']??null;
    ?>
    <div class="card" style="margin-top:16px">
      <div class="row" style="justify-content:space-between;align-items:flex-start">
        <div>
          <h3 style="margin:0">Pedido <?= h($order['order_code']) ?></h3>
          <p class="muted" style="margin:4px 0">Realizado el <?= h($order['created_at']) ?> · Total <?= money($order['total']) ?></p>
          <span class="badge">Estado: <?= h(status_label($order['status'])) ?></span>
          <?php if($returnStatus): ?>
            <span class="badge <?= return_status_badge_class($returnStatus) ?>" style="margin-left:8px">Devolución: <?= h(return_status_label($returnStatus)) ?></span>
          <?php endif; ?>
        </div>
        <div style="text-align:right;min-width:220px">
          <div style="margin-bottom:8px"><strong>Contacto:</strong> <?= h($order['customer_phone']?:'Sin teléfono') ?></div>
          <div style="margin-bottom:8px"><strong>Entrega:</strong> <?= nl2br(h($order['shipping_address'])) ?></div>
          <?php if($canRequest): ?>
            <form method="post" action="<?= url('request_return.php') ?>" onsubmit="return confirm('¿Solicitar la devolución de este pedido?');">
              <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
              <input type="hidden" name="order" value="<?= h($order['order_code']) ?>">
              <button class="btn primary">Solicitar devolución</button>
            </form>
          <?php elseif(!$returnStatus): ?>
            <span class="muted" style="display:inline-block;max-width:220px">La ventana para solicitar devoluciones ha vencido.</span>
          <?php endif; ?>
        </div>
      </div>
      <?php if($items): ?>
        <table class="table" style="margin-top:12px">
          <thead>
            <tr><th>SKU</th><th>Producto</th><th>Cantidad</th><th>Precio</th></tr>
          </thead>
          <tbody>
            <?php foreach($items as $item): ?>
              <tr>
                <td><?= h($item['sku']) ?></td>
                <td><?= h($item['name']) ?></td>
                <td><?= (int)$item['quantity'] ?></td>
                <td><?= money($item['price']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
<?php include __DIR__.'/partials/footer.php'; ?>