<?php
require_once __DIR__.'/../../lib/helpers.php';
require_once __DIR__.'/../../lib/db.php';
require_admin();
$pdo=db();
ensure_returns_schema();
$returns=$pdo->query("SELECT r.*, o.order_code, o.customer_name, o.customer_email, o.customer_phone, o.shipping_address, o.total, o.status AS order_status, o.created_at,
  u.phone AS user_phone, COALESCE(NULLIF(u.phone,''), NULLIF(o.customer_phone,'')) AS contact_phone
  FROM order_returns r
  JOIN orders o ON o.id=r.order_id
  LEFT JOIN users u ON u.id=r.user_id
  ORDER BY (r.status='pending') DESC, r.requested_at DESC")->fetchAll();
$orderIds=array_column($returns,'order_id');
$itemsByOrder=[];
if($orderIds){
  $in=str_repeat('?,',count($orderIds)-1).'?';
  $it=$pdo->prepare("SELECT order_id,sku,name,price,quantity FROM order_items WHERE order_id IN ($in)");
  $it->execute($orderIds);
  while($row=$it->fetch()){
    $itemsByOrder[$row['order_id']][]=$row;
  }
}
$page_title='Admin • Devoluciones';
include __DIR__.'/../partials/header.php';
?>
<div class="row" style="justify-content:space-between"><h2>Devoluciones</h2><a class="btn" href="<?= url('admin/dashboard.php') ?>">← Volver</a></div>
<?php if(!$returns): ?>
  <div class="card" style="margin-top:16px">No hay solicitudes de devolución por revisar.</div>
<?php else: ?>
  <?php foreach($returns as $ret): ?>
    <?php
      $items=$itemsByOrder[$ret['order_id']]??[];
      $displayPhone=$ret['contact_phone']?:$ret['customer_phone'];
      $phone=preg_replace('/\D+/','',$ret['contact_phone']??'');
      $waLink=$phone?('https://wa.me/'.$phone.'?text='.urlencode('Hola '.$ret['customer_name'].', respecto a tu devolución del pedido '.$ret['order_code'])):null;
      $statusClass=return_status_badge_class($ret['status']);
      $isPending=$ret['status']==='pending';
    ?>
    <div class="card" style="margin-top:16px;border:1px solid <?= $isPending?'#f87171':'var(--border)' ?>;box-shadow:<?= $isPending?'0 0 0 1px #fee2e2 inset':'none' ?>">
      <div class="row" style="justify-content:space-between;align-items:flex-start">
        <div>
          <h3 style="margin:0">Pedido <?= h($ret['order_code']) ?> · <?= h($ret['customer_name']) ?></h3>
          <p class="muted" style="margin:4px 0">Fecha del pedido: <?= h($ret['created_at']) ?> · Total <?= money($ret['total']) ?></p>
          <span class="badge">Estado del pedido: <?= h(status_label($ret['order_status'])) ?></span>
          <span class="badge <?= $statusClass ?>" style="margin-left:8px">Solicitud: <?= h(return_status_label($ret['status'])) ?></span>
          <div style="margin-top:8px"><strong>Motivo:</strong> <?= h($ret['reason']??'Solicitud de devolución') ?></div>
        </div>
        <div style="display:flex;flex-direction:column;gap:8px;align-items:flex-end;min-width:220px">
          <div><strong>Teléfono:</strong> <?= h($displayPhone?:'No proporcionado') ?></div>
          <div style="text-align:right"><strong>Dirección:</strong><br><?= nl2br(h($ret['shipping_address'])) ?></div>
          <div class="row" style="gap:8px">
            <form method="post" action="<?= url('admin/return_update_status.php') ?>">
              <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
              <input type="hidden" name="id" value="<?= (int)$ret['id'] ?>">
              <input type="hidden" name="status" value="approved">
              <button class="btn" style="background:#16a34a;color:#fff;border:none">Procede</button>
            </form>
            <form method="post" action="<?= url('admin/return_update_status.php') ?>">
              <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
              <input type="hidden" name="id" value="<?= (int)$ret['id'] ?>">
              <input type="hidden" name="status" value="rejected">
              <button class="btn" style="background:#dc2626;color:#fff;border:none">No procede</button>
            </form>
            <?php if($waLink): ?>
              <a class="btn" href="<?= h($waLink) ?>" target="_blank" rel="noopener">Contactar cliente</a>
            <?php endif; ?>
          </div>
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
      <div class="muted" style="margin-top:8px">Solicitado el <?= h($ret['requested_at']) ?><?php if($ret['resolved_at']): ?> · Actualizado el <?= h($ret['resolved_at']) ?><?php endif; ?></div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
<?php include __DIR__.'/../partials/footer.php'; ?>