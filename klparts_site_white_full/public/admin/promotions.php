<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
$pdo=db(); $page_title='Admin • Promociones';
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['__action']??'')==='create'){
  if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); }
  $name=trim($_POST['name']??''); $desc=trim($_POST['description']??''); $disc=(float)($_POST['discount']??0);
  $image_url=null;
  if(!empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name'])){
    $ext=strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION)); if(!in_array($ext,['jpg','jpeg','png','webp'])) $ext='jpg';
    $fname='promo_'.time().'_'.mt_rand(1000,9999).'.'.$ext; $dest=__DIR__.'/../uploads/'.$fname; if(!is_dir(__DIR__.'/../uploads')) mkdir(__DIR__.'/../uploads',0777,true);
    if(move_uploaded_file($_FILES['image']['tmp_name'],$dest)){ $image_url='uploads/'.$fname; }
  }
  $pdo->prepare("INSERT INTO promotions(name,description,image_url,discount_percent,is_active,created_at) VALUES(?,?,?,?,1,NOW())")->execute([$name,$desc,$image_url,$disc]);
  header('Location: '.url('admin/promotions.php')); exit;
}
$promos=$pdo->query("SELECT * FROM promotions ORDER BY id DESC")->fetchAll();
$products=$pdo->query("SELECT id,sku,name FROM products ORDER BY name")->fetchAll();
include __DIR__.'/../partials/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Promociones</h2><a class="btn" href="<?= url('admin/dashboard.php') ?>">← Volver</a></div>
<form class="card" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="__action" value="create">
<div class="row"><div style="flex:1"><label>Nombre<input class="input" name="name" required></label></div><div style="flex:2"><label>Descripción<textarea class="input" name="description" rows="2"></textarea></label></div><div style="width:180px"><label>Dscto %<input class="input" type="number" step="0.01" name="discount" value="0"></label></div><div style="flex:1"><label>Imagen<input class="input" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></label></div><button class="btn primary" style="height:42px">Crear</button></div></form>
<table class="table" style="margin-top:12px"><thead><tr><th>ID</th><th>Imagen</th><th>Nombre</th><th>Descuento</th><th>Activa</th><th>Items</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($promos as $p): $cnt=$pdo->query("SELECT COUNT(*) c FROM promotion_items WHERE promotion_id=".$p['id'])->fetch()['c']; ?>
<tr>
  <td><?= (int)$p['id'] ?></td>
  <td><?php if($p['image_url']): ?><img src="<?= url($p['image_url']) ?>" style="height:40px"><?php endif; ?></td>
  <td><?= h($p['name']) ?></td>
  <td><?= (float)$p['discount_percent'] ?>%</td>
  <td><?= $p['is_active']?'Sí':'No' ?></td>
  <td><?= (int)$cnt ?></td>
  <td>
    <a class="btn" href="<?= url('admin/promotion_items.php?id='.(int)$p['id']) ?>">Items</a>
    <a class="btn" href="<?= url('admin/promotion_toggle.php?id='.(int)$p['id']) ?>"><?= $p['is_active']?'Desactivar':'Activar' ?></a>
  </td>
</tr>
<?php endforeach; ?></tbody></table>
<?php include __DIR__.'/../partials/footer.php'; ?>