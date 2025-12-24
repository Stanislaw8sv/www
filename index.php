<?php
require_once __DIR__ . '/includes/functions.php';
$title = 'КомпМаркет — компьютерные комплектующие';
$st = db()->query("SELECT id,name,price_rub,image,category FROM products WHERE is_active=1 ORDER BY created_at DESC LIMIT 8");
$featured = $st->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="hero">
  <div class="container">
    <div class="heroGrid">
      <div class="card heroMain" data-reveal>
        <h1 class="h1" style="margin-top:10px">Профессиональные комплектующие для стабильной работы</h1>
        <p class="p">Поставляем надежные комплектующие от проверенных производителей. Широкий ассортимент, актуальные цены, быстрая доставка и профессиональная поддержка на каждом этапе покупки.</p>
        <div class="heroCtas">
          <a class="btn primary" href="<?= BASE_URL ?>/catalog">Перейти в каталог</a>
          <a class="btn" href="<?= BASE_URL ?>/cart">Открыть корзину</a>
        </div>
      </div>
      <div class="card heroSide" data-reveal>
        <div class="stat">
          <b>Выгодные цены</b>
          <div class="muted">Честная стоимость без переплат</div>
        </div>
        <div class="stat">
          <b>Быстрая доставка</b>
          <div class="muted">Отправка в день заказа</div>
        </div>
        <div class="stat">
          <b>По всей стране</b>
          <div class="muted">Доставка в любой регион</div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container">
    <div class="sectionTitle">
      <h2>Новые товары</h2>
      <span>Подборка из каталога</span>
    </div>
    <div class="grid">
      <?php foreach($featured as $p): $img = $p['image'] ?: 'placeholder.svg'; ?>
        <div class="card product" data-reveal>
          <a class="thumb" href="<?= BASE_URL ?>/product?id=<?= (int)$p['id'] ?>">
            <img src="<?= ($img==='placeholder.svg') ? BASE_URL.'/assets/img/placeholder.svg' : UPLOAD_URL_PRODUCTS.'/'.e($img) ?>" alt="<?= e($p['name']) ?>">
          </a>
          <div class="body">
            <div class="muted" style="font-size:13px;margin-bottom:6px"><?= e($p['category']) ?></div>
            <h3><a href="<?= BASE_URL ?>/product?id=<?= (int)$p['id'] ?>"><?= e($p['name']) ?></a></h3>
            <div class="meta">
              <div class="price"><?= money((int)$p['price_rub']) ?></div>
              <form action="<?= BASE_URL ?>/cart_action" method="post">
                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                <input type="hidden" name="action" value="add">
                <button class="btn primary" data-add data-name="<?= e($p['name']) ?>" type="submit">В корзину</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
