<?php
require_once __DIR__.'/../lib/helpers.php'; require_once __DIR__.'/../lib/cart.php'; require_login(url('cart.php'));
ensure_session(); $method=$_POST['method']??'pickup'; $_SESSION['shipping']['method']=($method==='delivery')?'delivery':'pickup';
header('Location: '.url('cart.php'));
?>