<?php
require_once __DIR__.'/../../lib/helpers.php';
require_once __DIR__.'/../../lib/cart.php';
require_once __DIR__.'/../../lib/db.php';
$u=current_user();
$pdo=db();
$bellCount=0;
$returnCount=0;
if($u && $u['role']==='admin'){
  ensure_returns_schema();
  try{
    $pdo->exec("INSERT INTO stock_alerts(product_id, created_at, is_read)
      SELECT p.id, NOW(), 0 FROM products p
      LEFT JOIN stock_alerts s ON s.product_id=p.id AND s.is_read=0
      WHERE p.stock<10 AND s.id IS NULL");
  }catch(Exception $e){}
  $bellCount=(int)$pdo->query("SELECT COUNT(*) FROM stock_alerts WHERE is_read=0")->fetchColumn();
  try{
    $returnCount=(int)$pdo->query("SELECT COUNT(*) FROM order_returns WHERE status='pending'")->fetchColumn();
  }catch(Exception $e){$returnCount=0;}
}elseif($u){
  ensure_returns_schema();
}
?>
<!doctype html><html lang="es"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($page_title??'KLParts') ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="<?= url('assets/styles.css') ?>">
</head><body>
<div class="background-ornaments" aria-hidden="true"></div>
<div class="topbar text-white">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span>Lima Norte · <?= h(COMPANY_PHONE) ?></span>
    <span>RUC: <?= h(COMPANY_RUC) ?></span>
  </div>
</div>
<nav class="nav navbar navbar-expand-lg navbar-light glass-nav">
  <div class="container">
    <a href="<?= url('index.php') ?>" class="navbar-brand brand">
      <img src="<?= url('assets/logo.png') ?>" alt="KLParts" class="brand-logo">
      <span class="brand-text">KLParts</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navlinks navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="<?= url('index.php') ?>">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('index.php#quienessomos') ?>">¿Quiénes somos?</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('index.php#politicas') ?>">Políticas</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= url('track.php') ?>">Seguimiento</a></li>
        <?php if($u && $u['role']==='admin'): ?>
          <li class="nav-item"><a class="nav-link" href="<?= url('admin/dashboard.php') ?>"><strong>Admin</strong></a></li>
          <li class="nav-item"><a class="nav-link bell" href="<?= url('admin/returns.php') ?>" title="Devoluciones">↩️<?php if($returnCount>0): ?><span class="dot"><?= $returnCount ?></span><?php endif; ?></a></li>
          <li class="nav-item"><a class="nav-link bell" href="<?= url('admin/alerts.php') ?>" title="Alertas de stock">🔔<?php if($bellCount>0): ?><span class="dot"><?= $bellCount ?></span><?php endif; ?></a></li>
        <?php endif; ?>
      </ul>
      <div class="header-actions d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2">
        <?php if($u): ?>
          <?php if($u['role']!=='admin'): ?>
            <?php $cc=cart_count(); ?>
            <a class="btn" href="<?= url('my_orders.php') ?>">Mis pedidos</a>
            <a class="btn" href="<?= url('cart.php') ?>" style="position:relative">🛒 Carrito
              <?php if($cc>0): ?><span style="position:absolute;top:-6px;right:-6px;background:#ef4444;color:#fff;border-radius:999px;padding:0 6px;font-size:12px;line-height:18px;min-width:18px;text-align:center"><?= $cc ?></span><?php endif; ?>
            </a>
          <?php endif; ?>
          <span class="muted">Hola, <?= h($u['name']) ?></span>
          <a class="btn" href="<?= url('auth/logout.php') ?>">Salir</a>
        <?php else: ?>
          <a class="btn" href="<?= url('auth/login.php') ?>">Ingresar</a>
          <a class="btn primary" href="<?= url('auth/register.php') ?>">Crear cuenta</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container page py-4">
<a class="float-wa" href="<?= h(wa_link('Hola, quisiera una cotización.')) ?>">WhatsApp</a>