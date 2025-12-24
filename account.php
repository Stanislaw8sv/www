<?php
require_once __DIR__ . '/includes/functions.php';
requireLogin();
$title = 'Личный кабинет — КомпМаркет';
$u = user();

$st = db()->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$st->execute([(int)$u['id']]);
$orders = $st->fetchAll();

$myReviews = db()->prepare("SELECT r.*, p.name AS product_name FROM reviews r JOIN products p ON p.id=r.product_id WHERE r.user_id=? ORDER BY r.created_at DESC LIMIT 20");
$myReviews->execute([(int)$u['id']]);
$reviews = $myReviews->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / Личный кабинет</div>
      <h1>Личный кабинет</h1>
    </div>
    <div class="actions">
      <a class="btn" href="<?= BASE_URL ?>/logout">Выйти</a>
      <?php if(isAdmin()): ?><a class="btn primary" href="<?= BASE_URL ?>/admin">Админ-панель</a><?php endif; ?>
    </div>
  </div>

  <div class="twoCol">
    <div class="card panel" data-reveal>
      <div style="font-weight:800;font-size:18px">Профиль</div>
      <div class="hr"></div>
      <div style="display:grid;gap:10px">
        <div style="display:flex;justify-content:space-between;gap:10px"><span class="muted">Имя</span><b><?= e((string)$u['name']) ?></b></div>
        <div style="display:flex;justify-content:space-between;gap:10px"><span class="muted">Email</span><b><?= e((string)$u['email']) ?></b></div>
        <div style="display:flex;justify-content:space-between;gap:10px"><span class="muted">Роль</span><span class="pill"><?= e((string)$u['role']) ?></span></div>
      </div>
      <div class="hr"></div>
      <a class="btn" href="<?= BASE_URL ?>/catalog">Перейти в каталог</a>
      <a class="btn primary" href="<?= BASE_URL ?>/cart">Открыть корзину</a>
    </div>

    <div class="card panel" data-reveal>
      <div style="font-weight:800;font-size:18px">Мои заказы</div>
      <div class="hr"></div>
      <?php if(!$orders): ?>
        <div class="alert">Пока нет заказов.</div>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>№</th><th>Дата</th><th>Сумма</th><th>Статус</th></tr></thead>
          <tbody>
            <?php foreach($orders as $o): ?>
              <tr>
                <td><b>#<?= (int)$o['id'] ?></b></td>
                <td class="muted"><?= e((string)$o['created_at']) ?></td>
                <td><?= money((int)$o['total_rub']) ?></td>
                <td><span class="pill"><?= e(orderStatusLabel((string)$o['status'])) ?></span></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>

  <div class="section">
    <div class="sectionTitle">
      <h2>Мои отзывы</h2>
      <span>Последние 20</span>
    </div>
    <div class="card panel" data-reveal>
      <?php if(!$reviews): ?>
        <div class="alert">Вы ещё не оставляли отзывы.</div>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>Товар</th><th>Оценка</th><th>Статус</th><th>Дата</th></tr></thead>
          <tbody>
            <?php foreach($reviews as $r): ?>
              <tr>
                <td><a href="<?= BASE_URL ?>/product?id=<?= (int)$r['product_id'] ?>" style="text-decoration:underline"><?= e((string)$r['product_name']) ?></a></td>
                <td><b><?= (int)$r['rating'] ?>/5</b></td>
                <td><span class="pill"><?= e(reviewStatusLabel((string)$r['status'])) ?></span></td>
                <td class="muted"><?= e((string)$r['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
