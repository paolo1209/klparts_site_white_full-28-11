<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
$id=(int)($_GET['id']??0); if($id){ $pdo=db(); $pdo->exec("UPDATE promotions SET is_active=1-is_active WHERE id=".(int)$id); }
header('Location: '.url('admin/promotions.php'));
?>