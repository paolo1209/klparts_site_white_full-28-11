<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin(); $id=(int)($_GET['id']??0); if($id){ $pdo=db(); $pdo->exec('DELETE FROM stock_alerts WHERE id='.$id); }
header('Location: '.url('admin/alerts.php')); ?>