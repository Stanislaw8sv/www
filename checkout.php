<?php
require_once __DIR__ . '/includes/functions.php';
$title = 'Оформление заказа — КомпМаркет';
$items = cartItems();
if(!$items){
  flashSet('err','Корзина пустая');
  redirect('/cart');
}

if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim((string)($_POST['name'] ?? ''));
  $phone = trim((string)($_POST['phone'] ?? ''));
  $address = trim((string)($_POST['address'] ?? ''));
  $pay = trim((string)($_POST['pay'] ?? 'card'));
  if($name==='' || $phone==='' || $address===''){
    flashSet('err','Заполните имя, телефон и адрес');
    redirect('/checkout');
  }
  $pdo = db();
  $pdo->beginTransaction();
  try{
    $userId = isLogged() ? (int)user()['id'] : null;
    $total = cartTotal();
    $st = $pdo->prepare("INSERT INTO orders (user_id,customer_name,phone,address,payment_method,total_rub,status,created_at) VALUES (?,?,?,?,?,?,?,NOW())");
    $st->execute([$userId,$name,$phone,$address,$pay,$total,'new']);
    $orderId = (int)$pdo->lastInsertId();
    $stItem = $pdo->prepare("INSERT INTO order_items (order_id,product_id,price_rub,qty) VALUES (?,?,?,?)");
    $stStock = $pdo->prepare("UPDATE products SET stock_qty = GREATEST(stock_qty-?,0) WHERE id=?");
    foreach($items as $it){
      $stItem->execute([$orderId,(int)$it['id'],(int)$it['price'],(int)$it['qty']]);
      $stStock->execute([(int)$it['qty'],(int)$it['id']]);
    }
    $pdo->commit();
    $_SESSION['cart'] = [];
    flashSet('ok','Заказ оформлен. Номер: #' . $orderId);
    redirect('/account');
  }catch(Throwable $e){
    $pdo->rollBack();
    flashSet('err','Не удалось оформить заказ');
    redirect('/checkout');
  }
}

require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / <a href="<?= BASE_URL ?>/cart">Корзина</a> / Оформление</div>
      <h1>Оформление заказа</h1>
    </div>
  </div>

  <div class="twoCol">
    <div class="card panel" data-reveal>
      <form class="form" method="post">
        <div class="row">
          <div class="field">
            <label>Имя</label>
            <input name="name" required value="<?= isLogged()? e((string)user()['name']) : '' ?>" placeholder="Иван">
          </div>
          <div class="field">
            <label>Телефон</label>
            <input name="phone" required placeholder="+7 (___) ___‑__‑__">
          </div>
        </div>
        <div class="field">
          <label>Адрес доставки</label>
          <input name="address" required placeholder="Город, улица, дом, квартира">
        </div>
        <div class="field">
          <label>Оплата</label>
          <select name="pay">
            <option value="card">Картой онлайн</option>
            <option value="cash">Наличными при получении</option>
          </select>
        </div>
        <button class="btn primary" type="submit">Подтвердить заказ</button>
        <?php if(!isLogged()): ?>
          <div class="alert" style="margin:0">Можно оформить без аккаунта. Для истории заказов удобнее <a href="<?= BASE_URL ?>/login" style="text-decoration:underline">войти</a>.</div>
        <?php endif; ?>
      </form>
    </div>

    <div class="card panel" data-reveal>
      <div style="font-weight:800;font-size:18px">Состав заказа</div>
      <div class="hr"></div>
      <div style="display:grid;gap:10px">
        <?php foreach($items as $it): ?>
          <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
            <div>
              <div style="font-weight:700"><?= e($it['name']) ?></div>
              <div class="muted" style="font-size:13px"><?= (int)$it['qty'] ?> × <?= money((int)$it['price']) ?></div>
            </div>
            <b><?= money((int)$it['qty']*(int)$it['price']) ?></b>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="hr"></div>
      <div style="display:flex;align-items:center;justify-content:space-between">
        <span class="muted">Итого</span>
        <b style="font-size:22px"><?= money(cartTotal()) ?></b>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
