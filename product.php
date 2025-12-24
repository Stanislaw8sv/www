<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare("SELECT * FROM products WHERE id=? AND is_active=1 LIMIT 1");
$st->execute([$id]);
$p = $st->fetch();
if(!$p){
  http_response_code(404);
  require_once __DIR__ . '/404.php';
  exit;
}

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['review_text'])){
  requireLogin();
  $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
  $text = trim((string)($_POST['review_text'] ?? ''));
  if(mb_strlen($text) < 5){
    flashSet('err','Отзыв слишком короткий');
    redirect('/product?id=' . $id);
  }
  $st = db()->prepare("INSERT INTO reviews (product_id,user_id,rating,text,status,created_at) VALUES (?,?,?,?,?,NOW())");
  $st->execute([$id,(int)user()['id'],$rating,$text,'pending']);
  flashSet('ok','Отзыв отправлен на модерацию');
  redirect('/product?id=' . $id);
}

$st = db()->prepare("SELECT r.*, u.name AS user_name FROM reviews r JOIN users u ON u.id=r.user_id WHERE r.product_id=? AND r.status='approved' ORDER BY r.created_at DESC");
$st->execute([$id]);
$reviews = $st->fetchAll();

$avg = null;
if($reviews){
  $sum = 0;
  foreach($reviews as $r) $sum += (int)$r['rating'];
  $avg = round($sum / count($reviews), 1);
}

$title = e($p['name']) . ' — КомпМаркет';
require_once __DIR__ . '/includes/header.php';
$img = $p['image'] ?: 'placeholder.svg';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / <a href="<?= BASE_URL ?>/catalog">Каталог</a> / Товар</div>
      <h1><?= e($p['name']) ?></h1>
    </div>
  </div>

  <div class="twoCol">
    <div class="card panel" data-reveal>
      <div class="thumb" style="border-radius:16px;overflow:hidden;margin-bottom:14px">
        <img src="<?= ($img==='placeholder.svg') ? BASE_URL.'/assets/img/placeholder.svg' : UPLOAD_URL_PRODUCTS.'/'.e($img) ?>" alt="<?= e($p['name']) ?>">
      </div>
      <div class="pills" style="margin-bottom:12px">
        <span class="pill active"><?= e($p['category']) ?></span>
        <span class="pill"><?= (int)$p['stock_qty'] ?> шт. в наличии</span>
        <?php if($avg!==null): ?><span class="pill">Рейтинг: <?= e((string)$avg) ?>/5</span><?php endif; ?>
      </div>
      <div class="muted" style="white-space:pre-wrap"><?= e((string)$p['description']) ?></div>
      <div class="hr"></div>
      <div class="meta" style="display:flex;align-items:center;justify-content:space-between;gap:12px">
        <div class="price" style="font-size:24px"><?= money((int)$p['price_rub']) ?></div>
        <form action="<?= BASE_URL ?>/cart_action" method="post">
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <input type="hidden" name="action" value="add">
          <button class="btn primary" data-add data-name="<?= e($p['name']) ?>" type="submit">Добавить в корзину</button>
        </form>
      </div>
    </div>

    <div class="card panel" data-reveal>
      <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
        <div style="font-weight:800;font-size:18px">Отзывы</div>
        <div class="muted"><?= count($reviews) ?> шт.</div>
      </div>
      <div class="hr"></div>

      <?php if($reviews): ?>
        <div style="display:grid;gap:12px">
          <?php foreach($reviews as $r): ?>
            <div style="border:1px solid var(--line);border-radius:14px;padding:12px;background:#f8fafc">
              <div style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                <div style="font-weight:700"><?= e((string)$r['user_name']) ?></div>
                <div class="pill"><?= (int)$r['rating'] ?>/5</div>
              </div>
              <div class="muted" style="margin-top:8px;white-space:pre-wrap"><?= e((string)$r['text']) ?></div>
              <div class="muted" style="font-size:12px;margin-top:8px"><?= e((string)$r['created_at']) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="alert">Пока нет отзывов.</div>
      <?php endif; ?>

      <div class="hr"></div>

      <?php if(isLogged()): ?>
        <form class="form" method="post" action="<?= BASE_URL ?>/product?id=<?= (int)$p['id'] ?>">
          <div class="row">
            <div class="field">
              <label>Оценка</label>
              <select name="rating">
                <option value="5">5 — отлично</option>
                <option value="4">4 — хорошо</option>
                <option value="3">3 — нормально</option>
                <option value="2">2 — плохо</option>
                <option value="1">1 — ужасно</option>
              </select>
            </div>
          </div>
          <div class="field">
            <label>Текст отзыва</label>
            <textarea name="review_text" required></textarea>
          </div>
          <button class="btn primary" type="submit">Оставить отзыв</button>
        </form>
      <?php else: ?>
        <div class="alert">Чтобы оставить отзыв, нужно <a href="<?= BASE_URL ?>/login" style="text-decoration:underline">войти</a>.</div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
