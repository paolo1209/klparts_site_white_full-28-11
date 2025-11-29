<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin(); $pdo=db(); $page_title='Admin • Categorías';
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['__action']??'')==='create'){
  if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); }
  $name=trim($_POST['name']??''); $slug=trim($_POST['slug']??''); if($name!==''){ $pdo->prepare('INSERT INTO categories(name,slug) VALUES(?,?)')->execute([$name,$slug?:null]); }
  header('Location: '.url('admin/categories.php')); exit;
}
$rows=$pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
include __DIR__.'/../partials/header.php'; ?>
<div class="row" style="justify-content:space-between"><h2>Categorías</h2><a class="btn" href="<?= url('admin/dashboard.php') ?>">← Volver</a></div>
<form class="card" method="post" style="max-width:560px"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="__action" value="create">
<label>Nombre<input class="input" name="name" required></label><label>Slug (opcional)<input class="input" name="slug"></label><button class="btn primary" style="margin-top:8px">Agregar</button></form>
<table class="table" style="margin-top:12px"><thead><tr><th>ID</th><th>Nombre</th><th>Slug</th></tr></thead><tbody>
<?php foreach($rows as $c): ?><tr><td><?= (int)$c['id'] ?></td><td><?= h($c['name']) ?></td><td><?= h($c['slug']) ?></td></tr><?php endforeach; ?></tbody></table>
<?php include __DIR__.'/../partials/footer.php'; ?>