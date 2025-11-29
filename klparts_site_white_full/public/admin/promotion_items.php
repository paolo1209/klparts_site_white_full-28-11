<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
$pdo=db(); $id=(int)($_GET['id']??0); $promo=$pdo->prepare("SELECT * FROM promotions WHERE id=?"); $promo->execute([$id]); $p=$promo->fetch(); if(!$p){ header('Location: '.url('admin/promotions.php')); exit; }
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); }
  $pid=(int)($_POST['product_id']??0); $qty=max(1,(int)($_POST['qty']??1));
  if($pid>0){ $pdo->prepare("INSERT INTO promotion_items(promotion_id,product_id,qty) VALUES(?,?,?)")->execute([$id,$pid,$qty]); }
  header('Location: '.url('admin/promotion_items.php?id='.$id)); exit;
}
$items=$pdo->prepare("SELECT pi.id, pi.qty, pr.sku, pr.name FROM promotion_items pi JOIN products pr ON pr.id=pi.product_id WHERE pi.promotion_id=?"); $items->execute([$id]); $rows=$items->fetchAll();
$products=$pdo->query("SELECT id,sku,name FROM products ORDER BY name")->fetchAll();
$page_title='Admin • Promoción items'; include __DIR__.'/../partials/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Items de promoción: <?= h($p['name']) ?></h2><a class="btn" href="<?= url('admin/promotions.php') ?>">← Volver</a></div>
<form class="card" method="post"><input type="hidden" name="csrf" value="<?= csrf_token() ?>">
<div class="row"><div style="flex:2"><label>Producto<select class="input" name="product_id" required><?php foreach($products as $pr): ?><option value="<?= (int)$pr['id'] ?>"><?= h($pr['sku'].' · '.$pr['name']) ?></option><?php endforeach; ?></select></label></div><div style="width:120px"><label>Cant.<input class="input" type="number" name="qty" value="1" min="1"></label></div><button class="btn primary" style="height:42px">Añadir</button></div>
</form>
<table class="table" style="margin-top:12px"><thead><tr><th>SKU</th><th>Producto</th><th>Cant.</th><th>Acción</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= h($r['sku']) ?></td><td><?= h($r['name']) ?></td><td><?= (int)$r['qty'] ?></td>
<td><a class="btn" href="<?= url('admin/promotion_remove_item.php?id='.(int)$r['id'].'&pid='.$id) ?>" onclick="return confirm('Quitar item?')">Quitar</a></td></tr><?php endforeach; ?></tbody></table>
<?php include __DIR__.'/../partials/footer.php'; ?>