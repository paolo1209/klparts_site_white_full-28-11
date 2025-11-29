<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin(); $pdo=db(); $page_title='Admin • Pagos (Yape/Plin)';
$rows=$pdo->query("SELECT order_code,customer_name,customer_email,total,payment_method,payment_code3,status,created_at FROM orders WHERE payment_method='Yape/Plin' ORDER BY id DESC")->fetchAll();
include __DIR__.'/../partials/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Pagos</h2><a class="btn" href="<?= url('admin/dashboard.php') ?>">← Volver</a></div>
<table class="table"><thead><tr><th>Pedido</th><th>Cliente</th><th>Método</th><th>Importe</th><th>Código 3 díg.</th><th>Estado</th><th>Fecha</th><th>Acción</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr>
<td><strong><?= h($r['order_code']) ?></strong></td><td><?= h($r['customer_name']) ?><br><span class="muted"><?= h($r['customer_email']) ?></span></td><td><?= h($r['payment_method']) ?></td>
<td><?= money($r['total']) ?></td><td><?= h($r['payment_code3']??'-') ?></td><td><?= h(status_label($r['status'])) ?></td><td><?= h($r['created_at']) ?></td>
<td><?php if($r['status']==='awaiting_verification'): ?><form method="post" action="payment_verify.php"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="order_code" value="<?= h($r['order_code']) ?>"><button class="btn primary">Verificar pago</button></form><?php else: ?><span class="muted">—</span><?php endif; ?></td>
</tr><?php endforeach; ?></tbody></table>
<?php include __DIR__.'/../partials/footer.php'; ?>