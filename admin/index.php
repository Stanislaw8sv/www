<?php
require_once __DIR__ . '/../includes/functions.php';
requireAdmin();
$title = 'Админ-панель — КомпМаркет';
require_once __DIR__ . '/_header.php';

$counts = [
  'products' => (int)db()->query("SELECT COUNT(*) c FROM products")->fetch()['c'],
  'reviews_pending' => (int)db()->query("SELECT COUNT(*) c FROM reviews WHERE status='pending'")->fetch()['c'],
  'orders' => (int)db()->query("SELECT COUNT(*) c FROM orders")->fetch()['c'],
];
$latestOrders = db()->query("SELECT id,total_rub,status,created_at FROM orders ORDER BY created_at DESC LIMIT 8")->fetchAll();
$latestReviews = db()->query("SELECT r.id, r.rating, r.status, r.created_at, p.name AS product_name, u.name AS user_name FROM reviews r JOIN products p ON p.id=r.product_id JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC LIMIT 8")->fetchAll();
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / Админ-панель</div>
      <h1>Админ-панель</h1>
    </div>
    <div class="actions">
      <a class="btn primary" href="<?= BASE_URL ?>/admin/products">Управление товарами</a>
    </div>
  </div>

  <div class="grid" style="grid-template-columns:repeat(3,1fr)">
    <div class="card panel" data-reveal>
      <div class="muted">Товары</div>
      <div style="font-size:34px;font-weight:900;margin-top:6px"><?= $counts['products'] ?></div>
      <div class="hr"></div>
      <a class="btn" href="<?= BASE_URL ?>/admin/products">Открыть</a>
    </div>
    <div class="card panel" data-reveal>
      <div class="muted">Отзывы на модерации</div>
      <div style="font-size:34px;font-weight:900;margin-top:6px"><?= $counts['reviews_pending'] ?></div>
      <div class="hr"></div>
      <a class="btn" href="<?= BASE_URL ?>/admin/reviews">Открыть</a>
    </div>
    <div class="card panel" data-reveal>
      <div class="muted">Заказы</div>
      <div style="font-size:34px;font-weight:900;margin-top:6px"><?= $counts['orders'] ?></div>
      <div class="hr"></div>
      <a class="btn" href="<?= BASE_URL ?>/admin/orders">Открыть</a>
    </div>
  </div>

  <div class="section">
    <div class="sectionTitle">
      <h2>Последние заказы</h2>
      <span>8 последних</span>
    </div>
    <div class="card panel" data-reveal>
      <?php if(!$latestOrders): ?>
        <div class="alert">Пока нет заказов.</div>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>№</th><th>Дата</th><th>Сумма</th><th>Статус</th></tr></thead>
          <tbody>
            <?php foreach($latestOrders as $o): ?>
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
      <h2>Последние отзывы</h2>
      <span>8 последних</span>
    </div>
    <div class="card panel" data-reveal>
      <?php if(!$latestReviews): ?>
        <div class="alert">Пока нет отзывов.</div>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>Товар</th><th>Пользователь</th><th>Оценка</th><th>Статус</th><th>Дата</th></tr></thead>
          <tbody>
            <?php foreach($latestReviews as $r): ?>
              <tr>
                <td><?= e((string)$r['product_name']) ?></td>
                <td><?= e((string)$r['user_name']) ?></td>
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
<?php require_once __DIR__ . '/_footer.php'; ?>
