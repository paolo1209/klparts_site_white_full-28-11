<?php
$page_title='Pedido confirmado'; require_once __DIR__.'/../lib/db.php'; require_once __DIR__.'/../lib/helpers.php';
$code=$_GET['code']??''; $paid=isset($_GET['paid']); include __DIR__.'/partials/header.php'; $pdo=db();
$st=$pdo->prepare("SELECT status FROM orders WHERE order_code=?"); $st->execute([$code]); $stt=$st->fetchColumn();
?>
<div class="card">
  <?php if($paid): ?><div class="badge">Pago registrado</div><?php endif; ?>
  <h2>¡Pedido confirmado!</h2>
  <?php if($code): ?><p>Tu N° de pedido es <strong><?= h($code) ?></strong>.</p><?php endif; ?>
  <?php if($stt): ?><p class="muted">Estado actual: <strong><?= h(status_label($stt)) ?></strong></p><?php endif; ?>
  <p><a class="btn" href="<?= url('track.php?code='.urlencode($code)) ?>">Ir a seguimiento</a> <a class="btn" href="<?= url('index.php') ?>">Inicio</a></p>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>