<?php
$page_title='Seguimiento'; require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/db.php';
include __DIR__.'/partials/header.php'; $pdo=db(); $code=trim($_GET['code']??''); $order=null;
if($code){ $st=$pdo->prepare('SELECT order_code,status,total,created_at FROM orders WHERE order_code=?'); $st->execute([$code]); $order=$st->fetch(); }
?><h2>Seguimiento de pedido</h2>
<form class="card" method="get" style="max-width:720px">
  <div class="row"><div style="flex:1"><label>N° de pedido<input class="input" name="code" value="<?= h($code) ?>" required></label></div></div>
  <button class="btn primary" style="margin-top:8px">Consultar</button>
</form>
<?php if($code): ?><?php if($order): ?><div class="card" style="margin-top:12px"><h3>Estado: <?= h(status_label($order['status'])) ?></h3><p>Fecha: <?= h($order['created_at']) ?> · Total: <strong><?= money($order['total']) ?></strong></p></div><?php else: ?><div class="alert" style="margin-top:12px">No se encontró el pedido.</div><?php endif; ?><?php endif; ?>
<?php include __DIR__.'/partials/footer.php'; ?>