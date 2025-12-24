<?php
require_once __DIR__ . '/includes/functions.php';
$title = 'Корзина — КомпМаркет';
$items = cartItems();
require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / Корзина</div>
      <h1>Корзина</h1>
    </div>
  </div>

  <?php if(!$items): ?>
    <div class="card panel" data-reveal>
      <div class="alert">Корзина пустая. Перейдите в <a href="<?= BASE_URL ?>/catalog" style="text-decoration:underline">каталог</a>.</div>
    </div>
  <?php else: ?>
    <div class="twoCol">
      <div class="card panel" data-reveal>
        <table class="table">
          <thead>
            <tr>
              <th>Товар</th>
              <th>Цена</th>
              <th>Кол-во</th>
              <th>Сумма</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($items as $it): $img = $it['image'] ?: 'placeholder.svg'; ?>
              <tr>
                <td>
                  <div style="display:flex;gap:12px;align-items:center">
                    <div style="width:68px;height:52px;border-radius:12px;overflow:hidden;background:#f3f4f6;border:1px solid var(--line)">
                      <img style="width:100%;height:100%;object-fit:cover" src="<?= ($img==='placeholder.svg') ? BASE_URL.'/assets/img/placeholder.svg' : UPLOAD_URL_PRODUCTS.'/'.e($img) ?>" alt="<?= e($it['name']) ?>">
                    </div>
                    <div>
                      <div style="font-weight:700"><a href="<?= BASE_URL ?>/product?id=<?= (int)$it['id'] ?>"><?= e($it['name']) ?></a></div>
                      <div class="muted" style="font-size:13px"><?= e($it['category']) ?></div>
                    </div>
                  </div>
                </td>
                <td><?= money((int)$it['price']) ?></td>
                <td>
                  <form action="<?= BASE_URL ?>/cart_action" method="post" style="display:flex;gap:8px;align-items:center">
                    <input type="hidden" name="action" value="set">
                    <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                    <input name="qty" type="number" min="0" max="99" value="<?= (int)$it['qty'] ?>" style="width:92px">
                    <button class="btn" type="submit">Обновить</button>
                  </form>
                </td>
                <td><b><?= money((int)$it['price']*(int)$it['qty']) ?></b></td>
                <td>
                  <form action="<?= BASE_URL ?>/cart_action" method="post">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                    <button class="btn danger" type="submit">Удалить</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="card panel" data-reveal>
        <div style="font-weight:800;font-size:18px">Итого</div>
        <div class="hr"></div>
        <div style="display:grid;gap:10px">
          <div style="display:flex;align-items:center;justify-content:space-between">
            <span class="muted">Товары</span><b><?= cartCount() ?> шт.</b>
          </div>
          <div style="display:flex;align-items:center;justify-content:space-between">
            <span class="muted">Сумма</span><b style="font-size:22px"><?= money(cartTotal()) ?></b>
          </div>
        </div>
        <div class="hr"></div>
        <a class="btn primary" style="width:100%" href="<?= BASE_URL ?>/checkout">Перейти к оформлению</a>
        <a class="btn" style="width:100%;margin-top:10px" href="<?= BASE_URL ?>/catalog">Продолжить покупки</a>
      </div>
    </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
