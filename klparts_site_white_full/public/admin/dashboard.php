<?php
require_once __DIR__.'/../../lib/helpers.php'; require_admin(); $page_title='Admin • Dashboard';
include __DIR__.'/../partials/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Dashboard (Admin)</h2><a class="btn" href="<?= url('index.php') ?>">← Ir al sitio</a></div>
<div class="row" style="margin-top:10px">
  <a class="btn" href="<?= url('admin/inventory.php') ?>">Inventario</a>
  <a class="btn" href="<?= url('admin/stock_report.php') ?>">Reporte de stock</a>
  <a class="btn" href="<?= url('admin/categories.php') ?>">Categorías</a>
  <a class="btn" href="<?= url('admin/promotions.php') ?>">Promociones</a>
  <a class="btn" href="<?= url('admin/orders.php') ?>">Pedidos</a>
  <a class="btn" href="<?= url('admin/returns.php') ?>">Devoluciones</a>
  <a class="btn" href="<?= url('admin/payments.php') ?>">Pagos</a>
  <a class="btn" href="<?= url('admin/alerts.php') ?>">Alertas</a>
</div>
<?php include __DIR__.'/../partials/footer.php'; ?>