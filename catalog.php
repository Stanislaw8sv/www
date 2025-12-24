<?php
require_once __DIR__ . '/includes/functions.php';
$title = 'Каталог — КомпМаркет';
$q = trim((string)($_GET['q'] ?? ''));
$cat = trim((string)($_GET['cat'] ?? ''));
$params = [];
$sql = "SELECT id,name,price_rub,image,category,stock_qty FROM products WHERE is_active=1";
if($q !== ''){
  $sql .= " AND (name LIKE ? OR category LIKE ? OR description LIKE ?)";
  $like = '%' . $q . '%';
  $params[] = $like; $params[] = $like; $params[] = $like;
}
if($cat !== ''){
  $sql .= " AND category = ?";
  $params[] = $cat;
}
$sql .= " ORDER BY created_at DESC";
$st = db()->prepare($sql);
$st->execute($params);
$products = $st->fetchAll();

$cats = db()->query("SELECT DISTINCT category FROM products WHERE is_active=1 ORDER BY category ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="container">
  <div class="pageHead">
    <div>
      <div class="breadcrumb"><a href="<?= BASE_URL ?>/">Главная</a> / Каталог</div>
      <h1>Каталог</h1>
    </div>
    <div class="pills">
      <a class="pill <?= $cat===''?'active':'' ?>" href="<?= BASE_URL ?>/catalog<?= $q!==''?('?q='.urlencode($q)) : '' ?>">Все</a>
      <?php foreach($cats as $c): $name = (string)$c['category']; ?>
        <?php
          $href = BASE_URL . '/catalog?cat=' . urlencode($name);
          if($q!=='') $href .= '&q=' . urlencode($q);
        ?>
        <a class="pill <?= $cat===$name?'active':'' ?>" href="<?= $href ?>"><?= e($name) ?></a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if(!$products): ?>
    <div class="alert">Ничего не найдено. Попробуйте изменить запрос.</div>
  <?php else: ?>
    <div class="grid">
      <?php foreach($products as $p): $img = $p['image'] ?: 'placeholder.svg'; ?>
        <div class="card product" data-reveal>
          <a class="thumb" href="<?= BASE_URL ?>/product?id=<?= (int)$p['id'] ?>">
            <img src="<?= ($img==='placeholder.svg') ? BASE_URL.'/assets/img/placeholder.svg' : UPLOAD_URL_PRODUCTS.'/'.e($img) ?>" alt="<?= e($p['name']) ?>">
          </a>
          <div class="body">
            <div class="muted" style="font-size:13px;margin-bottom:6px"><?= e($p['category']) ?> · <?= (int)$p['stock_qty'] ?> шт.</div>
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
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
