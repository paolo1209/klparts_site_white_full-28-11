<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
$pdo=db(); $page_title='Admin • Pedidos';
$orders=$pdo->query("SELECT id,order_code,customer_name,customer_email,customer_phone,shipping_address,payment_method,status,total,created_at FROM orders ORDER BY id DESC")->fetchAll();
include __DIR__.'/../partials/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Pedidos</h2><a class="btn" href="<?= url('admin/dashboard.php') ?>">← Volver</a></div>
<table class="table"><thead><tr><th>Pedido</th><th>Cliente</th><th>Contacto</th><th>Entrega</th><th>Pago</th><th>Estado</th><th>Total</th><th>Fecha</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($orders as $o): ?><tr>
<td><strong><?= h($o['order_code']) ?></strong></td><td><?= h($o['customer_name']) ?></td><td><?= h($o['customer_email']) ?><br><?= h($o['customer_phone']) ?></td>
<td><?= h($o['shipping_address']) ?></td><td><?= h($o['payment_method']) ?></td><td><?= h(status_label($o['status'])) ?></td><td><?= money($o['total']) ?></td><td><?= h($o['created_at']) ?></td>
<td><form method="post" action="order_update_status.php" class="row" style="gap:6px"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="order_code" value="<?= h($o['order_code']) ?>">
<select class="input" name="status" style="max-width:220px">
<option value="pending" <?= $o['status']=='pending'?'selected':'' ?>>Pendiente</option>
<option value="awaiting_verification" <?= $o['status']=='awaiting_verification'?'selected':'' ?>>Pago en verificación</option>
<option value="paid" <?= $o['status']=='paid'?'selected':'' ?>>Pagado</option>
<option value="preparing" <?= $o['status']=='preparing'?'selected':'' ?>>Preparando pedido</option>
<option value="ready_for_pickup" <?= $o['status']=='ready_for_pickup'?'selected':'' ?>>Listo para recoger</option>
<option value="ready_for_shipment" <?= $o['status']=='ready_for_shipment'?'selected':'' ?>>Listo para envío</option>
<option value="shipped" <?= $o['status']=='shipped'?'selected':'' ?>>Pedido en camino</option>
<option value="delivered" <?= $o['status']=='delivered'?'selected':'' ?>>Pedido entregado</option>
<option value="cancelled" <?= $o['status']=='cancelled'?'selected':'' ?>>Cancelado</option>
</select><button class="btn">Actualizar</button></form></td></tr><?php endforeach; ?></tbody></table>
<?php include __DIR__.'/../partials/footer.php'; ?>