<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
if(!csrf_check($_POST['csrf']??'')){ die('CSRF'); } $id=(int)($_POST['id']??0);
if($id>0){ $pdo=db(); try{$pdo->prepare('DELETE FROM products WHERE id=?')->execute([$id]);}catch(Exception $e){ ensure_session(); $_SESSION['flash']='No se pudo eliminar.'; } }
header('Location: '.url('admin/inventory.php'));
?>