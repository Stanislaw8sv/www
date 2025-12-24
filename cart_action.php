<?php
require_once __DIR__ . '/includes/functions.php';
$action = (string)($_POST['action'] ?? '');
$id = (int)($_POST['id'] ?? 0);
if($id<=0) redirect('/cart');

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if($action === 'add'){
  $_SESSION['cart'][$id] = (int)($_SESSION['cart'][$id] ?? 0) + 1;
  flashSet('ok','Товар добавлен в корзину');
  $back = (string)($_SERVER['HTTP_REFERER'] ?? (BASE_URL . '/cart'));
  header('Location: ' . $back);
  exit;
}
if($action === 'set'){
  $qty = max(0, (int)($_POST['qty'] ?? 0));
  if($qty===0) unset($_SESSION['cart'][$id]);
  else $_SESSION['cart'][$id] = $qty;
  redirect('/cart');
}
if($action === 'remove'){
  unset($_SESSION['cart'][$id]);
  redirect('/cart');
}
redirect('/cart');
