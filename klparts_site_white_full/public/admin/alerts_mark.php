<?php
require_once __DIR__.'/../../lib/helpers.php'; require_once __DIR__.'/../../lib/db.php'; require_admin(); $id=(int)($_GET['id']??0); if($id){ $pdo=db(); $pdo->exec('UPDATE stock_alerts SET is_read=1 WHERE id='.$id); }
header('Location: '.url('admin/alerts.php')); ?>