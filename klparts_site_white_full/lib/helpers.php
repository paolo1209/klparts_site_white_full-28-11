<?php
require_once __DIR__.'/../.env.php';
require_once __DIR__.'/db.php';
function url($path=''){return APP_BASE_URL.($path?'/'.ltrim($path,'/'):'');}
function h($s){return htmlspecialchars($s??'',ENT_QUOTES,'UTF-8');}
function money($v){return 'S/ '.number_format((float)$v,2);}
function wa_link($t){return 'https://wa.me/'.WHATSAPP_BUSINESS.'?text='.urlencode($t);}
function ensure_session(){if(session_status()!==PHP_SESSION_ACTIVE) session_start();}
function csrf_token(){ensure_session(); if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(16)); return $_SESSION['csrf'];}
function csrf_check($t){ensure_session(); return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'],$t??'');}
function current_user(){ensure_session(); return $_SESSION['user']??null;}
function is_admin(){ $u=current_user(); return $u && ($u['role']??'')==='admin';}
function require_login($r=''){ if(!current_user()){ $rt=$r?:($_SERVER['REQUEST_URI']??'/'); header('Location: '.url('auth/login.php?return='.urlencode($rt))); exit; } }
function require_admin(){ if(!is_admin()){ header('Location: '.url('auth/login.php')); exit; } }
function status_label($s){
  $map=[
    'pending'=>'Pendiente','awaiting_verification'=>'Pago en verificación','paid'=>'Pagado',
    'preparing'=>'Preparando pedido','ready_for_pickup'=>'Listo para recoger','ready_for_shipment'=>'Listo para envío',
    'shipped'=>'Pedido en camino','delivered'=>'Pedido entregado','cancelled'=>'Cancelado'
  ]; return $map[$s]??$s;
}

function ensure_returns_schema(){
  static $done=false;
  if($done) return;
  $pdo=db();
  try{
    $pdo->exec("ALTER TABLE orders ADD COLUMN user_id INT NULL");
  }catch(Exception $e){}
  try{
    $pdo->exec("ALTER TABLE orders ADD CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL");
  }catch(Exception $e){}
  try{
    $pdo->exec("CREATE TABLE IF NOT EXISTS order_returns(
      id INT AUTO_INCREMENT PRIMARY KEY,
      order_id INT NOT NULL,
      user_id INT NULL,
      reason TEXT,
      status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
      requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      resolved_at DATETIME NULL,
      FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
      FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
  }catch(Exception $e){}
  $done=true;
}

function return_status_label($s){
  $map=[
    'pending'=>'En revisión',
    'approved'=>'Procede',
    'rejected'=>'No procede'
  ]; return $map[$s]??$s;
}

function return_status_badge_class($s){
  if($s==='approved') return 'badge-success';
  if($s==='rejected') return 'badge-danger';
  return 'badge-warning';
}
?>

