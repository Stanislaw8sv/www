<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function money(int $rub): string { return number_format($rub, 0, '.', ' ') . ' ₽'; }

function isLogged(): bool { return !empty($_SESSION['user']); }

function user(): ?array { return $_SESSION['user'] ?? null; }

function isAdmin(): bool { return !empty($_SESSION['user']) && (($_SESSION['user']['role'] ?? '') === 'admin'); }

function redirect(string $path): never {
  header('Location: ' . BASE_URL . $path);
  exit;
}

function flashSet(string $type, string $msg): void {
  $_SESSION['flash'] = ['type'=>$type,'msg'=>$msg];
}

function flashGet(): ?array {
  $f = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);
  return $f;
}

function cartCount(): int {
  $c = $_SESSION['cart'] ?? [];
  $n = 0;
  foreach($c as $qty) $n += (int)$qty;
  return $n;
}

function cartItems(): array {
  $cart = $_SESSION['cart'] ?? [];
  if(!$cart) return [];
  $ids = array_keys($cart);
  $in = implode(',', array_fill(0, count($ids), '?'));
  $st = db()->prepare("SELECT * FROM products WHERE is_active=1 AND id IN ($in)");
  $st->execute($ids);
  $products = $st->fetchAll();
  $by = [];
  foreach($products as $p) $by[(int)$p['id']] = $p;
  $items = [];
  foreach($cart as $id=>$qty){
    $id = (int)$id;
    if(!isset($by[$id])) continue;
    $p = $by[$id];
    $items[] = [
      'id'=>$id,
      'name'=>$p['name'],
      'price'=>(int)$p['price_rub'],
      'image'=>$p['image'] ?: 'placeholder.svg',
      'qty'=>(int)$qty,
      'stock'=>(int)$p['stock_qty'],
      'category'=>$p['category']
    ];
  }
  return $items;
}

function cartTotal(): int {
  $t = 0;
  foreach(cartItems() as $it) $t += $it['price'] * $it['qty'];
  return $t;
}

function requireLogin(): void {
  if(!isLogged()){
    flashSet('err','Войдите в аккаунт, чтобы продолжить');
    redirect('/login');
  }
}

function requireAdmin(): void {
  if(!isAdmin()){
    http_response_code(403);
    echo 'Доступ запрещён';
    exit;
  }
}

function saveUploadedProductImage(array $file): ?string {
  if(empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return null;
  $name = (string)$file['name'];
  $tmp = (string)$file['tmp_name'];
  $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
  $allowed = ['jpg','jpeg','png','webp','gif','svg'];
  if(!in_array($ext, $allowed, true)) return null;
  $raw = file_get_contents($tmp);
  if($raw === false) return null;
  $hash = substr(hash('sha256', $raw . microtime(true)), 0, 18);
  $fname = $hash . '.' . $ext;
  if(!is_dir(UPLOAD_DIR_PRODUCTS)) mkdir(UPLOAD_DIR_PRODUCTS, 0777, true);
  $dest = UPLOAD_DIR_PRODUCTS . '/' . $fname;
  if(!move_uploaded_file($tmp, $dest)) return null;
  return $fname;
}

function orderStatusLabel(string $s): string {
  return match($s){
    'new' => 'Новый',
    'processing' => 'В обработке',
    'shipped' => 'Отправлен',
    'done' => 'Завершён',
    'canceled' => 'Отменён',
    default => $s
  };
}

function reviewStatusLabel(string $s): string {
  return match($s){
    'pending' => 'Обработка',
    'approved' => 'Одобрен',
    'rejected' => 'Отклонён',
    default => $s
  };
}