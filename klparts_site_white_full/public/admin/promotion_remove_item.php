<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin();
$id=(int)($_GET['id']??0); $pid=(int)($_GET['pid']??0); if($id){ $pdo=db(); $pdo->prepare("DELETE FROM promotion_items WHERE id=?")->execute([$id]); }
header('Location: '.url('admin/promotion_items.php?id='.$pid));
?>