<?php
require_once __DIR__.'/../../lib/helpers.php';
require_once __DIR__.'/../../lib/db.php';
require_admin();
$pdo=db();
$totalProducts=(int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalUnits=(int)$pdo->query('SELECT COALESCE(SUM(stock),0) FROM products')->fetchColumn();
$totalValue=(float)$pdo->query('SELECT COALESCE(SUM(stock*price),0) FROM products')->fetchColumn();
$lowStock=$pdo->query('SELECT sku,name,stock FROM products ORDER BY stock ASC LIMIT 10')->fetchAll();
$outOfStock=$pdo->query('SELECT sku,name FROM products WHERE stock<=0 ORDER BY name')->fetchAll();
$topSellers=$pdo->query('SELECT sku,name,sales_count FROM products ORDER BY sales_count DESC LIMIT 10')->fetchAll();
$page_title='Admin • Reporte de stock';
include __DIR__.'/../partials/header.php';
?>
<div class="row" style="justify-content:space-between"><h2>Reporte de control de stock</h2><a class="btn" href="<?= url('admin/dashboard.php') ?>">← Volver</a></div>
<div class="report-grid" style="margin-top:16px">
  <div class="card"><h3>Total de productos</h3><p style="font-size:26px;font-weight:700;margin:8px 0 0"><?= number_format($totalProducts) ?></p></div>
  <div class="card"><h3>Unidades en inventario</h3><p style="font-size:26px;font-weight:700;margin:8px 0 0"><?= number_format($totalUnits) ?></p></div>
  <div class="card"><h3>Valor estimado del stock</h3><p style="font-size:26px;font-weight:700;margin:8px 0 0"><?= money($totalValue) ?></p></div>
</div>
<div class="row" style="margin-top:24px;align-items:flex-start">
  <div style="flex:1;min-width:280px">
    <div class="card">
      <h3 style="margin-top:0">Productos con menor stock</h3>
      <?php if(!$lowStock): ?>
        <p class="muted">No hay productos registrados.</p>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>SKU</th><th>Producto</th><th>Stock</th></tr></thead>
          <tbody>
          <?php foreach($lowStock as $row): ?>
            <tr>
              <td><?= h($row['sku']) ?></td>
              <td><?= h($row['name']) ?></td>
              <td><?= (int)$row['stock'] ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
    <div class="card" style="margin-top:16px">
      <h3 style="margin-top:0">Productos sin stock</h3>
      <?php if(!$outOfStock): ?>
        <p class="muted">Todos los productos tienen unidades disponibles.</p>
      <?php else: ?>
        <ul style="margin:0;padding-left:18px">
        <?php foreach($outOfStock as $row): ?>
          <li><?= h($row['sku']) ?> · <?= h($row['name']) ?></li>
        <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
  </div>
  <div style="flex:1;min-width:280px">
    <div class="card">
      <h3 style="margin-top:0">Más vendidos</h3>
      <?php if(!$topSellers): ?>
        <p class="muted">Aún no hay ventas registradas.</p>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>SKU</th><th>Producto</th><th>Vendidos</th></tr></thead>
          <tbody>
          <?php foreach($topSellers as $row): ?>
            <tr>
              <td><?= h($row['sku']) ?></td>
              <td><?= h($row['name']) ?></td>
              <td><?= (int)$row['sales_count'] ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php include __DIR__.'/../partials/footer.php'; ?>