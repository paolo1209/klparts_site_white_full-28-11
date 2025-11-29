<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
$page_title='Admin • Inventario'; $pdo=db();
if($_SERVER['REQUEST_METHOD']==='POST'){
  if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); }
  $sku=trim($_POST['sku']??''); $name=trim($_POST['name']??''); $price=(float)($_POST['price']??0); $stock=(int)($_POST['stock']??0); $brand=trim($_POST['brand']??'');
  $cat=($_POST['category_id']??'')!==''?(int)$_POST['category_id']:null; $image_url=null;
  if(!empty($_FILES['image']['name']) && is_uploaded_file($_FILES['image']['tmp_name'])){
    $ext=strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION)); if(!in_array($ext,['jpg','jpeg','png','webp'])) $ext='jpg';
    $fname='p_'.time().'_'.mt_rand(1000,9999).'.'.$ext; $dest=__DIR__.'/../uploads/'.$fname; if(!is_dir(__DIR__.'/../uploads')) mkdir(__DIR__.'/../uploads',0777,true);
    if(move_uploaded_file($_FILES['image']['tmp_name'],$dest)){ $image_url='uploads/'.$fname; }
  }
  $pdo->prepare('INSERT INTO products(sku,name,price,stock,brand,category_id,image_url,created_at) VALUES (?,?,?,?,?,?,?,NOW())')->execute([$sku,$name,$price,$stock,$brand,$cat,$image_url]);
  header('Location: '.url('admin/inventory.php')); exit;
}
$cats=$pdo->query('SELECT id,name FROM categories ORDER BY name')->fetchAll();
$rows=$pdo->query('SELECT p.*,c.name as category FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY p.id DESC')->fetchAll();
include __DIR__.'/../partials/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Inventario</h2><a class="btn" href="<?= url('admin/dashboard.php') ?>">← Volver</a></div>
<form class="card" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= csrf_token() ?>">
<div class="row"><div style="flex:1"><label>SKU<input class="input" name="sku" required></label></div><div style="flex:2"><label>Nombre<input class="input" name="name" required></label></div>
<div style="width:140px"><label>Precio<input class="input" type="number" step="0.01" name="price" required></label></div><div style="width:120px"><label>Stock<input class="input" type="number" name="stock" required></label></div></div>
<div class="row" style="margin-top:8px"><div style="flex:1"><label>Marca<input class="input" name="brand"></label></div>
<div style="width:260px"><label>Categoría<select class="input" name="category_id"><option value="">Sin categoría</option><?php foreach($cats as $c): ?><option value="<?= (int)$c['id'] ?>"><?= h($c['name']) ?></option><?php endforeach; ?></select></label></div>
<div style="flex:1"><label>Imagen<input class="input" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"></label></div><button class="btn primary" style="height:42px">Agregar</button></div></form>
<table class="table" style="margin-top:12px"><thead><tr><th>ID</th><th>SKU</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Marca</th><th>Categoría</th><th>Imagen</th><th>Acciones</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= (int)$r['id'] ?></td><td><?= h($r['sku']) ?></td><td><?= h($r['name']) ?></td><td><?= money($r['price']) ?></td><td><?= (int)$r['stock'] ?></td>
<td><?= h($r['brand']) ?></td><td><?= h($r['category']??'-') ?></td><td><?php if(!empty($r['image_url'])): ?><img src="<?= url($r['image_url']) ?>" style="height:34px"><?php endif; ?></td>
<td><form method="post" action="product_delete.php" onsubmit="return confirm('Eliminar producto?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="btn">Eliminar</button></form></td></tr><?php endforeach; ?></tbody></table>
<?php include __DIR__.'/../partials/footer.php'; ?>