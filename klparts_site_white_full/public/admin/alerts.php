<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
$pdo=db(); $page_title='Admin • Alertas de stock';
$rows=$pdo->query("SELECT s.id, s.product_id, s.created_at, s.is_read, p.sku, p.name, p.stock FROM stock_alerts s JOIN products p ON p.id=s.product_id ORDER BY s.id DESC")->fetchAll();
include __DIR__.'/../partials/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Alertas de stock</h2><a class="btn" href="<?= url('admin/dashboard.php') ?>">← Volver</a></div>
<table class="table"><thead><tr><th>Producto</th><th>Stock</th><th>Fecha</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr>
<td><?= h($r['sku'].' · '.$r['name']) ?></td><td><?= (int)$r['stock'] ?></td><td><?= h($r['created_at']) ?></td><td><?= $r['is_read']?'Leída':'Nueva' ?></td>
<td>
  <?php if(!$r['is_read']): ?><a class="btn" href="<?= url('admin/alerts_mark.php?id='.(int)$r['id']) ?>">Marcar leída</a><?php endif; ?>
  <a class="btn" href="<?= url('admin/alerts_delete.php?id='.(int)$r['id']) ?>" onclick="return confirm('Eliminar notificación?')">Eliminar</a>
</td></tr><?php endforeach; ?></tbody></table>
<?php include __DIR__.'/../partials/footer.php'; ?>